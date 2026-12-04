# Étape 3 : solution du TP 10 (Composite)

- `Flock` est un **composite** : elle implémente `Quackable`, comme ses membres. Pour le recensement, une volée est un oiseau comme un autre.
- `quack()` demande son cri à chaque membre, sans savoir ce qu'il est : canard, oie adaptée, oiseau compté, ou autre volée. La récursion se fait toute seule.
- `IteratorAggregate` permet de parcourir la volée avec `foreach`.
- `Census` et `Report` n'ont pas changé.

## Le rapport compte 7 cris

Chaque entrée de la réserve est enveloppée dans un seul compteur : une volée de trois oiseaux compte pour un cri. Pour compter chaque oiseau, il faudrait envelopper les membres des volées, donc parcourir l'arbre : c'est à ça que sert `getIterator()`.

## `add()` sur la feuille ?

Le GoF hésite : mettre `add()` dans l'interface commune rend feuilles et volées interchangeables, mais oblige un canard à refuser `add()`. Ici, `add()` n'existe que sur `Flock` : on préfère la sûreté du typage.
