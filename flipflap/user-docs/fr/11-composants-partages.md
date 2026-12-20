<!-- SOURCE CANONIQUE — ne jamais modifier une copie injectée.
     Ce fichier vit dans .local/help/fr/ et est distribué à chaque extension au
     build (INJECT_DOCS_COMMONS). Toute modification faite ailleurs sera écrasée
     sans conflit ni avertissement. -->

# 11. Composants partagés

Cette page est commune à toutes les extensions. Elle décrit un mécanisme discret mais utile à
connaître : le **lot de composants partagés** que l'extension installe dans votre galerie, d'où il
vient, ce qui se passe quand il manque, et ce que vous pouvez faire dans ce cas.

## Sommaire
- [11. Composants partagés](#11-composants-partagés)
  - [De quoi s'agit-il ?](#de-quoi-sagit-il-)
  - [Quand et comment le lot s'installe-t-il ?](#quand-et-comment-le-lot-sinstalle-t-il-)
  - [Que se passe-t-il si le lot manque ?](#que-se-passe-t-il-si-le-lot-manque-)
  - [Ma galerie n'a pas accès à Internet](#ma-galerie-na-pas-accès-à-internet)
  - [Les images de l'aide](#les-images-de-laide)
  - [Puis-je supprimer ce dossier ?](#puis-je-supprimer-ce-dossier-)
  - [Vérification des mises à jour](#vérification-des-mises-à-jour)

---

## De quoi s'agit-il ?

Plusieurs extensions du même auteur partagent les mêmes briques d'affichage : aide en ligne,
diagrammes, cartes, polices de caractères… Plutôt que d'embarquer une copie de ces briques dans
chaque ZIP, elles sont installées **une seule fois** dans votre galerie, dans le dossier
`local/jm-commons/`, et toutes les extensions y puisent.

Ce lot ne contient que des **bibliothèques libres** d'éditeurs tiers, accompagnées de leurs
licences. Il ne contient aucun code propre à une extension, aucune donnée de votre galerie, et il
n'est lié à aucune licence payante : les éditions gratuites l'utilisent exactement comme les
éditions Pro.

## Quand et comment le lot s'installe-t-il ?

Le lot s'installe **automatiquement**, sans rien à faire de votre part. Il est téléchargé depuis le
site de l'auteur [pro.julien-moreau.fr](https://pro.julien-moreau.fr) dans trois cas seulement :

- **à l'activation** de l'extension ;
- **à chacune de ses mises à jour** ;
- **à votre demande**, quand vous cliquez sur « Réessayer l'installation » dans l'alerte décrite
  plus bas.

L'extension ne contacte pas ce site pour le lot au fil des pages de votre galerie : une fois le lot
installé, elle lit simplement les fichiers déjà présents sur votre serveur.

Ce téléchargement est **vérifié** avant d'être écrit. Si cette vérification échoue, rien n'est
installé et l'extension continue de fonctionner (voir ci-dessous). Ce téléchargement ne transmet
ni clé, ni adresse de votre site, ni donnée de votre galerie : seulement la version de Piwigo, dans
l'en-tête technique de la requête. Comme pour toute connexion à un site Internet, l'adresse réseau
de votre serveur est simplement visible du site de l'auteur.

Si plusieurs extensions de l'auteur sont installées, la plus récente met le lot à niveau pour
toutes les autres. Un lot plus récent que celui attendu n'est jamais rétrogradé.

## Que se passe-t-il si le lot manque ?

Le lot peut manquer, par exemple si votre serveur n'a pas pu joindre le site de l'auteur au moment
de l'installation. L'extension reste utilisable, mais ces composants tiers sont **très importants**
pour la qualité de l'expérience : sans eux, elle fonctionne en mode dégradé.

**D'abord, un service de diffusion public prend le relais.** Tant que le lot manque, le navigateur
va chercher ces mêmes composants chez [jsDelivr](https://www.jsdelivr.com), un réseau public de
diffusion (CDN) qui héberge des bibliothèques libres. C'est le **seul service externe** auquel
l'extension recourt pour ces composants, et c'est aussi lui qui sert les images de l'aide (voir
plus bas). Les services de données propres à certaines extensions (fonds de carte, par exemple)
sont un autre sujet, traité dans leur propre aide.
Deux conséquences :

- le chargement se fait **directement depuis le navigateur** de l'administrateur ou du visiteur, et
  non depuis votre serveur : jsDelivr voit donc l'adresse réseau de ce navigateur, comme tout site
  Internet que l'on visite ;
- il est **automatique** et aucun réglage ne le désactive : la seule façon de l'éviter est que le
  lot soit installé.

**Si ce service est lui aussi inaccessible** (galerie sans accès Internet, par exemple), et tant
que le lot n'a pas été déposé à la main (voir plus bas), l'expérience se dégrade concrètement :

- l'**aide intégrée** ne s'ouvre pas, et ses captures d'écran comme ses schémas n'apparaissent pas ;
- tout ce qui se dessine à l'écran, comme les **cartes**, les **graphiques**, la **visionneuse de
  panoramas** ou le **QR code**, est absent ;
- les textes mis en forme s'affichent **en texte brut**, et les zones de saisie de code perdent
  leurs couleurs ;
- les **polices d'origine** ne sont pas disponibles : une police de votre système les remplace.

Quand le lot manque, l'**administration le signale** par une alerte, visible uniquement par le
webmestre, sur les pages d'administration. Elle indique la cause probable en langage clair et
propose :

- un bouton **« Réessayer l'installation »**, qui relance le téléchargement immédiatement (c'est
  l'un des trois cas où l'extension contacte le site de l'auteur) ;
- un lien vers la **procédure manuelle** de la FAQ (« Installer le lot manuellement (procédure de
  la FAQ) ») ;
- un bouton **« Masquer pour cette session »**, qui cache l'alerte jusqu'à la fin de votre session.
  Si la cause change, l'alerte réapparaît.

Les causes les plus fréquentes : une galerie sans accès Internet sortant, un hébergement sans
une fonction PHP nécessaire (`zip`, `curl`, ou `sodium` pour la vérification d'authenticité), ou
un dossier `local/` dans lequel le serveur n'a pas le droit d'écrire. Dans ces deux derniers cas,
il faut s'adresser à votre hébergeur.

## Ma galerie n'a pas accès à Internet

Sans accès Internet, le lot ne peut pas s'installer seul, et jsDelivr reste lui aussi hors de
portée : tant que le lot n'est pas en place, l'expérience est celle décrite plus haut pour ce
cas. L'**aide intégrée ne s'ouvre pas**, les **cartes** et les **graphiques** sont absents, et
les textes mis en forme s'affichent en brut.

Le lot se dépose alors **à la main**, depuis un poste connecté : téléchargez-le, puis décompressez
son contenu dans `local/jm-commons/` de votre galerie. La procédure complète vit dans la **FAQ du
site**, qui en est la source unique :
[pro.julien-moreau.fr/legal/faq.php](https://pro.julien-moreau.fr/legal/faq.php) — rubrique
*Licences logicielles*, question *« Ma galerie n'a pas accès à Internet »*.

## Les images de l'aide

Les **images** (captures d'écran, illustrations) de l'aide intégrée ne font **pas** partie du lot :
elles seraient trop lourdes pour le fichier de l'extension. Elles sont toujours chargées depuis
jsDelivr par le navigateur, **même quand le lot est installé**.

Sans accès Internet, l'aide reste donc lisible une fois le lot en place, mais **sans ses images** :
seule leur légende s'affiche. Il n'existe pas de moyen de les rendre disponibles hors ligne.

## Puis-je supprimer ce dossier ?

Oui, sans risque : il ne contient rien de vous. À la prochaine activation ou mise à jour d'une
extension de l'auteur, il sera réinstallé si la galerie a accès à Internet. Mais attention :

- **sur une galerie sans accès Internet**, le supprimer **désactive les fonctions qui en
  dépendent** (aide intégrée, cartes, graphiques…) tant que vous ne l'avez pas redéposé à la
  main ;
- **sur une galerie connectée**, tant qu'il est absent, les composants sont chargés depuis
  jsDelivr (voir plus haut), et l'alerte décrite plus haut peut s'afficher dans l'administration.

Désinstaller toutes les extensions de l'auteur ne le supprime pas automatiquement : c'est à vous de
retirer `local/jm-commons/` si vous souhaitez un nettoyage complet.

## Vérification des mises à jour

Les éditions gratuites qui affichent le bouton « Re-vérifier les mises à jour » demandent au site de
l'auteur si une nouvelle version existe. Cela se produit à l'ouverture de leur panneau
d'administration, au plus une fois par 24 h (par heure si le site n'a pas répondu), ou quand vous
cliquez sur ce bouton. Jamais au fil des pages de la galerie. Aucun réglage ne désactive cette
vérification.

La demande transmet le nom de l'extension et la version de Piwigo. Elle ne transmet ni clé, ni
adresse de votre site, ni donnée de votre galerie ou de vos visiteurs. Comme pour toute connexion,
l'adresse réseau de votre serveur est visible du site de l'auteur. Si le site ne répond pas ou ne
propose rien, une extension référencée sur piwigo.org y vérifie aussi ses mises à jour. Rien ne
s'installe sans votre confirmation.

[Détails et durée de conservation](https://pro.julien-moreau.fr/legal/confidentialite.php#extensions-gratuites)
