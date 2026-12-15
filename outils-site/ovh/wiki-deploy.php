<?php
/*
 * Mise en ligne des wikis Khraal sur l'hébergement khraal.fr.
 *
 * Appelé par GitHub Actions après chaque changement sur main : reçoit le site
 * construit (zip) et le met en place d'un coup (swap de dossier).
 * Aucun mot de passe : l'appel porte un jeton OIDC signé par GitHub, vérifié ici
 * (signature RS256, émetteur, audience, dépôt, propriétaire, branche main).
 *
 * Source : dépôt Hoknyy/khraal-wiki-temp, dossier outils-site/ovh/.
 * Compatible PHP 7.4 (version de l'hébergement khraal.fr au 15/12/2026).
 */
declare(strict_types=1);

const KH_ISSUER    = 'https://token.actions.githubusercontent.com';
const KH_JWKS      = 'https://token.actions.githubusercontent.com/.well-known/jwks';
const KH_AUDIENCE  = 'https://khraal.fr';
const KH_OWNER_ID  = '37546602'; // compte GitHub Hoknyy
const KH_REF       = 'refs/heads/main';
const KH_CSP       = "default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self' data:; connect-src 'self'; worker-src 'self' blob:; object-src 'none'; base-uri 'self'; frame-ancestors 'self'";
const KH_MAX_BYTES = 40 * 1024 * 1024;
// dépôt (minuscules) => dossier sous www/ ; 'protege' = mot de passe .htpasswd obligatoire
const KH_SITES = [
    'hoknyy/khraal-wiki-temp'   => ['dossier' => 'wiki',       'protege' => false],
    'hoknyy/khraal-wiki-admins' => ['dossier' => 'wiki-staff', 'protege' => true],
];

$KH_WWW      = __DIR__;                      // www/
$KH_HTPASSWD = dirname(__DIR__) . '/wiki-staff.htpasswd'; // hors www/, posé une fois

function kh_fin(int $code, string $msg): void {
    http_response_code($code);
    header('Content-Type: text/plain; charset=utf-8');
    echo $msg, "\n";
    exit;
}

function kh_b64url(string $s): string {
    $s = strtr($s, '-_', '+/');
    $pad = strlen($s) % 4;
    if ($pad) { $s .= str_repeat('=', 4 - $pad); }
    $out = base64_decode($s, true);
    if ($out === false) { kh_fin(401, 'jeton illisible'); }
    return $out;
}

function kh_der_len(int $n): string {
    if ($n < 0x80) { return chr($n); }
    $b = ltrim(pack('N', $n), "\0");
    return chr(0x80 | strlen($b)) . $b;
}

function kh_der(int $tag, string $body): string {
    return chr($tag) . kh_der_len(strlen($body)) . $body;
}

function kh_rsa_pem(string $n, string $e): string {
    $int = fn(string $x) => kh_der(0x02, (ord($x[0]) & 0x80) ? "\0" . $x : $x);
    $rsa = kh_der(0x30, $int($n) . $int($e));
    $alg = kh_der(0x30, kh_der(0x06, "\x2a\x86\x48\x86\xf7\x0d\x01\x01\x01") . "\x05\x00");
    $spki = kh_der(0x30, $alg . kh_der(0x03, "\0" . $rsa));
    return "-----BEGIN PUBLIC KEY-----\n" . chunk_split(base64_encode($spki), 64, "\n") . "-----END PUBLIC KEY-----\n";
}

function kh_jwks(string $kid): ?array {
    $cache = sys_get_temp_dir() . '/khraal-gh-jwks.json';
    $data = null;
    if (is_file($cache) && filemtime($cache) > time() - 3600) {
        $data = json_decode((string) file_get_contents($cache), true);
    }
    $find = function ($d) use ($kid) {
        foreach (($d['keys'] ?? []) as $k) {
            if (($k['kid'] ?? '') === $kid) { return $k; }
        }
        return null;
    };
    $key = is_array($data) ? $find($data) : null;
    if ($key === null) {
        $raw = @file_get_contents(KH_JWKS, false, stream_context_create(['http' => ['timeout' => 10]]));
        if ($raw === false) { kh_fin(502, 'clés GitHub injoignables'); }
        $data = json_decode($raw, true);
        @file_put_contents($cache, $raw);
        $key = $find($data);
    }
    return $key;
}

