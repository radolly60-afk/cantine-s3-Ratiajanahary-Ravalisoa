# Journal de travail : ETU5023

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** : RAVALISOA Dolly Tsiaro
- **Numéro d'étudiant** : ETU5023
- **Rôle dans le binôme** : A 
- **Dépôt** : https://github.com/radolly60-afk/cantine-s3-Ratiajanahary-Ravalisoa.git
- **Binôme** : ETU5024

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | T1 : route `POST /reserver` (lecture du formulaire, INSERT préparé avec `statut = 'confirmee'`, `montant = 0`, `date_reservation` = date du jour reçue, message de succès) | 5c81e30  | Réservation valide « Rakoto », classique, 20 couverts, du 2026-04-10 au 2026-04-10 : enregistrée et affichée dans la liste | Relecture ETU005024  :à surveiller : `(int)` transforme « abc » en 0, R1 doit refuser avant l'INSERT.  |
| 2026-12-18 | T2 : R1 et R2 dans `src/Validation.php`, branchement de R1 → R2 → R3 → R4 avant l'INSERT | 735525f | N1-01 à N1-24 | ETU005024  |
| 2026-12-18 | T4 : je teste le code de ETU5024 (R3 et R4). Je réponds aux questions du niveau 1. | e3efb50 | N1-15 à N1-24 : tous corrects | Relecture ETU005024|
| 2026-12-18 | T6 : route `POST /annuler/@id` et règle R8 dans `src/Annulation.php` |c3989ae | N2-10 à N2-19 : tous corrects | ETU005024  |

## Difficultés rencontrées

- **T1** : l'INSERT était écrit en dehors de la route `POST /reserver`, donc les variables du formulaire n'existaient pas. Solution : le mettre à l'intérieur de la route.
- **T2** : R3 et R4 (T3) existaient mais n'étaient pas appelés dans la route. Solution : les appeler après R1 et R2 ; R2 d'abord, sinon une date fausse fait planter R3.
- **T6** : une annulation ne doit rien supprimer. Solution : un `UPDATE` du statut, pas de `DELETE`. Le montant reste dans la table.

## Apprentissages

- J'ai compris la requête préparée : on met `:nom` dans le SQL, et la valeur dans `execute`. C'est plus sûr.
- J'ai compris le hash : c'est le numéro d'un commit. On fait le commit du code, puis on écrit le hash dans le journal.
- Erreur à ne plus faire : écrire du code en dehors de la route. Tout le code d'une route va entre `function () {` et `});`.
