# 03. La tuile d'arrêt d'urgence

> *« Le jour où ça compte, l'outil doit être là où vous êtes déjà. »*

## Sommaire

- [03. La tuile d'arrêt d'urgence](#03-la-tuile-darrêt-durgence)
  - [Pourquoi une tuile sur l'accueil](#pourquoi-une-tuile-sur-laccueil)
  - [Les deux visages de la tuile](#les-deux-visages-de-la-tuile)
  - [Couper depuis la tuile](#couper-depuis-la-tuile)
  - [Rallumer depuis la tuile](#rallumer-depuis-la-tuile)
  - [Quand la tuile ne propose rien](#quand-la-tuile-ne-propose-rien)
  - [Tuile ou page complète](#tuile-ou-page-complète)

---

![Tuile de flipflap sur la première page de l'administration|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/tuile-admin.webp)

## Pourquoi une tuile sur l'accueil

Quand une galerie va mal, l'accueil de l'administration est la première page qu'on ouvre par reflex.

flipflap ajoute donc **la tuile d'arrêt d'urgence (ARU)** parmi les pastilles de statut de
l'accueil (**Administration → Accueil**), à côté des compteurs de photos et d'albums. Elle a
exactement l'allure des pastilles natives de Piwigo, et se manipule en deux clics.

Elle n'est proposée qu'au **webmestre** : couper ou rallumer des plugins est un geste que le cœur
de Piwigo lui réserve, et un simple administrateur ne voit pas la tuile.

## Les deux visages de la tuile

![La tuile au repos et en attente|300](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/ff-tuile-deux-visages.webp)

La tuile ne fait pas la même chose selon qu'il y a, ou non, quelque chose de mémorisé :

| Aspect | Signification | Ce qu'un clic déclenche |
| :---: | --- | --- |
| **ARU** | Rien n'est mémorisé. La galerie tourne avec tous ses plugins. | Désactive **tous** les plugins actifs. |
| **`7` / en attente** | Sept plugins sont mémorisés et attendent d'être rallumés. | Rallume les sept. |

Autrement dit, la tuile bascule : elle coupe quand il n'y a rien à rallumer, elle rallume quand
il y a quelque chose en attente. Un seul emplacement, jamais deux boutons à distinguer dans
l'urgence.

Le survol donne toujours la phrase complète — *« flipflap — désactiver tous les plugins
actifs »* ou *« flipflap — rallumer les plugins en attente »*.

## Couper depuis la tuile

![Confirmation de l'arrêt d'urgence|380](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/ff-tuile-confirmation.webp)

Un clic ouvre une confirmation qui dit **ce qui va se passer**, pas seulement « êtes-vous
sûr ? » :

> **Désactiver les 7 plugins actifs ET verrouiller la galerie ?**
> Leur liste est mémorisée : vous pourrez les rallumer depuis cette tuile. Vos visiteurs, eux,
> recevront une page d'indisponibilité jusqu'à ce que vous déverrouilliez la galerie — rallumer
> les plugins ne la rouvre pas.

L'ARU verrouille **toujours** la galerie, avant de couper (voir [Verrouiller la
galerie](Verrouiller-La-Galerie#les-coupures-en-masse-verrouillent-la-galerie)), quelle que soit
la position de l'interrupteur « Verrouiller la galerie » de la page flipflap : cet interrupteur
est manuel, l'ARU ne le consulte pas. Si elle est **déjà
verrouillée**, il n'y a rien à verrouiller : le titre devient le suivant, et le corps le
rappelle :

> **Désactiver les 7 plugins actifs ?**
> Leur liste est mémorisée : vous pourrez les rallumer depuis cette tuile ou depuis la page de
> flipflap. La galerie est déjà verrouillée : vos visiteurs reçoivent une page d'indisponibilité.

On ne ferme pas une galerie au public sans l'avoir annoncé dans la boîte qu'on est en train de
lire.

Le traitement est **le même que depuis la page complète** : la liste est écrite en base avant la
première désactivation, les plugins sont traités un par un, et le compte rendu s'affiche à la fin
(`7 plugins désactivés, 0 échec.`). Voir [Ce que flipflap écrit, et
quand](Desactiver-Et-Restaurer#ce-que-flipflap-écrit-et-quand).

Sa dernière ligne dit toujours l'état du verrou : *« Galerie verrouillée : non accessible au
public. »* ou *« Galerie ouverte au public. »*.

Si le verrou était demandé mais n'a pas pu être posé, flipflap le signale explicitement — *« La
galerie n'a pas pu être verrouillée — les plugins ont tout de même été traités. »* — plutôt que
de vous laisser croire à une galerie fermée qui ne l'est pas.

## Rallumer depuis la tuile

Même geste, message adapté :

> **Rallumer les 7 plugins mémorisés ?**
> Les plugins introuvables et ceux que vous avez déjà rallumés à la main seront simplement
> retirés de la liste. La galerie est actuellement ouverte au public.

Si la galerie est verrouillée, la dernière phrase devient : *« La galerie reste verrouillée :
rallumer les plugins ne la déverrouille pas. »*

Le compte rendu suit la même forme — `7 plugins rallumés, 0 échec.` — et se termine, lui aussi,
sur l'état du verrou.

> **⚠️ Rallumer les plugins ne déverrouille jamais la galerie.** Si vous l'aviez verrouillée, elle
> le reste jusqu'à ce que vous décidiez de rouvrir. C'est votre décision, pas un effet de bord.

## Quand la tuile ne propose rien

Si aucun plugin n'est actif et que rien n'est mémorisé, un clic répond simplement *« Aucun
plugin actif à désactiver. »* et n'écrit rien. Aucun état vide n'est créé — flipflap ne mémorise
jamais une liste qui ne contient personne.

## Tuile ou page complète

Les deux surfaces travaillent sur **le même état mémorisé**. Couper depuis la tuile et rallumer
depuis la page (ou l'inverse) fonctionne exactement comme prévu.

| Vous voulez… | Utilisez |
| --- | --- |
| Tout couper, vite, sans réfléchir | La **tuile ARU** de l'accueil. |
| Choisir les plugins un par un | La **page flipflap**. |
| Voir ce qui est mémorisé, et depuis quand | La **page flipflap**. |
| Consulter les écarts avant de rallumer | La **page flipflap** — c'est elle qui affiche l'écran de comparaison. |
| Verrouiller ou rouvrir la galerie | La **page flipflap**, section *Maintenance & options avancées*. |
