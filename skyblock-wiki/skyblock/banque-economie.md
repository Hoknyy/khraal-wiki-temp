---
icon: coins
---

# 💰 Banque, valeur & classement

## 🏦 La banque d'île

Chaque île a sa **banque**, partagée entre les membres. C'est elle qui paye les **améliorations** de l'île et le changement des quêtes d'île.

| Commande | Ce que ça fait |
| --- | --- |
| `/is bank` | 💳 Affiche le solde de l'île |
| `/is bank deposit <montant>` | ➕ Dépose de ton argent dans la banque |
| `/is bank withdraw <montant>` | ➖ Retire de l'argent de la banque |
| `/is bank history [page]` | 📒 L'historique : qui a déposé ou retiré, et quand |

{% hint style="info" %}
🔐 Le chef choisit dans `/is perms` quels rôles peuvent **retirer** de l'argent.
{% endhint %}

## 💎 La valeur de ton île

Ton île vaut le **prix au `/shop`** de ses **spawners** et de ses **blocs précieux**, plus l'argent de sa **banque**. La valeur s'affiche directement en argent.

| Commande | Ce que ça fait |
| --- | --- |
| `/is value` | Ouvre le détail : total, spawners, blocs, banque et ce qui vaut le plus |
| `/is value refresh` | Force le recalcul (sur ton île) |

{% hint style="success" %}
🔄 La valeur se met à jour **toute seule** quand quelqu'un est sur ton île. `/is value refresh` sert juste à la forcer, une fois par minute.
{% endhint %}

## 🏆 Le classement des îles

`/is top` affiche les **îles les plus riches** du serveur. Plus ta valeur monte, plus tu grimpes !

Il existe aussi un classement par **SkyPoints** pour le [Pass d'île](pass-ile.md), avec des spawners à gagner à chaque fin de saison. 🎉
