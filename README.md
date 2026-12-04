# Colvert : projet de travaux pratiques, formation Design Patterns

Colvert suit une réserve ornithologique : il recense les oiseaux de la réserve d'après leur cri, et tient les fiches de baguage. Ce dépôt est le code des travaux pratiques du jour 3 : Adapter, Decorator, Proxy, Composite, State et Chain of Responsibility.

C'est du PHP objet ordinaire, sans framework. Tout le recensement tourne autour d'une seule interface, `Quackable` (`src/Quackable.php`) : un objet qui sait pousser un cri, `quack(): string`.

## Installation (une seule fois)

Deux possibilités. Choisissez **une** des deux.

**A. Avec PHP installé sur votre machine** (PHP 8.4 ou plus récent, et Composer) :

```
git clone https://github.com/chalasr/training-design-patterns-colvert-php.git colvert
cd colvert
composer install
vendor/bin/phpunit
php bin/census
```

**B. Avec Docker**, sans rien installer d'autre :

```
git clone https://github.com/chalasr/training-design-patterns-colvert-php.git colvert
cd colvert
docker compose up -d
docker compose exec php composer install
docker compose exec php vendor/bin/phpunit
docker compose exec php php bin/census
```

Avec Docker, préfixez par `docker compose exec php` les commandes `composer`, `vendor/bin/phpunit` et `php`. Les commandes `git` se lancent normalement.

Résultat attendu sur `etape-0` : `OK (14 tests, 22 assertions)`, puis le recensement de trois canards.

## Le code

| Fichier | Contenu |
|---|---|
| `src/Quackable.php` | l'interface du recensement : `quack(): string` |
| `src/Mallard.php`, `Teal.php`, `RubberDuck.php` | les canards de la réserve |
| `src/Census.php` | `Census::lines()`, le recensement : une ligne par oiseau, avec son cri |
| `src/Reserve.php` | `Reserve::build()`, les oiseaux de la réserve et leur nom |
| `src/Report.php` | le texte qu'affiche `php bin/census` |
| `src/Ringing/` | la fiche de baguage d'un oiseau (TP 11), le fichier national des bagues (TP Proxy) |
| `src/Sighting/` | les fiches d'observation et leur validation (TP 12) |
| `lib/BirdLib/` | une bibliothèque tierce : une oie et un appeau électronique. **On ne la modifie pas.** |
| `demos/` | les démonstrations du formateur |

## Vérifier son travail

```
vendor/bin/phpunit                    # le filet de sécurité : doit rester vert
vendor/bin/phpunit --testdox          # les mêmes tests, lus comme des phrases
vendor/bin/phpunit --group tp8        # les tests du TP 8 : rouges au départ
php bin/census                        # le recensement
```

## Déroulé des TP

Chaque étape corrigée a sa branche. **Chaque TP démarre de la branche de l'étape précédente**, dans une branche à vous. Avant de changer de branche, enregistrez votre travail, sinon Git refuse :

```
git add -A && git commit -m "Mon TP"
git switch -c tp9 origin/etape-1
```

| TP | Pattern | Partir de | Solution |
|---|---|---|---|
| [TP 8](docs/tp/tp8-adapter.md) | Adapter | `etape-0` | `etape-1` |
| [TP 9](docs/tp/tp9-decorator.md) | Decorator | `etape-1` | `etape-2` |
| [TP Proxy](docs/tp/tp-proxy.md) | Proxy | `etape-2` | `etape-2-proxy` |
| [TP 10](docs/tp/tp10-composite.md) | Composite | `etape-2` | `etape-3` |
| [TP 11](docs/tp/tp11-state.md) | State | `etape-3` | `etape-4` |
| [TP 12](docs/tp/tp12-chain.md) | Chain of Responsibility | `etape-4` | `etape-5` |

En retard ou bloqué ? Repartez de la solution de l'étape précédente. Chaque branche de solution contient un `SOLUTION.md` qui explique ses choix. Pour voir exactement ce qu'une étape a changé : `git diff origin/etape-0 origin/etape-1`.

Le test `tests/CensusJourneyTest.php` passe **à toutes les étapes, sans modification** : c'est le filet de sécurité.

## L'IA pendant les TP

Écrivez le code vous-mêmes : c'est en écrivant un pattern qu'on l'apprend. L'assistant sert de **relecteur** une fois votre version écrite (voir [AGENTS.md](AGENTS.md)).
