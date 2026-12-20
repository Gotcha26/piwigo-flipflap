[Consulter la version EN 🇬🇧](README.md)
![bannière](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/flipflap-banner.fr.webp)

# flipflap

flipflap est un interrupteur de secours pour les plugins de votre galerie Piwigo : il mémorise
les plugins actifs, les désactive tous, et sait les rallumer.  
C'est l'outil qu'on ouvre quand la galerie part en vrille et qu'il faut isoler un coupable.

![flipflap en action : un clic sur la tuile de l'administration coupe tous les plugins, un second clic les rallume tous](https://cdn.jsdelivr.net/gh/Gotcha26/piwigo-flipflap@v1.0.0/flipflap/user-docs/images/flipflap-demo.gif)

---

## À quoi ça sert, et pourquoi

Une mise à jour de plugin tourne mal, un conflit de thème blanchit le panneau d'administration,
une galerie devient injoignable — et le réflexe habituel est de désactiver les plugins un par un
depuis une page qui peut elle-même être cassée. ***flipflap*** existe pour ce moment-là : une
page, un bouton, tous les autres plugins coupés.

N'importe quel administrateur sait tout couper depuis la page Plugins du cœur. Le plus dur, c'est
de tout rallumer *correctement* ensuite, sans avoir à se souvenir de ce qui tournait cinq minutes
plus tôt. flipflap tient cette liste à votre place.

```
 plugins actifs ──▶ [ Couper ] ──▶ liste mémorisée, plugins coupés
                                              │
                                              ▼
 plugins rallumés ◀── [ Tout rallumer ] ◀── vous isolez le coupable
```

## Ce que vous y trouvez

- **Couper / rallumer** en un clic, depuis la page flipflap — la liste est mémorisée *avant* la
  moindre désactivation, si bien qu'une coupure interrompue en route reste rattrapable.
- **Une tuile d'arrêt d'urgence (ARU)** sur l'accueil de l'administration, pour quand la page
  flipflap est difficile à atteindre.
- **Un verrou de la galerie** qui montre aux visiteurs la page d'indisponibilité de Piwigo, sans
  vous fermer l'administration.
- **Une restauration prudente** : les plugins rallumés à la main ou supprimés entre-temps sont
  signalés, et rallumer ne coupe jamais rien.
- **« Ne pas réveiller »** : un plugin jugé suspect peut être exclu du rallumage — il reste éteint
  et sort de la liste de flipflap.
- **Ne se désactive jamais lui-même** — la seule page capable d'annuler la coupure reste debout.

## Installation

1. Depuis **Administration → Plugins → Ajouter un plugin**, cherchez *flipflap* et installez-le.  
   **Ou**, à la main : copiez le dossier dans `plugins/` de votre installation Piwigo.
2. Activez-le depuis **Administration → Plugins → Liste → Désactivé**.
3. Ouvrez sa page une fois pour vérifier qu'elle s'affiche — puis oubliez-le jusqu'au jour où
   autre chose casse.

Rien à paramétrer avant une urgence : c'est voulu.

**Connexion sortante :** depuis sa page d'administration, le plugin vérifie ses mises à jour auprès de pro.julien-moreau.fr. À l'activation et à la mise à jour, il y télécharge aussi son lot de composants partagés (`/commons/`) ; si ce lot manque, le navigateur charge depuis jsDelivr les composants qui lui manquent. [Ce qui est transmis](https://pro.julien-moreau.fr/legal/confidentialite.php#extensions-gratuites)

## Pour aller plus loin

La documentation complète est **embarquée dans le plugin** : ouvrez sa page d'administration et
cliquez sur le bouton **?** du bandeau. Les mêmes pages sont lisibles en ligne sur le
[wiki du projet](https://github.com/Gotcha26/piwigo-flipflap/wiki/Premiers-Pas).

---

##### Liens rapides :
| Ressource | Lien |
|---|---|
| Page officielle | https://pro.julien-moreau.fr/products/flipflap/ |
| Projet | https://github.com/Gotcha26/piwigo-flipflap |
| Documentation | https://github.com/Gotcha26/piwigo-flipflap/wiki/Premiers-Pas |
| Fiche Piwigo | https://fr.piwigo.org/ext/index.php?eid=1108 |
| Auteur | Gotcha (Julien Moreau) — https://julien-moreau.fr |

<!-- jm-conformite-lot-commun -->

---

## Réseau et confidentialité

Cette extension utilise un **lot de composants communs** — bibliothèques d'affichage et polices, libres et open source — qui n'est pas embarqué dans cette archive.

- **À l'activation et à chaque mise à jour**, l'extension le télécharge depuis `https://pro.julien-moreau.fr/commons/`, vérifie sa signature cryptographique (Ed25519) et son empreinte SHA-256, puis l'installe dans `local/jm-commons/` de votre galerie — **hors du dossier de l'extension**, parce qu'il est partagé par toutes nos extensions et n'est ainsi téléchargé qu'une seule fois.
- **Aucune donnée n'est transmise** lors de ce téléchargement : la requête est anonyme, sans identifiant, sans nom de domaine ni paramètre. Comme pour tout téléchargement, notre serveur voit l'**adresse IP publique** de votre galerie et l'horodatage de la requête.
- **Ce lot n'est demandé qu'à ces deux moments** : aucune vérification périodique ne le concerne, et son téléchargement ne sert à aucune mesure d'audience.
- **Sans accès à Internet**, l'extension reste fonctionnelle : les composants absents se replient sur une version simplifiée. Le lot peut aussi s'installer à la main — voir la FAQ : <https://pro.julien-moreau.fr/legal/faq.php>
