# TP Proxy : interroger le fichier national une seule fois par bague

**Partir de** `etape-2` · **Solution** `etape-2-proxy` · **Durée** 15 minutes

```
git add -A && git commit -m "Mon TP 9"
git fetch
git switch -c tp-proxy origin/etape-2
```

## Objectif

Le fichier national des bagues, `NationalRegistry`, répond à `lookup('FR-0001')` par la fiche de l'oiseau. Chaque appel est une requête lente et facturée : `$requests` les compte. Pendant une matinée de baguage, on demande souvent la même bague.

Vous écrivez un **proxy de cache** : un objet qui offre la même interface que le registre, le garde, et ne lui transmet une bague que la première fois.

```
vendor/bin/phpunit --group tp-proxy   # 5 tests rouges au départ
```

## Le proxy (12 min)

Créez `src/Ringing/CachedRingRegistry.php`, namespace `Colvert\Ringing` :
- il implémente `RingRegistry` ;
- le constructeur reçoit le vrai registre, n'importe quel `RingRegistry` ;
- `lookup()` rend la fiche déjà connue, sinon la demande au registre et la garde, dans un tableau indexé par la bague.

C'est fini quand `vendor/bin/phpunit --group tp-proxy` et `vendor/bin/phpunit` sont verts.

## Règles

- Ne modifiez ni `RingRegistry`, ni `NationalRegistry`.
- Le proxy ne connaît pas `NationalRegistry` : il ne voit qu'un `RingRegistry`.

## Pour aller plus loin

- Quelle différence avec `QuackCounter` du TP 9 ? Les deux enveloppent un objet de la même interface.
- Une bague inconnue lève une exception. Faut-il la mettre en cache ?
