# 05. Le mode sans échec des plugins

> *« Tout couper d'un coup, sans rien défaire. »*

## Sommaire

- [Ce que fait le mode sans échec](#ce-que-fait-le-mode-sans-échec)
- [Mode sans échec ou « Tout désactiver »](#mode-sans-échec-ou--tout-désactiver-)
- [L'activer](#lactiver)
- [Un correctif du cœur est nécessaire](#un-correctif-du-cœur-est-nécessaire)
- [En sortir](#en-sortir)
- [L'interrupteur ne ment pas](#linterrupteur-ne-ment-pas)

---

## Ce que fait le mode sans échec

Le mode sans échec rend **tous les plugins sans effet d'un coup**, le temps d'investiguer un
blocage. Votre administration, elle, reste accessible.

Il ne touche **à aucune ligne de la base de données**. Il pose un simple fichier,
`local/config/plugins_safe_mode`, que le cœur de Piwigo lit *avant* de charger les plugins : s'il
existe, aucun plugin n'est chargé. Retirer le fichier rétablit tout à l'identique.

C'est la différence essentielle avec le cycle [couper / rallumer](Desactiver-Et-Restaurer) : rien n'est
désactivé, donc rien n'est à mémoriser, et rien ne peut être oublié en route.

## Mode sans échec ou « Tout désactiver »

| | Mode sans échec | Tout désactiver |
| --- | --- | --- |
| Ce que ça modifie | Un fichier, rien en base | L'état de chaque plugin, en base |
| Le code de désactivation des plugins | **Jamais exécuté** | Exécuté, plugin par plugin |
| Pour revenir en arrière | Quitter le mode | Tout rallumer, depuis l'état mémorisé |
| Si un plugin plante en se désactivant | Sans objet | Signalé dans le compte rendu |
| flipflap pendant l'opération | Sans effet lui aussi | Toujours actif |

Le mode sans échec est le geste le plus sûr quand le code même des plugins est suspect : il
n'exécute rien de ce qu'ils contiennent. « Tout désactiver » est le bon choix quand vous voulez
ensuite réactiver les plugins un par un pour trouver le coupable.

## L'activer

![Interrupteur : Mode sans échec des plugins|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/ff-mode-sans-echec.webp)

Dans la section **Maintenance & options avancées** de la page flipflap, l'interrupteur
**Mode sans échec des plugins** (réservé au webmestre). Sous lui, une ligne dit toujours l'état courant :

- *« Inactif : les plugins se chargent normalement. »*
- *« Actif : les plugins sont sans effet. »*

L'activer demande confirmation (*« Activer le mode sans échec ? »*), et la boîte dit ce qui va se
passer : les plugins du site seront sans effet jusqu'à la sortie du mode, rien n'est désactivé, et
flipflap — sans effet lui aussi — ne sera plus affiché. Si la galerie n'est pas déjà verrouillée, elle l'est **d'abord**
(voir [Verrouiller la galerie](Verrouiller-La-Galerie#les-coupures-en-masse-verrouillent-la-galerie)) ; sortir du mode
ne la rouvre pas. L'effet est **immédiat** : le mode
s'applique dès la confirmation, sans attendre.

Une fois le mode activé, flipflap vous **ramène automatiquement sur l'accueil de l'administration**
(`admin.php`) : sa propre page étant désormais sans effet, elle ne pourrait plus s'afficher. C'est
là que se trouve le bandeau orange du mode sans échec.

## Un correctif du cœur est nécessaire

![Bandeau du mode sans échec|450](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/ff-bandeau-sans-echec.webp)

L'interrupteur de flipflap ne fait que poser le fichier. C'est **un correctif du cœur de Piwigo**
qui le lit pour ne charger aucun plugin — et ce correctif est **absent d'un Piwigo standard**.

> **⚠️ Sans ce correctif, l'interrupteur est grisé**, avec la note *« Nécessite un correctif du
> cœur de Piwigo, absent de cette installation. »* Le fichier n'aurait aucun effet : flipflap
> refuse donc l'activation, plutôt que de vous laisser croire vos plugins neutralisés.

Une exception : si le fichier est **déjà posé** alors que le correctif est absent (posé à la main,
ou avant le retrait du correctif), l'interrupteur reste actif — pour vous permettre de le
**retirer**.

Avec le correctif, la confirmation est visible : une fois le mode actif, un bandeau **« Mode sans
échec actif : les plugins sont sans effet. »** apparaît en haut de l'administration.

## En sortir

Depuis le bandeau en haut de l'administration, bouton **Quitter le mode sans échec**. Comme
flipflap est lui aussi sans effet pendant le mode, c'est le seul chemin depuis l'interface.

Si l'administration elle-même ne répond plus, supprimez à la main le fichier
`local/config/plugins_safe_mode` (par FTP ou par le gestionnaire de fichiers de votre
hébergeur) : le mode est quitté dès le prochain chargement.

Lorsqu'un plugin a fait tomber une page, le bandeau peut en outre désigner le plugin
probablement responsable, avec un bouton **Désactiver ce plugin** et un rapport d'erreur
copiable.

## L'interrupteur ne ment pas

Comme pour le verrou de galerie, si l'écriture du fichier échoue (dossier en lecture seule,
permission refusée), flipflap affiche l'erreur **et remet l'interrupteur sur l'état réel**, relu
auprès du serveur. Si cette relecture échoue à son tour, l'interrupteur revient sur l'état d'avant
votre clic, le dernier confirmé. Et l'état affiché est relu **à chaque chargement de la page** : le fichier a pu
être posé ou retiré à la main depuis.
