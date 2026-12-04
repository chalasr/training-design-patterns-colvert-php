# Étape 4 : solution du TP 11 (State)

- `RingingState` est l'interface de l'**état** : une méthode par action, qui rend l'état suivant ou lève `RingingRefused`.
- Un **état concret** par statut : `Observed`, `Captured`, `Ringed`, `Released`, `InCare`. Chacun ne redéfinit que les actions qu'il permet.
- `BaseState` refuse tout par défaut, avec le même message. Sans elle, chaque état répéterait trois ou quatre refus.
- `RingingRecord` est le **contexte** : il garde l'état courant et lui délègue chaque action. Plus aucun `if` sur le statut.
- La règle « jamais deux bagues » reste un `if` dans `Captured` : elle dépend d'une donnée de la fiche, pas seulement du statut.

## Ajouter un statut, ajouter une action

- Ajouter un **statut** (`InCare`) : une classe, et une ligne dans chaque état qui y mène. Rien dans les autres.
- Ajouter une **action** (`treat()`) : une méthode dans l'interface, dans `BaseState`, dans le contexte, et dans chaque état qui l'accepte. C'est le coût du pattern : il facilite les nouveaux statuts, pas les nouvelles actions.

## Et un `enum` ?

Un `enum` PHP peut porter des méthodes : `enum RingingStatus { case Observed; ... public function capture(): self { return match ($this) { ... }; } }`. Pour quelques statuts et des transitions simples, c'est plus court, et c'est ce que fait Pronto avec `OrderStatus`. Le pattern State devient utile quand chaque état a beaucoup de comportement, ou des données propres.
