# Roadmap Exploreo

## Sprint 0 — Initialisation du projet 

Objectif : mettre en place une base technique solide.

- [x] Initialisation Symfony
- [x] Configuration de la base de données
- [x] Configuration Git
- [x] Architecture du projet
---

## Sprint 1 — Structure UX 

Objectif : permettre à l'utilisateur de comprendre Exploreo et tester l'expérience.

- [x] Configuration Webpack Encore
- [x] Intégration SCSS
- [x] Intégration Bootstrap 5
- [X] Création de la page d'accueil
- [X] Création de la navbar
- [X] Création du hero principal
- [X] Ajout du formulaire de recherche destination UI
- [X] Création des premières sections UI
- [X] Mise en place du design responsive mobile-first
- [X] Création des composants SCSS


---

# Sprint 2 — Recherche et géolocalisation

Objectif : permettre à l'utilisateur de rechercher une destination réelle grâce à une API externe.
- [x] Intégration API Nominatim
- [x] Recherche d'une ville
- [x] Récupération des coordonnées GPS
- [x] Création du CityDTO
- [x] Création du GeoLocationService
- [x] Gestion des erreurs utilisateur
- [x] Affichage dynamique des résultats dans Twig
- [x] Mise en place du pattern PRG

---

# Sprint 3 — Informations destination

Objectif : afficher les premières informations utiles.

- [ ] Intégration API météo
- [ ] Affichage température
- [ ] Conditions météo
- [ ] Carte interactive


---

# Sprint X — Déploiement - A prevoir ici

## Objectif

Mettre Exploreo en production avec une procédure de déploiement propre.

### Déploiement

- [ ] Préparer l'environnement de production
- [ ] Configurer les variables d'environnement
- [ ] Compiler les assets (`npm run build`)
- [ ] Vérifier les chemins des images
- [ ] Déployer via FTP (Servange)
- [ ] Exécuter `composer install --no-dev`
- [ ] Vider le cache Symfony
- [ ] Vérifier le fonctionnement complet
- [ ] Documenter la procédure de déploiement

### Bonus

- [ ] Préparer un script de déploiement
- [ ] Étudier un déploiement automatique (GitHub Actions)
---

# Sprint 4 — Découverte touristique

Objectif : enrichir la destination.

- [ ] Points d'intérêt
- [ ] Activités
- [ ] Restaurants
- [ ] Hébergements


---

# Sprint 5 — Compte utilisateur

- [ ] Authentification
- [ ] Favoris
- [ ] Historique


---

# Sprint 6 — Comparaison

- [ ] Comparaison de destinations
- [ ] Graphiques
- [ ] Statistiques


---

# Sprint 7 — Score personnalisé

- [ ] Création d'un score destination
- [ ] Critères personnalisés


---

# Sprint 8 — Python & IA

- [ ] Intégration Python
- [ ] Analyse avancée
- [ ] Recommandations IA