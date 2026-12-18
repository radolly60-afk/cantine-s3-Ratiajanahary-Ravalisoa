# Journal IA : ETU5023

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : RAVALISOA Dolly Tsiaro
- **Numéro d'étudiant** : ETU5023

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Claude | Le hash du commit, c'est quoi ? Comment je l'ai ? | Gardée : `git log --oneline`. | J'ai vu le hash dans le terminal. |  |
| 2 | 2026-12-18 | Claude | Pour vérifier qu'une date existe vraiment, on fait comment ? | Gardée : `DateTime::createFromFormat('!Y-m-d', ...)` puis comparer avec `format('Y-m-d')`. | Test N1-11 (2026-02-30) et N1-12 (10/04/2026) : refusés R2. | 735525f |
| 3 | 2026-12-18 | Claude | Pour appeler R1, R2, R3 et R4 dans l'ordre avant l'INSERT, on fait comment ? | Gardée : `$erreur = R1 ?? R2 ?? R3 ?? R4`, et pas d'INSERT si erreur. | Jeux d'essai N1-01 à N1-24. | 735525f |


## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : le contrôle des couverts avec `ctype_digit` refuse « 20 » avec un espace avant ou après. J'ai vu le message « R1 : le nombre de couverts… » dans la page. J'ai demandé à l'IA : c'est à cause de l'espace. L'IA ne l'avait pas dit avant.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : la route `POST /reserver`. Elle lit les champs du formulaire. Elle fait un INSERT avec une requête préparée. Elle affiche la page avec un message.







