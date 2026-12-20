# 02. Le cycle couper / rallumer

> *« Couper est facile. Ce qui est difficile, c'est de savoir quoi rallumer. »*

## Sommaire

- [02. Le cycle couper / rallumer](#02-le-cycle-couper--rallumer)
  - [La page en un coup d'œil](#la-page-en-un-coup-dœil)
  - [Choisir ce qu'on coupe](#choisir-ce-quon-coupe)
  - [Lancer la coupure](#lancer-la-coupure)
  - [Ce que flipflap écrit, et quand](#ce-que-flipflap-écrit-et-quand)
  - [Lire le compte rendu](#lire-le-compte-rendu)
  - [Rallumer](#rallumer)
  - [Ne pas réveiller un plugin](#ne-pas-réveiller-un-plugin)
  - [Quand la réalité a bougé](#quand-la-réalité-a-bougé)
  - [Un seul état, jamais un historique](#un-seul-état-jamais-un-historique)
  - [Oublier l'état mémorisé](#oublier-létat-mémorisé)
  - [flipflap ne se coupe jamais lui-même](#flipflap-ne-se-coupe-jamais-lui-même)

---

## La page en un coup d'œil

![Panneau de configuration de flipflap|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/config.webp)

La page de flipflap tient en quatre sections, toujours dans le même ordre :

| Section | Rôle |
| --- | --- |
| **Rallumer** | Ce que flipflap a mémorisé, et depuis quand.<br>Vide tant que vous n'avez rien coupé. |
| **Désactiver des plugins** | La liste de vos plugins actuellement actifs, prêts à être coupés. |
| **Maintenance & options avancées** | Le verrouillage proposé à la suite du déclenchement de flipflap.<br>Le [mode sans échec des plugins](Mode-Sans-Echec).<br>Le comportement des accordéons. |
| **Aide & support** | Tous les boutons nécessaires pour signaler un problème ou pour s'informer. |

## Choisir ce qu'on coupe

![Section : Désactiver des plugins|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/ff-desactiver.webp)

La section **Désactiver des plugins** liste **tous vos plugins actuellement actifs**, un par
carte, avec leur numéro de version. Toutes les cases sont **cochées d'avance** : le cas
courant est de tout couper, et une urgence n'est pas le moment de cliquer vingt fois.

Décochez ce que vous voulez laisser tourner. Rien n'est enregistré à ce stade — la sélection ne
vit que dans la page, tant que vous n'avez pas lancé la coupure.

flipflap figure lui aussi dans la liste, **grisé et sans case à cocher** : voir
[plus bas](#flipflap-ne-se-coupe-jamais-lui-même).

## Lancer la coupure

Deux boutons, deux intentions :

| Bouton | Effet |
| --- | --- |
| **« Désactiver la sélection »** | Coupe uniquement les plugins dont la case est cochée. Part immédiatement. |
| **« Tout désactiver »** | Coupe la totalité des plugins actifs, quelles que soient les cases. Demande confirmation, et **verrouille d'abord la galerie** (voir [Verrouiller la galerie](Verrouiller-La-Galerie#les-coupures-en-masse-verrouillent-la-galerie)). |

**« Tout désactiver »** demande confirmation, **« Désactiver la sélection »** non. Ce n'est pas une
incohérence : la sélection *est* la confirmation — vous avez déjà passé la liste en revue.
**« Tout désactiver »** ignore ce que vous venez de décocher, et c'est cela qui mérite qu'on redemande.

Pendant l'opération, la page affiche une ligne de progression : `3 / 12 — nom-du-plugin`. Chaque
plugin est traité **un par un**, dans sa propre requête. C'est délibéré : si le code de
désactivation d'un plugin tiers provoque une erreur fatale, seule *sa* requête meurt. Les
suivantes partent quand même, et vous obtenez un compte rendu complet au lieu d'une page blanche.

## Ce que flipflap écrit, et quand

C'est le point le plus important de tout le plugin, alors autant l'écrire noir sur blanc :

> **⚠️ flipflap enregistre la liste des plugins à rallumer AVANT d'en désactiver le premier.**

L'ordre n'est pas anodin. Si la coupure s'interrompt en cours de route — erreur fatale d'un
plugin, connexion perdue, onglet fermé, coupure de courant — les plugins déjà coupés restent
récupérables, parce que leur nom était écrit avant que flipflap n'y touche.

```mermaid
sequenceDiagram
    participant V as Vous
    participant F as flipflap
    participant B as Base de données
    participant P as Plugins

    V->>F: Tout désactiver
    F->>B: Inscrit la liste complète
    B-->>F: Écrit ✔
    Note over F,B: À partir d'ici, la liste survit à tout
    loop un plugin à la fois
        F->>P: Désactive le plugin
        P-->>F: OK, ou échec signalé
    end
    F-->>V: Compte rendu
```

L'inverse — désactiver d'abord, noter ensuite — aurait produit exactement le scénario que
flipflap existe pour éviter : une galerie aux plugins coupés et aucune liste pour les rallumer.

## Lire le compte rendu

![Compte rendu après une coupure|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/ff-compte-rendu.webp)

À la fin de l'opération, flipflap affiche ce qu'il a fait. Les lignes possibles dépendent du
geste.

**Après une coupure :**

| Ligne | Signification |
| --- | --- |
| `3 plugins désactivés, 1 échec.` | Le décompte global, accordé au nombre. |
| `Écartés, non mémorisés : …` | Ces plugins n'ont pas été inscrits à l'état, donc pas touchés. |
| `Échecs : …` | Ces plugins n'ont pas pu être désactivés. Ils restent actifs. |
| `X a provoqué une erreur fatale et a été ignoré.` | Le plugin lui-même a planté pendant sa désactivation. |
| `X n'a pas répondu correctement.` | Cas incertain — voir la [FAQ](Questions-Frequentes#un-plugin-na-pas-répondu-correctement). |

**Après un rallumage :**

| Ligne | Signification |
| --- | --- |
| `2 plugins rallumés, 0 échec.` | Le décompte global, accordé au nombre. |
| `Introuvables : …` | Leur dossier a disparu : rien à rallumer, entrée retirée de la liste. |
| `Laissés éteints : …` | Marqués « Ne pas réveiller » : non rallumés, entrée retirée de la liste. |
| `Activés depuis la coupure, non touchés : …` | Activés après la coupure, jamais inscrits : laissés tels quels. |
| `Échecs : …` | Ces plugins n'ont pas pu être rallumés. |
| `X a provoqué une erreur fatale et a été ignoré.` | Le plugin lui-même a planté pendant sa réactivation. |
| `X n'a pas répondu correctement.` | Cas incertain — voir la [FAQ](Questions-Frequentes#un-plugin-na-pas-répondu-correctement). |
| `L'état est conservé pour les 2 plugins en échec.` | Leur nom reste dans la liste : vous pourrez réessayer. |

Un échec n'est jamais silencieux et ne fait jamais perdre l'entrée correspondante. Le principe
tient en une phrase : **tant qu'un plugin n'est pas revenu, son nom reste dans la liste**.

## Rallumer

![État mémorisé|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/memory-state.webp)

La section **Rallumer** affiche ce que flipflap a mémorisé :

- la **date de la première coupure** (et, s'il y en a eu d'autres, la date du dernier ajout) ;
- le **nombre de plugins à rallumer** ;
- la **liste** de ces plugins, avec leur version au moment où ils ont été coupés.

Un bouton rallume tout : **« Tout rallumer »**. Il n'y a rien à cocher. Pour tout rallumer **sauf**
un plugin que vous jugez suspect, voir [Ne pas réveiller un plugin](#ne-pas-réveiller-un-plugin).

Si rien n'a changé depuis la coupure, flipflap rallume sans poser de question. Le message
« Aucun état mémorisé. Tous vos plugins actifs le sont volontairement. » signifie qu'il n'y a
rien à restaurer — c'est l'état normal d'une galerie qui va bien.

## Ne pas réveiller un plugin

![Ne pas réveiller|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/do-not-waking-up.webp)

Vous avez coupé tous vos plugins, isolé le coupable : un plugin que vous ne voulez **surtout pas**
rallumer.  
→ Chaque carte de la section **Rallumer** porte un bouton rouge **« Ne pas réveiller »**.

- Un clic marque le plugin : sa carte passe en rouge, son nom est barré, la mention
  *« Ne sera pas réveillé »* apparaît et le bouton devient **« Annuler »**. Un second clic lève la
  marque.
- La marque est **enregistrée** : elle survit au rechargement de la page et à la fermeture du
  navigateur.
- Le compteur *« N plugins à rallumer »* ne compte plus les plugins marqués.

Au prochain **« Tout rallumer »**, le plugin marqué **reste éteint** et **sort de la liste** de
flipflap. Le compte rendu le dit : *« Laissés éteints : … »*. À partir de là, c'est un plugin
ordinaire, installé et inactif : le supprimer, le mettre à jour ou le rallumer un jour est une
décision qui vous revient, depuis la page **Plugins** du cœur — cela sort du cadre de flipflap.

Marquer un plugin n'ouvre **pas** l'écran des écarts : c'est un choix de votre part, pas une
surprise. Et si tous les plugins de la liste sont marqués, **« Tout rallumer »** ne rallume rien et
se contente de vider la liste.

> 💡 Même si un autre outil appelait directement le service de réactivation, flipflap refuse
> de réveiller un plugin marqué : la protection est côté serveur, pas seulement dans la page.

## Quand la réalité a bougé

Entre la coupure et la restauration, le monde peut avoir changé : vous avez réactivé un plugin *"pour voir"*
à la main, un dossier a été supprimé, un nouveau plugin a été installé... tout ça en oubliant que vous aviez
un état "mémorisé" activé.  
Heureusement flipflap vérifie tout cela **avant de toucher à quoi que ce soit**, et classe en quatre catégories :

| Catégorie | Ce que flipflap en fait |
| --- | --- |
| **À rallumer** | Le cas normal : le plugin est présent, inactif, attendu. Il est réactivé. |
| **Introuvables — dossier supprimé, rien à rallumer** | Rien à rallumer. Signalé, jamais escamoté en silence. |
| **Déjà rallumés à la main** | Laissés tranquilles, et retirés de la liste. |
| **Activés depuis la coupure — ils ne seront pas touchés** | **Jamais touchés.** Rallumer ne désactive rien, par principe. |

Si l'une des deux catégories du milieu est non vide, flipflap affiche l'écran **« L'état a
changé depuis la coupure »** avant d'agir : le résultat ne correspondrait plus à ce qu'un simple
**« Tout rallumer »** laisse attendre, donc il vous montre les écarts et attend votre accord. Le
bouton **« Rallumer quand même »** poursuit.

Une restauration sans surprise ne passe jamais par cet écran. Les plugins marqués
**« Ne pas réveiller »** n'y figurent pas non plus, et le constat prime sur la marque : un plugin
marqué dont le dossier a disparu est *introuvable*, un plugin marqué que vous avez rallumé à la
main est *déjà rallumé*.

> 💡 Consulter les écarts ne modifie **rien**. Si vous refermez la page devant cet écran, votre
> état mémorisé est intact.

## Un seul état, jamais un historique

![Une seule liste mémorisée|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/memorised.webp)

flipflap tient **exactement une** liste de « plugins à rallumer ». Pas une par session, pas un
journal.

- La **première coupure** crée la liste.
- Une **coupure suivante**, avant restauration, **ajoute** les nouveaux noms à la même liste.
  Rien de ce qui s'y trouvait n'est écrasé ni perdu.
- La **date affichée** reste celle de la *première* coupure — c'est elle qui vous dit depuis
  combien de temps la galerie tourne amputée. La date du dernier ajout est affichée à côté.

Cette liste ne contient jamais flipflap lui-même : il ne se coupe pas, il n'y a donc rien à
rallumer le concernant.

## Oublier l'état mémorisé

Le bouton **« Oublier l'état mémorisé »** efface la liste sans rien réactiver. Il sert au cas où
vous avez rallumé vos plugins autrement, ou décidé qu'ils resteront coupés.

**C'est irréversible**, et flipflap le dit dans sa confirmation : les plugins concernés
resteront désactivés et devront être rallumés à la main. Après l'oubli, la page revient à son
état de repos — « Aucun état mémorisé ».

## flipflap ne se coupe jamais lui-même

flipflap est affiché dans la liste des plugins actifs, grisé, sans case à cocher. Ce n'est ni
un oubli ni un privilège : **si flipflap pouvait se couper, un arrêt d'urgence emporterait la
seule page capable de le défaire**. Un interrupteur de secours qui se coupe avec le reste n'est
plus un interrupteur de secours.

C'est aussi pourquoi il est affiché plutôt que masqué : une liste où flipflap n'apparaît pas
ressemble à un bug, une carte grisée avec sa raison écrite dessous se comprend d'un coup d'œil.
