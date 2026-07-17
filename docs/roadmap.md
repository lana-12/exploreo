# Roadmap Exploreo

---

# Sprint 0 — Initialisation du projet

**Objectif :** mettre en place une base technique solide.

- [x] Initialisation Symfony
- [x] Configuration de la base de données
- [x] Configuration Git
- [x] Définition de l'architecture du projet

---

# Sprint 1 — Interface utilisateur

**Objectif :** créer la première expérience utilisateur et poser les bases du design d'Exploreo.

- [x] Configuration Webpack Encore
- [x] Intégration SCSS
- [x] Intégration Bootstrap 5
- [x] Création de la page d'accueil
- [x] Création de la navigation
- [x] Création du Hero principal
- [x] Intégration du formulaire de recherche
- [x] Création des premières sections
- [x] Mise en place du Responsive Design (Mobile First)
- [x] Organisation des composants SCSS

---

# Sprint 2 — Recherche et géolocalisation

**Objectif :** permettre la recherche d'une destination réelle grâce à une API externe.

- [x] Intégration de l'API Nominatim
- [x] Recherche d'une destination
- [x] Récupération des coordonnées GPS
- [x] Création du `CityDTO`
- [x] Création du `GeoLocationService`
- [x] Gestion des erreurs API
- [x] Mise en place du pattern PRG
- [x] Affichage dynamique des résultats

---

# Sprint 3 — Informations météorologiques

**Objectif :** enrichir la destination avec les premières données utiles au voyageur.

- [x] Intégration de l'API Open-Meteo
- [x] Création du `WeatherService`
- [x] Création du `WeatherDTO`
- [x] Création du `WeatherMapper`
- [x] Affichage de la température actuelle
- [x] Affichage des conditions météo
- [x] Affichage de la vitesse du vent
- [x] Gestion des erreurs API météo
- [x] Responsive de la fiche météo

---

# Sprint 4 — Cartographie interactive

**Objectif :** visualiser la destination sur une carte interactive et enrichir l'expérience utilisateur grâce aux données géographiques.

- [x] Intégration de Leaflet
- [x] Configuration Leaflet avec Webpack Encore
- [x] Chargement du CSS Leaflet
- [x] Création du module JavaScript dédié (`map.js`)
- [x] Transmission des coordonnées Symfony → JavaScript
- [x] Affichage dynamique de la carte
- [x] Positionnement automatique de la destination
- [x] Création d'un marqueur personnalisé Exploreo
- [x] Ajout d'une popup destination
- [x] Gestion des contrôles de zoom
- [x] Animation de déplacement avec `flyTo()`
- [x] Gestion du responsive de la carte
- [x] Intégration cohérente avec le design Exploreo
- [x] Ajout des premiers tests fonctionnels Symfony

---

# Sprint 5 — Découverte touristique et points d'intérêt

**Objectif :** enrichir la carte Exploreo avec des informations utiles au voyageur.

- [ ] Recherche de points d'intérêt
- [ ] Affichage des activités touristiques
- [ ] Ajout de marqueurs multiples
- [ ] Catégorisation des lieux :
    - restaurants
    - monuments
    - parcs
    - commerces
    - hébergements
- [ ] Regroupement des marqueurs (clustering)
- [ ] Interaction entre carte et informations touristiques

---

# Sprint 6 — Déploiement (Version 0.1)

**Objectif :** mettre Exploreo en ligne avec ses premières fonctionnalités.

### Déploiement

- [ ] Préparer l'environnement de production
- [ ] Configurer les variables d'environnement
- [ ] Compiler les assets (`npm run build`)
- [ ] Vérifier les chemins des images
- [ ] Déployer sur l'hébergement
- [ ] Exécuter `composer install --no-dev`
- [ ] Vider le cache Symfony
- [ ] Vérifier le fonctionnement complet
- [ ] Documenter la procédure de déploiement

### Bonus

- [ ] Préparer un script de déploiement
- [ ] Étudier un déploiement automatique (GitHub Actions)

---

# Sprint UX — Amélioration de l'expérience utilisateur

**Objectif :** améliorer l'ergonomie et le design après la première mise en production.

- [ ] Refonte du header destination
- [ ] Amélioration des cartes d'informations
- [ ] Refonte de la fiche destination
- [ ] États de chargement (Skeleton Loader)
- [ ] Amélioration des messages utilisateur
- [ ] Animations et micro-interactions
- [ ] Optimisation Responsive
- [ ] Tests ergonomiques

---

# Sprint 7 — Espace utilisateur

**Objectif :** permettre aux utilisateurs de personnaliser leur expérience.

- [ ] Authentification
- [ ] Favoris
- [ ] Historique des recherches
- [ ] Préférences utilisateur

---

# Sprint 8 — Comparaison de destinations

**Objectif :** comparer plusieurs destinations.

- [ ] Comparaison de destinations
- [ ] Tableau comparatif
- [ ] Graphiques
- [ ] Statistiques

---

# Sprint 9 — Recommandations intelligentes

**Objectif :** proposer des recommandations personnalisées.

- [ ] Création d'un score de destination
- [ ] Critères personnalisés
- [ ] Intégration Python
- [ ] Analyse avancée
- [ ] Recommandations basées sur l'IA

---

# Vision à long terme

À terme, Exploreo permettra de :

- 🌍 Rechercher une destination partout dans le monde
- 🌤 Consulter la météo actuelle et les prévisions
- 🗺 Visualiser la destination sur une carte interactive
- 📍 Explorer les points d'intérêt directement depuis la carte
- 🎯 Découvrir les activités et points d'intérêt
- ❤️ Enregistrer ses destinations favorites
- 📊 Comparer plusieurs destinations
- 🤖 Recevoir des recommandations personnalisées grâce à l'intelligence artificielle