# Étape 2 : solution du TP 9 (Decorator)

- `QuackCounter` est un **décorateur** : il implémente `Quackable`, enveloppe un autre `Quackable`, ajoute un comportement (compter) et transmet l'appel.
- Il enveloppe n'importe quel oiseau : un canard, une oie adaptée, et même un autre compteur. Aucune classe de canard n'a été modifiée.
- `Report::render()` enveloppe chaque oiseau au moment du rapport. La réserve elle-même ne sait pas qu'on compte.
- `public private(set)` (PHP 8.4) : le compte se lit de l'extérieur, mais seul le compteur le modifie.

## Adapter ou Decorator ?

Les deux enveloppent un objet. L'adaptateur **change l'interface** (`honk()` devient `quack()`). Le décorateur **garde la même interface** et ajoute un comportement : on peut donc empiler les décorateurs.


# Solution du TP Proxy

`src/Ringing/CachedRingRegistry.php` implémente `RingRegistry`, comme le vrai registre. Il le garde, et ne lui transmet une bague que si elle n'est pas déjà dans son tableau : `$this->birds[$ring] ??= $this->registry->lookup($ring)`.

Le code qui interroge le registre ne change pas : il reçoit un `RingRegistry`, et ne sait pas s'il a le vrai ou le proxy.

Même forme que `QuackCounter` : une enveloppe de la même interface. L'intention diffère : le décorateur ajoute un comportement et l'appel passe toujours. Le proxy contrôle l'accès à l'objet : ici, il évite l'appel.

Une bague inconnue lève une exception avant l'affectation : rien n'est mis en cache, et la requête repartira au prochain appel.
