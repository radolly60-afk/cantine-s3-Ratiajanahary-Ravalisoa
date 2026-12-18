# Journal IA : ETU5023

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numero>.md`.
> L'IA est autorisee **a condition d'etre declaree ici**. Un usage non declare est sanctionne par une note negative.
> Aucun usage d'IA ? Ecrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prenom** : RAVALISOA Dolly Tsiaro
- **Numero d'etudiant** : ETU5023

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (resume) | Reponse : gardee, modifiee ou rejetee (pourquoi) | Verification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Claude | Le hash du commit, c'est quoi ? Comment je l'ai ? | Gardee : `git log --oneline`. | J'ai vu le hash dans le terminal. |  |
| 2 | 2026-12-18 | Claude | Pour verifier qu'une date existe vraiment, on fait comment ? | Gardee : `DateTime::createFromFormat('!Y-m-d', ...)` puis comparer avec `format('Y-m-d')`. | Test N1-11 (2026-02-30) et N1-12 (10/04/2026) : refuses R2. | 735525f |
| 3 | 2026-12-18 | Claude | Pour appeler R1, R2, R3 et R4 dans l'ordre avant l'INSERT, on fait comment ? | Gardee : `$erreur = R1 ?? R2 ?? R3 ?? R4`, et pas d'INSERT si erreur. | Jeux d'essai N1-01 a N1-24. | 735525f |

## Bilan personnel

- Une reponse de l'IA que j'ai trouvee fausse ou incomplete, et comment je l'ai vu : le controle des couverts avec `ctype_digit` refuse « 20 » avec un espace avant ou apres. J'ai vu le message « R1 : le nombre de couverts… » dans la page. J'ai demande a l'IA : c'est a cause de l'espace. L'IA ne l'avait pas dit avant.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : la route `POST /reserver`. Elle lit les champs du formulaire. Elle fait un INSERT avec une requete preparee. Elle affiche la page avec un message.







