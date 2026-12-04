# Étape 5 : solution du TP 12 (Chain of Responsibility)

- `Volunteer`, `Ornithologist` et `NationalCommittee` sont les maillons d'une **chaîne de responsabilité**. Chacun valide la fiche s'il le peut, sinon il la passe au suivant : `$this->next?->review($sighting) ?? 'personne ne peut la valider'`.
- Celui qui envoie la fiche ne connaît que le premier maillon. Chaque maillon ne connaît que le suivant. L'ordre de la chaîne se décide à un seul endroit, là où on l'assemble avec `then()`.
- Le comité national valide tout ce qui lui arrive : placé en dernier, il garantit qu'aucune fiche ne tombe de la chaîne. Sans lui, une espèce très rare arrive au bout, et personne ne la valide.

## Pour aller plus loin

Les `review()` du bénévole et de l'ornithologue ont le même déroulé : valider si possible, sinon transmettre. On peut le remonter dans `Reviewer`, avec deux méthodes abstraites, `canValidate()` et `name()` : c'est une Template Method. Chaque maillon ne dit plus que ce qu'il sait valider, et comment il s'appelle.
