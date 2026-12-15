# Site du wiki (khraal.fr/wiki)

Les pages s'écrivent comme avant dans `skyblock-wiki/` (format GitBook, menu dans `SUMMARY.md`).
À chaque changement sur `main`, GitHub Actions construit le site avec Material for MkDocs
et le met en ligne sur **https://khraal.fr/wiki/** en une minute environ.

- `gitbook.py` : traduit les blocs GitBook (hint, tabs, stepper, cartes, content-ref, details) et lit `SUMMARY.md` pour le menu.
- `theme/assets/` : couleurs et style Khraal.
- `ovh/wiki-deploy.php` : posé une fois dans `www/` de l'hébergement khraal.fr. Il reçoit le site construit,
  vérifie le jeton OIDC signé par GitHub (dépôt de Hoknyy, branche main) et remplace le dossier d'un coup.
  Il sert aussi au wiki staff (dépôt khraal-wiki-admins → `www/wiki-staff/`, protégé par mot de passe).

Tester en local : `pip install -r outils-site/requirements.txt` puis `mkdocs serve`.
