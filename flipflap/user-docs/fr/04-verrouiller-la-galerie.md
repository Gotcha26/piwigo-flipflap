# 04. Verrouiller la galerie

> *« On verrouille pour intervenir. Le piège, c'est d'oublier de rouvrir. »*

## Sommaire

- [Ce que verrouiller veut dire](#ce-que-verrouiller-veut-dire)
- [Où se trouve l'interrupteur](#où-se-trouve-linterrupteur)
- [Les coupures en masse verrouillent la galerie](#les-coupures-en-masse-verrouillent-la-galerie)
- [L'avertissement qui vous rappelle le verrou](#lavertissement-qui-vous-rappelle-le-verrou)
- [Aucun déverrouillage automatique](#aucun-déverrouillage-automatique)
- [L'interrupteur ne ment pas](#linterrupteur-ne-ment-pas)

---

## Ce que verrouiller veut dire

Verrouiller la galerie ferme **l'accès public** au site, le temps d'une intervention :

- vos **visiteurs** — et tout utilisateur qui n'est pas administrateur, connecté ou non —
  reçoivent une page d'indisponibilité,
  servie avec le code HTTP **503** (*service temporairement indisponible*), celui que les moteurs
  de recherche comprennent comme « repassez plus tard » plutôt que « cette page a disparu » ;
- **vous gardez l'administration entière** : rien ne change pour un administrateur connecté, qui
  continue de naviguer normalement dans la galerie comme dans le panneau.

flipflap **ne réimplémente rien** : il pilote le paramètre `gallery_locked` du cœur de Piwigo,
exactement le même que la page **Outils → Maintenance**. C'est le même verrou, avec la même
mécanique et les mêmes effets ; flipflap se contente de le placer là où l'on se trouve quand la
galerie va mal.

```
                     Galerie verrouillée
                              │
             ┌────────────────┴────────────────┐
             ▼                                 ▼
      Non-administrateur                Administrateur
             │                                 │
     Page d'indisponibilité            Tout fonctionne
        (HTTP 503)                   (galerie + admin)
```

## Où se trouve l'interrupteur

![Section : Maintenance & options avancées|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/ff-verrou.webp)

Sur la page de flipflap, dans la section **Maintenance & options avancées**, au bas de la page.
Dépliez-la : le premier interrupteur est **Verrouiller la galerie**.

Sous l'interrupteur, une ligne dit toujours l'état courant, en toutes lettres :

- *« Actuellement ouverte au public. »*
- *« Actuellement verrouillée : les visiteurs reçoivent une page d'indisponibilité. »*

Verrouiller demande confirmation — fermer un site au public mérite une seconde. Déverrouiller
n'en demande pas : rouvrir n'a jamais fait de dégât.

L'effet est **immédiat**. Il n'y a pas de bouton « Enregistrer » : l'interrupteur bascule, le
paramètre est écrit, c'est fait.

> **Cet interrupteur est un geste manuel, pas un réglage.** Il ne conditionne rien : l'ARU,
> « Tout désactiver » et le mode sans échec verrouillent la galerie **que l'interrupteur soit
> sur « ouverte » ou non**, et il n'existe aucune option pour l'éviter (voir la section
> suivante). Il sert à verrouiller *sans* couper de plugin, et à rouvrir ensuite.

## Les coupures en masse verrouillent la galerie

Il n'y a **pas de réglage** pour cela : chaque geste qui coupe les plugins en masse verrouille la
galerie **avant** d'agir, à chaque fois — sauf si elle est déjà verrouillée, auquel cas il n'y a
rien à faire. Sont concernés :

- la [tuile d'arrêt d'urgence (ARU)](Arret-D-Urgence) de l'accueil de l'administration ;
- le bouton **« Tout désactiver »** de la page flipflap ;
- l'activation du [mode sans échec](Mode-Sans-Echec).

**« Désactiver la sélection »** n'est pas concerné : couper quelques plugins choisis à la main
n'est pas une coupure en masse.

C'est délibéré. Dès que l'on coupe des plugins en masse, la galerie peut se dégrader pour vos
visiteurs : pages cassées, fonctions manquantes, voire contenu qu'un plugin de protection
dissimulait. Un seul geste met donc le site à l'abri *et* isole les plugins, sans rien à
préparer à froid. La confirmation de chacun de ces gestes le dit avant que vous validiez.

Si le verrou ne peut pas être posé, la coupure a lieu quand même — couper prime sur fermer — et
l'échec est signalé, jamais passé sous silence.

Verrouiller reste, par ailleurs, une action que vous pouvez faire seul, à tout moment, avec
l'interrupteur ci-dessus.

## L'avertissement qui vous rappelle le verrou

![Avertissement de galerie verrouillée|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/ff-verrou-avertissement.webp)

Tant que votre galerie est verrouillée, flipflap affiche sur **chaque page d'administration** un
avertissement :

> Votre galerie est verrouillée : vos visiteurs reçoivent une page d'indisponibilité et vous
> êtes seul à la voir encore. — **La déverrouiller maintenant**

Le lien est actif : un clic rouvre la galerie, sans chercher l'onglet Maintenance — il déclenche
l'action native de la page **Outils → Maintenance**, sur laquelle vous êtes ensuite redirigé.

Pourquoi cet ajout ? Parce que le message que Piwigo affiche par défaut dans cette situation est
*« The gallery is locked for maintenance. Please, come back later. »* — « revenez plus tard ».
C'est une phrase adressée à un visiteur, et l'administrateur lit exactement la même. Rien ne lui
dit où déverrouiller, ni même qu'il en a le pouvoir. On verrouille pour intervenir, on répare, et
la galerie reste fermée au public parce que plus rien n'attire l'attention sur le verrou.

> 💡 L'avertissement se déclenche sur **l'état réel de la galerie**, quelle que soit l'origine du
> verrou : l'interrupteur de flipflap, un ARU, la page **Outils → Maintenance** de Piwigo, ou un
> autre plugin. Il vaut donc même pour qui n'utilise jamais l'interrupteur de flipflap.

## Aucun déverrouillage automatique

flipflap **ne rouvre jamais votre galerie tout seul**. En particulier :

- rallumer les plugins ne déverrouille pas la galerie ;
- oublier l'état mémorisé ne déverrouille pas la galerie ;
- une coupure en masse qui a verrouillé la galerie ne la rouvre pas quand vous rallumez les plugins
  (ou quittez le mode sans échec).

C'est délibéré. Le moment où le public revient est une décision — souvent prise après une
vérification, parfois plusieurs heures après la réparation. Un outil qui rouvrirait le site à
votre place se tromperait forcément un jour, et ce jour-là il exposerait une galerie que vous
saviez encore cassée.

Le verrou se lève à la main, par l'interrupteur de flipflap, par le lien de l'avertissement, ou
par la page **Outils → Maintenance**. Les trois font la même chose.

## L'interrupteur ne ment pas

Si l'écriture du paramètre échoue — base en lecture seule, permission refusée, incident — flipflap
affiche le message d'erreur **et remet l'interrupteur sur l'état réel de la galerie**, relu auprès
du serveur. Si cette relecture échoue à son tour, l'interrupteur revient sur l'état d'avant votre
clic, le dernier confirmé. Jamais sur l'état que vous aviez demandé.

C'est une propriété importante pour un outil de secours : un interrupteur qui afficherait
« verrouillée » alors que le site est resté ouvert vaut moins que pas d'interrupteur du tout.
Pour la même raison, l'état affiché est relu **à chaque chargement de la page**, jamais mis en
cache : le verrou a pu être posé ou levé ailleurs entre-temps.
