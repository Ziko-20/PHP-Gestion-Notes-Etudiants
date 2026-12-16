# PHP - Gestion des Notes des Étudiants

## Description

Programme de gestion des notes de 5 étudiants développé en PHP. Il permet d'afficher les notes, de calculer leur somme et leur moyenne, de déterminer le statut de chaque étudiant (admis ou non admis), ainsi que de trouver les notes maximale et minimale.

## Fonctionnalités

- Affichage de toutes les notes.
- Calcul de la somme des notes.
- Calcul de la moyenne générale.
- Détermination du statut de chaque étudiant :
  - **Admis** : note supérieure ou égale à 10.
  - **Non admis** : note inférieure à 10.
- Recherche de la note maximale.
- Recherche de la note minimale.
- Comptage des étudiants admis et non admis.

## Technologies utilisées

- **PHP** : traitement des données et calculs.

## Concepts PHP utilisés

| Concept | Utilisation |
|---|---|
| Tableaux | Stockage des notes des étudiants |
| `for` | Parcours et affichage des notes |
| `foreach` | Parcours des notes et vérification des résultats |
| `if / else` | Détermination du statut et recherche du min/max |
| `count()` | Nombre de notes dans le tableau |
| Variables | Stockage des sommes, moyennes et compteurs |

## Données utilisées

```php
$notes = [12, 8, 15, 9, 17];
```

## Exemple de résultat

| Indicateur | Résultat |
|---|---:|
| Nombre d'étudiants | 5 |
| Somme des notes | 61 |
| Moyenne | 12.2 |
| Note maximale | 17 |
| Note minimale | 8 |
| Étudiants admis | 3 |
| Étudiants non admis | 2 |

## Consignes de programmation

- Utilisation des boucles pour effectuer les calculs.
- Recherche du minimum et du maximum avec des conditions.
- Aucun recours à `max()`, `min()` ou `array_sum()`.
- Regroupement des traitements dans un seul programme PHP.


## Auteur

**Zakaria Lemchaouri**

GitHub: [@Ziko-20](https://github.com/Ziko-20)
