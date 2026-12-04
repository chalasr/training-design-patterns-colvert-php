# TP 10 : Composite, les volées

**Partir de** `etape-2` · **Solution** `etape-3` · **Durée** 30 minutes

```
git add -A && git commit -m "Mon TP 9"
git switch -c tp10 origin/etape-2
```

## Objectif

Les agents de terrain ne recensent pas toujours les oiseaux un par un : une volée de colverts sur l'étang nord se note d'un coup. Une volée peut contenir des canards, des oies adaptées, des oiseaux comptés, et même d'autres volées.

Le recensement ne doit pas changer : une volée répond à `quack()` comme un seul oiseau. C'est le **Composite**.

```
vendor/bin/phpunit --group tp10       # 9 tests rouges au départ
```

## 1. La volée (20 min)

Créez `src/Flock.php`, namespace `Colvert` :
- elle implémente `Quackable` ;
- le constructeur reçoit autant d'oiseaux qu'on veut : `new Flock(new Mallard(), new Teal())`. Un paramètre variadique fait ce travail : `Quackable ...$birds` ;
- `add(Quackable $bird)` ajoute un oiseau à la volée ;
- `quack()` rend les cris de tous ses membres, séparés par `, ` : `'Coin-coin, Krik-krik'`. Une volée vide rend `''` ;
- on peut parcourir ses membres avec `foreach` : elle implémente aussi `\IteratorAggregate`, dont la méthode `getIterator(): \Iterator` peut s'écrire `yield from $this->birds;`.

`implode(', ', $cries)` assemble un tableau de chaînes.

Terminé quand `vendor/bin/phpunit tests/FlockTest.php` est vert.

## 2. Brancher (5 min)

Dans `src/Reserve.php`, ajoutez à la fin :
- `"Volée de l'étang nord"` : deux colverts et une sarcelle ;
- `'Volée de passage'` : deux oies adaptées, et une petite volée d'un colvert et d'une sarcelle.

C'est fini quand `vendor/bin/phpunit --group tp10` et `vendor/bin/phpunit` sont verts, et que `php bin/census` recense les deux volées.

## Règles

- La volée ne demande jamais ce que sont ses membres : pas de `instanceof`, pas de `::class`. Un test le vérifie.

## Pour aller plus loin

- Combien de cris compte le rapport ? Est-ce le bon nombre ? Que faudrait-il pour compter chaque oiseau de chaque volée ?
- `add()` n'existe que sur la volée, pas sur un canard. Qu'en pense le livre du GoF ? Qu'en pensez-vous ?
