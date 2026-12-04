# Étape 1 : solution du TP 8 (Adapter)

- `GooseAdapter` et `ElectronicCallAdapter` implémentent `Quackable`, l'interface que le recensement attend.
- Chacun **garde** l'objet de `BirdLib` et **traduit** l'appel : `quack()` devient `honk()`, ou `emit(440)`.
- La fréquence est un réglage de l'adaptateur, passé par celui qui assemble la réserve (`Reserve::build()`). L'appeau ne la connaît pas, le recensement non plus.
- `Census` et `Report` n'ont pas changé : c'est tout l'intérêt.

## Pourquoi pas l'héritage, ni `__call()` ?

- Hériter de `Goose` exposerait `honk()` au recensement, et lierait Colvert aux détails de `BirdLib`. Ici, c'est même impossible : `Goose` est `final`.
- `__call()` transmettrait n'importe quel appel à l'oie, sans contrôle ni autocomplétion. L'adaptateur explicite dit exactement ce qu'il offre.
