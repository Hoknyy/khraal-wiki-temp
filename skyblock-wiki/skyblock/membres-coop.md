---
icon: users
---

# 👥 Membres & Coop

Le Skyblock se joue mieux à plusieurs ! Invite tes amis sur ton île, ou donne-leur un accès temporaire.

## ✉️ Inviter des membres

| Commande | Ce que ça fait |
| --- | --- |
| `/is invite <joueur>` | Invite un joueur sur ton île |
| `/is accept <joueur>` | Accepte l'invitation de ce joueur |
| `/is kick <joueur>` | Exclut un membre (il retourne au spawn) |
| `/is leave` | Quitte l'île dont tu es membre |
| `/is team` | Ouvre le menu de l'équipe (rôles, exclusions) |
| `/is transferlead <membre>` | Donne la place de chef à un membre, puis `/is transferlead confirm` |

{% hint style="warning" %}
🏝️ Pour rejoindre une île, tu ne dois pas déjà en avoir une. Et le chef ne peut pas quitter son île : il doit d'abord donner sa place avec `/is transferlead`.
{% endhint %}

{% hint style="info" %}
👨‍👩‍👧‍👦 Une île commence avec **4 places**. Tu peux monter jusqu'à **10 membres** avec l'amélioration **Membres** de `/is upgrades`.
{% endhint %}

## 🎖️ Les rôles

| Rôle | Ce qu'il peut faire |
| --- | --- |
| 🔴 **Chef** | Tout : il possède l'île, règle les permissions, peut la renommer ou la supprimer |
| 🟡 **Officier** | Inviter, exclure et gérer les droits des membres |
| ⚪ **Membre** | Jouer normalement sur l'île |
| 🟢 **Coop** | Accès temporaire, sans être membre |
| ⬜ **Visiteur** | Regarder, sans rien casser |

Change le rôle d'un membre dans `/is team` : clique sur sa tête.

## 🤝 Coop (accès temporaire)

La Coop donne accès à ton île à un joueur **sans l'ajouter comme membre**. Parfait pour un coup de main ponctuel.

| Commande | Ce que ça fait |
| --- | --- |
| `/is coop <joueur>` | Ajoute un joueur en Coop |
| `/is uncoop <joueur>` | Retire la Coop |
| `/is cooplist` | Liste des joueurs en Coop |

Alias : `/is trust` et `/is untrust`.

## 🔐 Permissions

`/is perms` (ou `/is permissions`) ouvre le réglage des droits de **chaque rôle** : casser, poser, ouvrir les coffres, retirer de la banque, changer les quêtes, réclamer le Pass d'île, gérer le warp public…

{% hint style="success" %}
👑 Par défaut, seuls le **chef** et les **officiers** peuvent réclamer les récompenses du Pass d'île. Le chef peut donner ce droit à d'autres rôles.
{% endhint %}

## 💬 Chat d'île

`/is chat` active le **chat privé** de ton île : tes messages ne sont lus que par tes membres. Retape la commande pour revenir au chat normal.
