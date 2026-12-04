# TP 12 : Chain of Responsibility, valider les observations

**Partir de** `etape-4` · **Solution** `etape-5` · **Durée** 20 minutes

```
git add -A && git commit -m "Mon TP 11"
git fetch
git switch -c tp12 origin/etape-4
```

## Objectif

Un visiteur de la réserve remplit une fiche d'observation, une `Sighting` : l'espèce et sa rareté. Il faut la valider :
- une espèce commune, le bénévole de garde suffit ;
- une espèce rare, il faut l'ornithologue de la réserve ;
- une espèce très rare, seul le comité national d'homologation peut le faire.

Le visiteur ne sait pas à qui s'adresser : il donne sa fiche au premier de la chaîne. Chaque maillon valide s'il le peut, sinon il passe la fiche au suivant.

```
vendor/bin/phpunit --group tp12       # 7 tests rouges au départ
```

## Les trois maillons (15 min)

`src/Sighting/Reviewer.php` est fourni : `then()` accroche le maillon suivant dans `$this->next`, et le rend, pour enchaîner :

```php
$chain = new Volunteer();
$chain->then(new Ornithologist())->then(new NationalCommittee());
```

Créez, dans `src/Sighting/`, namespace `Colvert\Sighting`, trois classes qui héritent de `Reviewer` : `Volunteer`, `Ornithologist`, `NationalCommittee`. Chacune écrit `review(Sighting $sighting): string` :
- si elle peut valider, elle rend `validée par le bénévole de garde`, `validée par l'ornithologue de la réserve` ou `validée par le comité national d'homologation` ;
- sinon, elle transmet la fiche au maillon suivant, et rend sa réponse ;
- s'il n'y a pas de suivant, elle rend `personne ne peut la valider`.

Le comité national valide tout ce qui lui arrive.

C'est fini quand `vendor/bin/phpunit --group tp12` et `vendor/bin/phpunit` sont verts.

## Règles

- Un maillon ne connaît que le suivant, jamais toute la chaîne.
- Pas de `match` ni de `switch` qui choisit le valideur selon la rareté.

## Pour aller plus loin

- Vos trois `review()` se ressemblent. Remontez le déroulé commun dans `Reviewer` : quel pattern de ce matin reconnaissez-vous ?
- Ajoutez un maillon `ReserveWarden` (le garde de la réserve) entre le bénévole et l'ornithologue, qui valide les espèces rares les jours où l'ornithologue est absent. Qu'avez-vous modifié ?
