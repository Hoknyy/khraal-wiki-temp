---
icon: compass
---

# 🧭 Expéditions

Les **expéditions** sont des îles lointaines à explorer, loin de ton île. Tu y trouves des **ressources uniques**, des **créatures** à chasser et des **élites** redoutables.

{% hint style="info" %}
⌨️ Tape `/expedition` (ou `/expe`) **depuis le spawn** pour ouvrir le choix des îles. Depuis ton île, la commande t'emmène d'abord au spawn.
{% endhint %}

## 🗺️ Les 4 îles

| Île | Ambiance | Tu y trouves |
| --- | --- | --- |
| 💜 **Cavernes de cristal** | Des grottes d'améthyste | Améthyste, cristaux et beaucoup de minerais. Des **golems** et le **Titan runique** 🗿 |
| 🌲 **Forêt** | Une forêt sombre | Bois d'épicéa et de chêne noir, baies, champignons. Des **kobolds** et leurs sorciers 🧙 |
| 🌊 **Profondeurs marines** | Le fond des mers | Prismarine, lanternes marines, éponges, lapis, diamants. Des **espadons** 🐟 |
| 🌸 **Sakura** | Une île de cerisiers | Bois de cerisier, azalées, fleurs. Des **ronins** et d'autres créatures ⚔️ |

Dans le menu, **clic gauche** pour y aller, **clic droit** pour voir le détail de l'île (créatures, ressources). Chaque île affiche aussi le nombre d'**explorateurs** présents et l'état de son **élite**.

## 🔑 Conditions d'entrée

* 🏅 Chaque île demande un **rang minimum** (`/rankup`).
* 💰 Certaines îles ont des **frais d'entrée**, payés à chaque visite.
* 🔁 Tu sors (mort, `/is home`, déconnexion…) ? Tu peux **revenir gratuitement pendant 10 minutes** avec `/back` ou par le menu.

{% hint style="warning" %}
⛏️ **Sur les îles d'expédition, seules les ressources se récoltent.** Tu ne peux pas construire. Certaines ressources demandent un **niveau de métier** ou un outil avec assez de **Force de minage** : le message te dit ce qu'il manque.
{% endhint %}

{% hint style="info" %}
🪶 `/fly` ne marche pas en expédition. Et la pêche est fermée sur certaines îles.
{% endhint %}

## 👹 Les élites

Chaque île peut avoir une **élite** : une créature très forte qui apparaît de temps en temps. Une annonce prévient tout le serveur quand elle arrive et quand elle est vaincue. Le menu `/expedition` affiche si elle est là ou dans combien de temps elle revient.

## ⚔️ Le mode PvP

En expédition, les joueurs ne se battent **que s'ils ont tous les deux activé le mode PvP**.

| Commande | Ce que ça fait |
| --- | --- |
| `/pvp` | Active ou coupe ton mode PvP |
| `/pvptop` | Le classement PvP |

**Pourquoi l'activer ?** 🎁

* 🌾 **+50 %** sur tes récoltes et ta pêche en expédition (hors bois et minerais spéciaux)
* 📈 **+50 %** d'XP de métier en expédition

{% hint style="success" %}
🛡️ Tu **gardes tes objets** quand tu meurs en PvP. Le menu `/expedition` détaille ce que tu risques à chaque mort (classement, usure…).
{% endhint %}

* ⏱️ Le mode se coupe **tout seul** après 5 minutes sans combat.
* 🚫 Tu ne peux pas le couper pendant **30 secondes** après un coup.
* 🏷️ Un **⚔ PvP** s'affiche au-dessus de ton nom quand il est actif.

## 🐾 Le bestiaire

`/bestiaire` affiche toutes les **créatures d'expédition** que tu as déjà vaincues.

## 💰 Le percepteur

Chaque île d'expédition a un **percepteur**. Chaque semaine, les îles se disputent le droit de **percevoir** une part des ressources récoltées sur cette expédition.

{% stepper %}
{% step %}
### 🔨 L'enchère

Une fois par semaine (le **dimanche**, peu avant 18 h), une **enchère descendante** s'ouvre : le prix part très haut puis baisse vite. **La première île qui achète gagne.** Seuls les **chefs** et **officiers** peuvent enchérir.
{% endstep %}

{% step %}
### 📦 La perception

Toute la semaine suivante, l'île gagnante reçoit **10 % en plus** des ressources récoltées sur cette expédition, rangées dans son **stock**.
{% endstep %}

{% step %}
### 🎒 Le retrait

Les membres de l'île récupèrent le stock dans leur inventaire.
{% endstep %}
{% endstepper %}

| Commande | Ce que ça fait |
| --- | --- |
| `/percepteur` | Ouvre le percepteur de l'expédition |
| `/percepteur encherir` | Achète l'enchère pour ton île |
| `/percepteur stock [expédition]` | Le stock de ton île |
