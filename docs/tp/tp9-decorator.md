# TP 9 : Decorator, compter les cris sans modifier les canards

**Partir de** `etape-1` · **Solution** `etape-2` · **Durée** 25 minutes

```
git add -A && git commit -m "Mon TP 8"
git switch -c tp9 origin/etape-1
```

## Objectif

Pour le rapport annuel, la réserve veut savoir combien de cris ont été entendus pendant le recensement. Il faut compter les cris de **tous** les oiseaux : les canards, mais aussi l'oie et l'appeau adaptés. Sans modifier aucune de ces classes.

Vous écrivez un **décorateur** : un objet qui enveloppe un oiseau, offre la même interface, compte, et transmet le cri.

```
vendor/bin/phpunit --group tp9        # 8 tests rouges au départ
```

## 1. Le compteur (12 min)

Créez `src/QuackCounter.php`, namespace `Colvert` :
- il implémente `Quackable` ;
- le constructeur reçoit l'oiseau à envelopper, n'importe quel `Quackable` ;
- une propriété publique `$quacks`, qui part de 0. Elle se lit de l'extérieur mais ne doit changer que dans la classe : `public private(set) int $quacks = 0;` (PHP 8.4) ;
- `quack()` ajoute 1, puis rend le cri de l'oiseau enveloppé, sans le changer.

Terminé quand `vendor/bin/phpunit tests/QuackCounterTest.php` est vert.

## 2. Brancher (10 min)

Dans `src/Report.php`, `render()` :
- enveloppe chaque oiseau de la réserve dans un `QuackCounter`, avant le recensement ;
- ajoute à la fin une ligne `Cris comptés : 5`, la somme des `$quacks` de tous les compteurs.

`array_map()` garde les clés d'un tableau : `array_map(fn (Quackable $bird) => new QuackCounter($bird), $reserve)` rend la réserve, avec les mêmes noms, et des oiseaux comptés.

C'est fini quand `vendor/bin/phpunit --group tp9` et `vendor/bin/phpunit` sont verts, et que `php bin/census` se termine par `Cris comptés : 5`.

## Règles

- Ne modifiez ni les canards, ni les adaptateurs, ni `BirdLib`.
- Le total se calcule à partir des compteurs, pas en comptant les oiseaux de la réserve.

## Pour aller plus loin

- Un deuxième décorateur, `LoudBird`, qui rend le cri en majuscules (`mb_strtoupper()`). Enveloppez un oiseau dans les deux : l'ordre change-t-il le résultat ?
- Quelle différence avec un adaptateur ? Les deux enveloppent un objet.
