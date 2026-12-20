# 06. FAQ et dépannage

> *« Les questions qu'on se pose à 2 h du matin, rangées à l'avance. »*

## Sommaire

- [06. FAQ et dépannage](#06-faq-et-dépannage)
  - [Un plugin a provoqué une erreur fatale](#un-plugin-a-provoqué-une-erreur-fatale)
  - [Un plugin n'a pas répondu correctement](#un-plugin-na-pas-répondu-correctement)
  - [Que deviennent les plugins en échec](#que-deviennent-les-plugins-en-échec)
  - [Je n'atteins plus du tout mon administration](#je-natteins-plus-du-tout-mon-administration)
  - [Rallumer va-t-il désactiver ce que j'ai installé depuis](#rallumer-va-t-il-désactiver-ce-que-jai-installé-depuis)
  - [Un plugin de la liste a disparu du disque](#un-plugin-de-la-liste-a-disparu-du-disque)
  - [Comment ne pas rallumer un plugin suspect](#comment-ne-pas-rallumer-un-plugin-suspect)
  - [Puis-je désactiver flipflap lui-même](#puis-je-désactiver-flipflap-lui-même)
  - [Ma galerie est restée fermée au public](#ma-galerie-est-restée-fermée-au-public)
  - [Comment replier les sections de la page](#comment-replier-les-sections-de-la-page)
  - [Cette action est réservée au webmestre](#cette-action-est-réservée-au-webmestre)
  - [L'interrupteur du mode sans échec est grisé](#linterrupteur-du-mode-sans-échec-est-grisé)

---

## Un plugin a provoqué une erreur fatale

**Symptôme.** Le compte rendu contient *« X a provoqué une erreur fatale et a été ignoré. »*

**Ce que ça veut dire.** Le code que ce plugin exécute au moment d'être activé ou désactivé
(son `maintain.class.php`) a planté. L'erreur vient du plugin lui-même, pas de flipflap.

**Ce que flipflap a fait.** Il a noté l'échec et **a poursuivi avec les suivants**. C'est
précisément la raison pour laquelle chaque plugin est traité dans sa propre requête : une fatale
ne tue que la sienne. Le plugin en échec reste actif, mais son nom est déjà inscrit dans la liste
mémorisée (voir [Que deviennent les plugins en échec](#que-deviennent-les-plugins-en-échec)).

**Que faire.** Vous tenez probablement votre coupable. Regardez ce que fait ce plugin, mettez-le
à jour, ou supprimez son dossier de `plugins/` si vous n'en avez plus besoin. Relancez ensuite
l'opération : flipflap réessaiera ce qui reste inscrit.

## Un plugin n'a pas répondu correctement

**Symptôme.** Le compte rendu contient *« X n'a pas répondu correctement. La cause la plus
probable est une erreur de ce plugin lui-même ; un incident réseau reste possible. Impossible de
trancher : en production, PHP n'affiche pas ses erreurs fatales. »*

**Ce que ça veut dire.** flipflap ne sait pas trancher, et il vous le dit plutôt que d'inventer.
En production, PHP est configuré pour **ne pas afficher ses erreurs fatales** (`display_errors`
à `Off`) : quand un plugin plante, la réponse revient vide ou remplacée par une page d'erreur du
serveur. Rien ne distingue alors un plugin fautif d'une connexion coupée.

**Que faire.** Rechargez la page pour voir l'état réel, puis réessayez. Si le même plugin échoue
à nouveau au même endroit, c'est presque sûrement lui. Si les échecs sont aléatoires et changent
de plugin, regardez du côté du réseau ou des délais d'exécution de l'hébergeur.

## Que deviennent les plugins en échec

Tout dépend du geste qui a échoué.

**Échec au rallumage.** Le plugin **reste dans la liste mémorisée**. Le compte rendu le dit
explicitement : *« L'état est conservé pour les 2 plugins en échec. »* Relancez
**« Tout rallumer »** : seuls les plugins encore inscrits sont retentés.

**Échec à la coupure.** Le plugin **reste actif**, mais son nom est déjà inscrit — l'inscription
précède toujours la coupure. Relancer la coupure le retente. Si vous lancez plutôt
**« Tout rallumer »**, il n'y a rien à rallumer le concernant, puisqu'il tourne encore : il apparaît
dans la catégorie **Déjà rallumés à la main** de l'écran des écarts, et il est simplement retiré
de la liste.

C'est l'invariant du plugin : **tant qu'un plugin n'est pas revenu à son état attendu, son nom
reste inscrit**. Vous pouvez donc relancer l'opération autant de fois qu'il le faut, et ce qui a
déjà réussi n'est pas retraité.

## Je n'atteins plus du tout mon administration

C'est le scénario qui a fait naître flipflap — et le seul où il ne peut pas vous aider, s'il
n'était pas déjà installé.

**Si flipflap est installé et que l'accueil de l'administration répond encore**, utilisez la
**tuile d'arrêt d'urgence (ARU)** : c'est le chemin le plus court, et il ne demande pas de charger
la page d'un plugin. Voir [La tuile d'arrêt d'urgence](Arret-D-Urgence).

**Si plus rien ne répond**, il reste les moyens hors application, dans l'ordre du moins risqué
au plus radical :

1. **Renommer le dossier du plugin suspect** dans `plugins/` (par FTP ou par le gestionnaire de
   fichiers de votre hébergeur). Piwigo cesse de le charger.
2. **Renommer le dossier `plugins/` entier** en `plugins_off/` : plus aucun plugin ne se charge,
   flipflap compris. Vous récupérez une administration nue mais fonctionnelle.
3. **Passer par la base de données** (phpMyAdmin ou équivalent) et **désactiver** les plugins —
   surtout pas supprimer les lignes de la table, ce qui reviendrait à les désinstaller, flipflap
   compris. Notez d'abord la liste de ceux qui sont actifs :

   ```sql
   SELECT id FROM piwigo_plugins WHERE state = 'active';
   ```

   puis désactivez-les tous, sauf flipflap :

   ```sql
   UPDATE piwigo_plugins SET state = 'inactive' WHERE state = 'active' AND id <> 'flipflap';
   ```

   `piwigo_` est le préfixe par défaut ; le vôtre peut différer — c'est la valeur de
   `$prefixeTable` dans `local/config/database.inc.php`. flipflap reste actif pour que vous
   retrouviez sa page, mais **il ne saura pas rallumer ces plugins** : ils n'ont pas été
   mémorisés par lui. C'est la liste notée avant qui vous servira à les réactiver.

Si l'administration répond encore mais qu'un plugin la fait tomber par intermittence, le
[mode sans échec](Mode-Sans-Echec) rend tous les plugins sans effet sans rien modifier en base.

Une fois l'administration revenue, remettez les dossiers en place et laissez flipflap faire le
tri. Et retenez la leçon principale : **installez-le avant d'en avoir besoin**.

## Rallumer va-t-il désactiver ce que j'ai installé depuis

Non. **Jamais.**

flipflap ne désactive un plugin que lorsque vous le lui demandez explicitement. Un plugin activé
*après* la coupure, et qui n'était donc pas dans la liste mémorisée, n'est pas touché — il est
simplement mentionné dans le compte rendu (*« Activés depuis la coupure, non touchés : … »*)
pour que vous sachiez qu'il a été vu, pas ignoré.

Restaurer, dans flipflap, veut dire « rallumer ce que j'ai coupé », jamais « remettre la galerie
dans l'état exact d'hier ».

## Un plugin de la liste a disparu du disque

Il apparaît dans la catégorie **Introuvables — dossier supprimé, rien à rallumer** de l'écran
d'écarts, puis dans le compte rendu (*« Introuvables : … »*).

flipflap peut encore le **nommer** parce qu'il a enregistré son nom lisible au moment de la
coupure, pas seulement son identifiant de dossier. Une entrée introuvable est signalée, jamais
escamotée en silence, puis retirée de la liste : il n'y a plus rien à rallumer la concernant.

**Ce n'est pas une erreur.** Si vous avez supprimé un plugin pendant la coupure, le rallumage ne
produit aucun message d'échec : l'écran *« L'état a changé depuis la coupure »* vous demande
votre accord, les autres plugins sont rallumés, et le plugin supprimé est simplement retiré de la
liste. Il n'est pas compté parmi les échecs.

## Comment ne pas rallumer un plugin suspect

**Symptôme.** Vous avez coupé vos plugins, repéré celui qui pose problème, et vous craignez que
**« Tout rallumer »** le réveille avec les autres.

**Que faire.** Sur la carte de ce plugin, dans la section **Rallumer**, cliquez sur le bouton rouge
**« Ne pas réveiller »**. La carte passe en rouge et le bouton devient **« Annuler »**. Au prochain
**« Tout rallumer »**, ce plugin reste éteint et sort de la liste de flipflap : c'est ensuite un
plugin ordinaire, installé et inactif, dont le sort vous appartient. Voir
[Ne pas réveiller un plugin](Desactiver-Et-Restaurer#ne-pas-réveiller-un-plugin).

Si vous préférez supprimer son dossier avant de rallumer, c'est aussi très bien : il apparaîtra
comme *introuvable* (voir la question précédente), sans erreur.

## Puis-je désactiver flipflap lui-même

Pas depuis flipflap. Sa carte est affichée grisée, sans case à cocher, avec la raison écrite
dessous : *« flipflap ne peut pas se désactiver lui-même : il perdrait l'accès à cette page. »*

Si vous voulez réellement le désactiver, faites-le comme pour n'importe quel plugin, depuis
**Administration → Plugins**. Pensez seulement à rallumer ce qui est en
attente **avant** — un état mémorisé sans flipflap pour le lire ne sert à personne.

## Ma galerie est restée fermée au public

C'est le piège classique du verrou de maintenance, et flipflap est fait pour vous en sortir :
tant que la galerie est verrouillée, il affiche un avertissement sur **chaque page
d'administration**, avec un lien **La déverrouiller maintenant**.

Si vous ne voyez pas cet avertissement mais que vos visiteurs se plaignent, vérifiez d'abord
qu'il s'agit bien du verrou : la section **Maintenance & options avancées** de la page flipflap
dit toujours l'état réel, relu à chaque affichage. Voir [Verrouiller la
galerie](Verrouiller-La-Galerie).

Rappel utile : **rallumer les plugins ne rouvre jamais la galerie**. Les deux gestes sont
indépendants, volontairement.

## Comment replier les sections de la page

Les sections **Rallumer** et **Désactiver des plugins** sont toujours ouvertes : ce sont elles
qu'on vient lire. Les deux sections du bas — **Maintenance & options avancées** et **Aide &
support** — se replient d'un clic sur leur titre.

Leur comportement se règle dans **Maintenance & options avancées → Comportement des
accordéons**, en trois modes : **Accordéon unique** (ouvrir une section referme les autres),
**Conserver ouvert** (chaque section garde son état) ou **Tout ouvrir**. La préférence est
mémorisée dans votre navigateur, elle ne concerne que vous.

## Cette action est réservée au webmestre

**Symptôme.** Un clic sur la page de flipflap échoue : la requête est refusée avec une erreur
d'accès (code 403, `forbidden_access_level`). Le verrou de niveau d'accès de flipflap la refuse
avant même que l'action ne soit tentée ; le message *« Cette action est réservée au webmestre. »*
n'est plus présenté à un non-webmestre, il ne subsiste que comme garde de dernier recours.

**Ce que ça veut dire.** Votre compte est administrateur, mais pas webmestre — ou votre session a
changé de compte depuis l'ouverture de la page. Le cœur de Piwigo réserve l'activation et la
désactivation des plugins au webmestre, et flipflap tout entier suit la même règle (verrou, mode
sans échec) : un administrateur simple ne voit ni son
entrée dans le menu, ni la tuile ARU sur l'accueil, et sa page lui est refusée.

**Que faire.** Connectez-vous avec le compte webmestre de la galerie.

## L'interrupteur du mode sans échec est grisé

**Symptôme.** Dans **Maintenance & options avancées**, l'interrupteur **Mode sans échec des
plugins** est grisé, avec la note *« Nécessite un correctif du cœur de Piwigo, absent de cette
installation. »*

**Ce que ça veut dire.** Le mode sans échec repose sur un correctif du cœur de Piwigo, absent d'un
Piwigo standard. Sans lui, le fichier que poserait flipflap n'aurait aucun effet : plutôt que de
vous laisser croire vos plugins neutralisés, flipflap grise l'interrupteur, et refuse aussi
l'activation côté serveur.

**Exception.** Si le fichier est déjà posé alors que le correctif est absent, l'interrupteur reste
actif : il ne sert alors qu'à le **retirer**. Voir [Le mode sans
échec](Mode-Sans-Echec#un-correctif-du-cœur-est-nécessaire).
