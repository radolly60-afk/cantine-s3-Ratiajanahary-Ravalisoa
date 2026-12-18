# Journal de travail : ETU005024

- **Nom et prénom** : RATIANJANAHARY Lauren Juni
- **Numéro d'étudiant** : ETU005024
- **Rôle dans le binôme** : B 
- **Dépôt** : https://github.com/radolly60-afk/Examen-2026-12-18.git
- **Binôme** : ETU005023

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | T3 : disponibilité R3/R4 (fonction couverts réservés/jour + contrôles) | 24452eb | Vérification logique (données seed) : N1-15 à N1-24 (R3/R4). | ETU005023 |

## Difficultés rencontrées

- L'environnement local ne dispose que de PHP 7.3.33 (XAMPP), alors que le projet requiert PHP ≥ 8.1. L'autoload Composer/Flight ne s'exécute donc pas.

## Apprentissages

- L'ordre des règles (base -> majoration -> remise -> arrondi) change le résultat : appliquer la remise sur le montant déjà majoré (R6 après R5) est essentiel, comme le montre N2-09.
- Exclure les réservations annulées dans le calcul de disponibilité (filtre `statut = 'confirmee'`) évite de bloquer des places réellement libérées (cas N1-22).