function kh_verifier(string $jwt): array {
    $parts = explode('.', $jwt);
    if (count($parts) !== 3) { kh_fin(401, 'jeton invalide'); }
    [$h64, $p64, $s64] = $parts;
    $head = json_decode(kh_b64url($h64), true);
    $claims = json_decode(kh_b64url($p64), true);
    if (!is_array($head) || !is_array($claims) || ($head['alg'] ?? '') !== 'RS256') { kh_fin(401, 'jeton invalide'); }
    $key = kh_jwks((string) ($head['kid'] ?? ''));
    if ($key === null || ($key['kty'] ?? '') !== 'RSA') { kh_fin(401, 'clé inconnue'); }
    $pem = kh_rsa_pem(kh_b64url($key['n']), kh_b64url($key['e']));
    if (openssl_verify("$h64.$p64", kh_b64url($s64), $pem, OPENSSL_ALGO_SHA256) !== 1) { kh_fin(401, 'signature refusée'); }
    $now = time();
    $aud = $claims['aud'] ?? '';
    $auds = is_array($aud) ? $aud : [$aud];
    if (($claims['iss'] ?? '') !== KH_ISSUER
        || !in_array(KH_AUDIENCE, $auds, true)
        || ($claims['exp'] ?? 0) < $now - 30
        || ($claims['nbf'] ?? $claims['iat'] ?? 0) > $now + 60
        || (string) ($claims['repository_owner_id'] ?? '') !== KH_OWNER_ID
        || ($claims['ref'] ?? '') !== KH_REF) {
        kh_fin(403, 'jeton refusé');
    }
    return $claims;
}

function kh_rm(string $path): void {
    if (is_link($path) || is_file($path)) { @unlink($path); return; }
    if (!is_dir($path)) { return; }
    foreach (scandir($path) as $f) {
        if ($f !== '.' && $f !== '..') { kh_rm("$path/$f"); }
    }
    @rmdir($path);
}

// ------------------------------------------------------------------ appel
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { kh_fin(405, 'POST seulement'); }
// Jeton dans le champ POST « jeton » : l'en-tête Authorization n'arrive pas toujours à PHP chez OVH.
$jeton = (string) ($_POST['jeton'] ?? '');
if ($jeton === '') { kh_fin(401, 'jeton manquant'); }
$claims = kh_verifier($jeton);

$repo = strtolower((string) ($claims['repository'] ?? ''));
if (!isset(KH_SITES[$repo])) { kh_fin(403, 'dépôt non autorisé'); }
$site = KH_SITES[$repo];

$up = $_FILES['site'] ?? null;
if (!$up || ($up['error'] ?? 1) !== UPLOAD_ERR_OK || $up['size'] > KH_MAX_BYTES) { kh_fin(400, 'zip manquant'); }
if ($site['protege'] && !is_file($KH_HTPASSWD)) { kh_fin(409, 'mot de passe staff absent : rien publié'); }

$lock = fopen(sys_get_temp_dir() . '/khraal-wiki-deploy.lock', 'c');
if (!$lock || !flock($lock, LOCK_EX)) { kh_fin(503, 'occupé'); }

$cible = $KH_WWW . '/' . $site['dossier'];
$tag = date('YmdHis') . '-' . bin2hex(random_bytes(3));
$neuf = $KH_WWW . '/.' . $site['dossier'] . '-neuf-' . $tag;
$vieux = $KH_WWW . '/.' . $site['dossier'] . '-vieux-' . $tag;

$zip = new ZipArchive();
if ($zip->open($up['tmp_name']) !== true) { kh_fin(400, 'zip illisible'); }
for ($i = 0; $i < $zip->numFiles; $i++) {
    $nom = (string) $zip->getNameIndex($i);
    if ($nom === '' || $nom[0] === '/' || strpos($nom, '\\') !== false || preg_match('#(^|/)\.\.(/|$)#', $nom)) {
        kh_fin(400, 'zip refusé');
    }
}
if ($zip->locateName('index.html') === false) { kh_fin(400, 'index.html absent'); }
if (!mkdir($neuf, 0755) || !$zip->extractTo($neuf)) { kh_rm($neuf); kh_fin(500, 'extraction ratée'); }
$zip->close();

// Le .htaccess du site est écrit ici, jamais repris du zip.
@unlink("$neuf/.htaccess");
// La CSP stricte de www/.htaccess bloque les petits scripts inline de Material : on la remplace ici.
$ht = "Options -Indexes\nErrorDocument 404 /" . $site['dossier'] . "/404.html\n"
    . "<IfModule mod_headers.c>\nHeader always set Content-Security-Policy \"" . KH_CSP . "\"\n</IfModule>\n";
if ($site['protege']) {
    $ht = "AuthType Basic\nAuthName \"Wiki staff Khraal\"\nAuthUserFile \"$KH_HTPASSWD\"\nRequire valid-user\n"
        . "<IfModule mod_headers.c>\nHeader always set X-Robots-Tag \"noindex, nofollow\"\n</IfModule>\n" . $ht;
}
if (file_put_contents("$neuf/.htaccess", $ht) === false) { kh_rm($neuf); kh_fin(500, '.htaccess raté'); }

if (file_exists($cible) && !rename($cible, $vieux)) { kh_rm($neuf); kh_fin(500, 'swap raté'); }
if (!rename($neuf, $cible)) {
    if (file_exists($vieux)) { rename($vieux, $cible); }
    kh_rm($neuf);
    kh_fin(500, 'swap raté');
}
kh_rm($vieux);
foreach (glob($KH_WWW . '/.' . $site['dossier'] . '-{neuf,vieux}-*', GLOB_BRACE) ?: [] as $reste) { kh_rm($reste); }
kh_fin(200, 'ok ' . $site['dossier'] . ' ' . substr((string) ($claims['sha'] ?? ''), 0, 7));
