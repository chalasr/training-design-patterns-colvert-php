# TP 8 : Adapter, recenser l'oie et l'appeau électronique

**Partir de** `etape-0` · **Solution** `etape-1` · **Durée** 25 minutes

```
git clone https://github.com/chalasr/training-design-patterns-colvert-php.git colvert
cd colvert
composer install
git switch -c tp8
```

## Objectif

La réserve accueille une oie cendrée, Gertrude, et un appeau électronique qui imite le colvert. Tous deux viennent de la bibliothèque tierce `BirdLib` (`lib/BirdLib/`), que Colvert ne peut pas modifier :
- l'oie (`Goose`) a une méthode `honk()` ;
- l'appeau (`ElectronicCall`) a une méthode `emit(int $frequency)`, qui demande une fréquence en hertz.

Le recensement ne connaît que `quack()`. Vous écrivez un **adaptateur** pour chacun : un objet qui offre `quack()` et traduit l'appel vers la méthode de `BirdLib`.

```
vendor/bin/phpunit --group tp8        # 6 tests rouges au départ
```

## 1. Lire (3 min)

- `src/Quackable.php` et `src/Mallard.php` : l'interface et un canard.
- `lib/BirdLib/Goose.php` et `lib/BirdLib/ElectronicCall.php`.
- `tests/GooseAdapterTest.php` : ce que les tests attendent.

## 2. L'adaptateur de l'oie (7 min)

Créez `src/GooseAdapter.php`, namespace `Colvert` :
- il implémente `Quackable` ;
- le constructeur reçoit une `Goose` et la garde dans une propriété ;
- `quack()` fait crier l'oie, et rend son cri.

Terminé quand `vendor/bin/phpunit tests/GooseAdapterTest.php` est vert.

## 3. L'adaptateur de l'appeau (7 min)

Créez `src/ElectronicCallAdapter.php` :
- le constructeur reçoit l'appeau **et la fréquence** à utiliser : `new ElectronicCallAdapter(new ElectronicCall(), 440)` ;
- `quack()` rend ce que l'appeau émet à cette fréquence.

## 4. Brancher (5 min)

Dans `src/Reserve.php`, ajoutez deux oiseaux à la réserve, à la fin du tableau :
- `'Gertrude, oie cendrée'` : une oie de `BirdLib`, adaptée ;
- `'Appeau électronique'` : un appeau de `BirdLib`, adapté, réglé à 440 Hz.

C'est fini quand `vendor/bin/phpunit --group tp8` et `vendor/bin/phpunit` sont verts, et que `php bin/census` recense Gertrude et l'appeau.

## Règles

- Ne modifiez ni `lib/BirdLib/` ni les tests.
- Un adaptateur explicite : pas d'héritage de `Goose`, pas de `__call()`. Un test vérifie que l'adaptateur de l'oie n'offre pas `honk()`.

## Pour aller plus loin

- `GooseAdapter` aurait pu hériter de `Goose` (si elle n'était pas `final`). Qu'y gagnerait-on, qu'y perdrait-on ?
- Qui décide de la fréquence de l'appeau : l'appeau, l'adaptateur, ou celui qui assemble la réserve ?
- Un adaptateur avec `__call()` transmet tout appel inconnu à l'objet adapté. Pourquoi le test l'interdit-il ?
