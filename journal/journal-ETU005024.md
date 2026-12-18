# Journal de travail : ETU005024

- **Nom et prenom** : RATIANJANAHARY Lauren Juni
- **Numero d'etudiant** : ETU005024
- **Role dans le binome** : B 
- **Depot** : https://github.com/radolly60-afk/Examen-2026-12-18.git
- **Binome** : ETU005023

## Journal des taches

| Date | Tache | Hash du commit | Jeux d'essai verifies (numeros) | Relecture croisee (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | T3 : disponibilite R3/R4 (fonction couverts reserves/jour + controles) | 24452eb | Verification logique (donnees seed) : N1-15 a N1-24 (R3/R4). | ETU005023 |
| 2026-12-18 | T5 : calcul du montant R5/R6/R7 (fonction Prix) | 667cda4 | Verification logique (donnees seed) : N2-01 a N2-09 (R5/R6/R7). | ETU005023 |
| 2026-12-18 | T4 : jeux d'essai niveau 1 — test du T1/T2 de ETU005023 (R1/R2) | (a renseigner apres commit) | N1-01 a N1-14 : 14/14 OK (R1/R2 refuses, N1-09 et N1-14 acceptes, rien enregistre sur refus). | ETU005023 a teste mon T3 : N1-15 a N1-24. |

## Difficultes rencontrees

- L'environnement local ne dispose que de PHP 7.3.33 (XAMPP), alors que le projet requiert PHP ≥ 8.1. L'autoload Composer/Flight ne s'execute donc pas.

## Apprentissages

- L'ordre des regles (base -> majoration -> remise -> arrondi) change le resultat : appliquer la remise sur le montant deja majore (R6 apres R5) est essentiel, comme le montre N2-09.
- Exclure les reservations annulees dans le calcul de disponibilite (filtre `statut = 'confirmee'`) evite de bloquer des places reellement liberees (cas N1-22).
