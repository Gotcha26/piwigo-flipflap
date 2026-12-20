# 01. Premiers pas avec flipflap

> *« L'interrupteur qu'on installe quand tout va bien, pour le jour où plus rien ne va. »*

## Sommaire

- [01. Premiers pas avec flipflap](#01-premiers-pas-avec-flipflap)
  - [À quoi sert flipflap](#à-quoi-sert-flipflap)
  - [Ce que flipflap ne fait pas](#ce-que-flipflap-ne-fait-pas)
  - [Installation](#installation)
  - [Gérance](#gérance)
  - [Où le trouver](#où-le-trouver)

---

![Tuile de flipflap sur la première page de l'administration|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/tuile-admin.webp)

## À quoi sert flipflap

Une mise à jour de plugin tourne mal, un conflit de thème blanchit le panneau
d'administration, la galerie devient injoignable. Le réflexe habituel est de désactiver les
plugins un par un — depuis une page qui peut elle-même être cassée, et sans garder trace de ce
qui tournait avant.

***flipflap*** existe pour ce moment-là : **une page, un bouton, tous les autres plugins
coupés**.

L'essentiel n'est pas de couper. N'importe quel administrateur sait le faire depuis la page
**Plugins** du cœur. L'essentiel est de **tout rallumer correctement ensuite**, sans avoir à se
souvenir de ce qui tournait cinq minutes plus tôt. flipflap tient cette liste à votre place.

```
        Galerie en panne
               │
               ▼
     ┌───────────────────┐
     │  flipflap MÉMORISE│   la liste des plugins actifs est écrite en base
     │  puis DÉSACTIVE   │   AVANT que le premier ne soit coupé
     └───────────────────┘
               │
               ▼
        Vous diagnostiquez
        (galerie nue, admin intact)
               │
               ▼
     ┌───────────────────┐
     │  flipflap RALLUME │   la même liste, dans l'ordre, en signalant
     │  ce qu'il a noté  │   tout ce qui a changé entre-temps
     └───────────────────┘
```

Vous le retrouvez dans le menu **Plugins** de l'administration, et sous forme de **tuile d'arrêt
d'urgence** sur l'accueil (voir [La tuile d'arrêt d'urgence](Arret-D-Urgence)). Il fonctionne dès
l'activation, sans réglage préalable.

## Ce que flipflap ne fait pas

Autant le dire tout de suite, pour éviter les mauvaises surprises le jour où ça compte :

| flipflap **ne** … | Précision |
| --- | --- |
| ne répare aucun plugin | Il les coupe et les rallume. Le diagnostic reste le vôtre. |
| ne se désactive jamais lui-même | Il perdrait la page capable de tout rallumer. Voir [Le cycle couper / rallumer](Desactiver-Et-Restaurer#flipflap-ne-se-coupe-jamais-lui-même). |
| ne désactive jamais un plugin qu'il n'a pas noté | Rallumer ne défait pas ce que vous avez activé volontairement depuis la coupure. |
| ne rouvre jamais la galerie tout seul | Le verrou se lève à la main, et seulement à la main. Voir [Verrouiller la galerie](Verrouiller-La-Galerie). |
| ne touche pas aux thèmes ni au cœur | Son périmètre s'arrête aux plugins. |

## Installation

1. Depuis **Administration → Plugins → Ajouter un plugin**, cherchez *flipflap* et installez-le.  
   **Ou**, à la main : décompressez l'archive ZIP et déposez le dossier *racine*
   dans le répertoire `plugins/` de votre installation Piwigo (par FTP ou par le gestionnaire de
   fichiers de votre hébergeur).
2. Activez-le depuis **Administration → Plugins → Liste → Désactivés**, comme n'importe quel autre plugin.
3. Ouvrez sa page une fois pour vérifier qu'elle s'affiche — puis oubliez-le jusqu'au jour où
   autre chose casse.

> 💡 **Installez-le avant d'en avoir besoin.** Un interrupteur de secours disponible directement depuis l'écran d'administration de sa galerie est quand même 100 fois plus pratique que d'aller se perdre et de risquer de faire de grosses bêtises dans la base de données !

## Gérance

flipflap est **réservé au webmestre**, et à lui seul. Il n'est pas partageable avec les autres
administrateurs : un administrateur simple ne voit ni son entrée dans le menu, ni la tuile d'arrêt
d'urgence, et sa page lui est refusée.

C'est le même principe que le cœur de Piwigo, qui réserve l'activation et la désactivation des
plugins au webmestre. Voir aussi [FAQ et dépannage](Questions-Frequentes#cette-action-est-réservée-au-webmestre).

## Où le trouver

| Ressource | Lien |
|---|---|
| Page officielle | https://pro.julien-moreau.fr/products/flipflap/ |
| Projet | https://github.com/Gotcha26/piwigo-flipflap |
| Documentation | https://github.com/Gotcha26/piwigo-flipflap/wiki/Premiers-Pas |
| Fiche Piwigo | https://fr.piwigo.org/ext/index.php?eid=1108 |
| Auteur | Gotcha (Julien Moreau) — https://julien-moreau.fr |
