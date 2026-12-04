# TP 11 : State, la fiche de baguage

**Partir de** `etape-3` · **Solution** `etape-4` · **Durée** 35 minutes

```
git add -A && git commit -m "Mon TP 10"
git switch -c tp11 origin/etape-3
```

## Objectif

Pour suivre un oiseau, on le bague : on le capture, on lui pose une bague numérotée, on le relâche. Des mois plus tard, on peut le recapturer et lire sa bague. La fiche de baguage, `src/Ringing/RingingRecord.php`, suit ce cycle. Chacune de ses méthodes commence par un `if/elseif` sur le statut de l'oiseau.

Le centre de soins de la réserve ouvre : un oiseau capturé ou bagué peut être mis **en soins**. Avec le code actuel, il faudrait ajouter une branche dans chaque méthode. Vous remplacez ces `if/elseif` par le pattern **State** : un objet par statut, qui sait ce qu'on peut faire dans ce statut.

```
vendor/bin/phpunit --group tp11       # 6 tests rouges au départ
```

## 1. Le diagramme (5 min)

Lisez `RingingRecord`. Sur papier, dessinez les quatre statuts (`observé`, `capturé`, `bagué`, `relâché`) et, pour chaque action (`capture`, `attachRing`, `release`), la flèche vers le statut suivant. Les actions sans flèche sont refusées.

## 2. Un objet par statut (20 min)

Dans `src/Ringing/`, namespace `Colvert\Ringing` :
- **L'état** : l'interface `RingingState`. Chaque action reçoit la fiche et rend l'état suivant, ou lève `RingingRefused` :
  ```php
  interface RingingState
  {
      public function name(): string;

      public function capture(RingingRecord $record): RingingState;

      public function attachRing(RingingRecord $record): RingingState;

      public function release(RingingRecord $record): RingingState;
  }
  ```
- **Les états concrets** : `Observed`, `Captured`, `Ringed`, `Released`. Chacun rend son nom (`'observé'`...) et redéfinit ses actions.
- **Le contexte** : `RingingRecord` garde son état dans une propriété, qui part de `new Observed()`, et lui délègue chaque action :
  ```php
  public function capture(): void
  {
      $this->state = $this->state->capture($this);
  }
  ```
  `attachRing()` délègue d'abord, puis enregistre la bague. `status()` rend le nom de l'état.

Les messages de refus ne changent pas : `"Gaston : impossible de capturer, l'oiseau est bagué"`. L'état lit le nom de l'oiseau et sa bague sur la fiche : `$record->bird`, `$record->ring()`.

**Conseil.** La plupart des actions sont refusées. Une classe abstraite `BaseState`, qui implémente `RingingState` et refuse tout par défaut, évite de répéter les refus : chaque état ne redéfinit que ce qu'il permet.

Point d'étape : `vendor/bin/phpunit` vert, et le premier test du groupe `tp11` vert : plus aucun `if` dans `RingingRecord`.

## 3. En soins (10 min)

Une nouvelle action, `treat()` (« soigner »), et un nouvel état, `InCare`, de nom `'en soins'` :
- un oiseau capturé ou bagué peut être mis en soins ;
- un oiseau en soins ne peut qu'être relâché, une fois guéri ;
- partout ailleurs, `treat()` est refusé : `"Gaston : impossible de soigner, l'oiseau est observé"`.

C'est fini quand `vendor/bin/phpunit --group tp11` et `vendor/bin/phpunit` sont verts.

## Pour aller plus loin

- Pour ajouter un **statut**, combien de fichiers avez-vous touchés ? Et pour ajouter une **action** ?
- Les statuts de commande de Pronto sont un `enum`. Un `enum` PHP peut avoir des méthodes : esquissez `enum RingingStatus` avec une méthode `capture(): self` et un `match ($this)`. Qu'est-ce qui se lit le mieux ?
