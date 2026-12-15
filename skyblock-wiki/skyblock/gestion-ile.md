---
icon: island-tropical
---

# 🏝️ Gérer ton île

Tout commence par une île. Elle est créée **automatiquement** à ta première connexion, pendant le tutoriel. Ton île n'appartient qu'à toi et à tes membres.

{% hint style="info" %}
⌨️ `/is` tout seul ouvre le **menu de ton île** : membres, améliorations, banque, quêtes, Pass d'île, permissions… Tout est là, en clics.
Alias : `/island`, `/sb` ou `/skyblock`.
{% endhint %}

## 🚀 Les bases

| Commande | Ce que ça fait |
| --- | --- |
| `/is create` | 🏗️ Crée ton île (si tu n'en as pas) |
| `/is home` | 🏠 Te téléporte sur ton île |
| `/is sethome` | 📍 Change le point d'arrivée de ton île (sur ton île) |
| `/is info [joueur]` | ℹ️ Les infos de ton île, ou de celle d'un joueur |
| `/is where` | 🗺️ Te dit si tu es sur ton île, au spawn ou ailleurs |
| `/is help` | 📜 L'aide des commandes d'île |

## 🛠️ Personnaliser ton île

| Commande | Ce que ça fait |
| --- | --- |
| `/is name <nom>` | ✏️ Renomme ton île (32 caractères max, chef seulement) |
| `/is biome` | 🌳 Change le **biome** de ton île (forêt, désert, cerisiers, Nether, End…) |
| `/is border` | 🔲 Affiche ou cache la bordure de ton île |
| `/is limit` | 🧱 Tes limites de blocs (entonnoirs, pistons…) |
| `/is chat` | 💬 Active le chat privé entre membres de l'île |

{% hint style="warning" %}
🌳 Le biome se change **sur ton île**, avec un délai entre deux changements. Par défaut, seul le **chef** peut le changer (il peut donner ce droit dans `/is perms`).
{% endhint %}

## 🪨 Le générateur

Ton île a un **générateur** : un cube de pierre qui se reforme à chaque fois que tu le casses. Au début il donne surtout de la pierre, un peu de charbon et de fer.

En l'améliorant dans `/is upgrades`, il donne des minerais **plus rares, plus souvent** : cuivre, or, redstone, lapis, diamant, émeraude, puis **débris antiques** aux plus hauts niveaux. 💎

👉 Voir [Améliorations & quêtes d'île](ameliorations-quetes.md).

## 🌀 Portail du Nether

Le portail de ton île ne mène pas au Nether : il t'emmène au **spawn**. Pratique pour aller voir le Cartel, la forge ou partir en expédition !

## 📍 Warps d'île

Crée des points de téléportation sur ton île pour toi et tes membres.

| Commande | Ce que ça fait |
| --- | --- |
| `/is setwarp <nom>` | Crée un warp ici (sur ton île) |
| `/is warp [nom]` | Va à un warp (sans nom : la liste) |
| `/is delwarp <nom>` | Supprime un warp |

Pour que **tout le monde** puisse visiter ton île, crée plutôt un **warp public** : voir [Warps publics](warps-publics.md).

## 🗑️ Supprimer ton île

`/is delete`, puis `/is delete confirm` dans les 30 secondes. Seul le **chef** peut le faire.

{% hint style="danger" %}
⚠️ La suppression est **définitive** : l'île, ses blocs et sa progression disparaissent. Si tu veux juste partir, donne d'abord la place de chef avec `/is transferlead <membre>`.
{% endhint %}

## 🛟 Sauvetage du vide

Tu tombes dans le vide ? Pas de panique : tu gardes ton inventaire, et sur ton île tu es souvent **rattrapé** avant même de mourir.
