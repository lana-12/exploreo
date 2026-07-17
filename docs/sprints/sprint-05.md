# Sprint 5 — Découverte touristique et points d'intérêt

## 📍 Enrichissement touristique de la destination Exploreo

---

# 🎯 Objectif

Après avoir permis à l'utilisateur de visualiser une destination sur une carte interactive, Exploreo va maintenant enrichir cette expérience avec des informations touristiques.

L'objectif de ce sprint est de permettre à l'utilisateur de découvrir les lieux importants autour de sa destination :

- monuments ;
- restaurants ;
- parcs ;
- commerces ;
- hébergements ;
- activités touristiques.

La carte devient un véritable outil de découverte.

---

# 📌 Sprint 5 — Objectifs attendus

À la fin du sprint :

- [ ] Intégration d'une API de points d'intérêt gratuite
- [ ] Création d'un service dédié aux données touristiques
- [ ] Création d'un DTO PointOfInterest
- [ ] Normalisation des données externes
- [ ] Recherche de lieux autour d'une destination
- [ ] Affichage de plusieurs marqueurs sur Leaflet
- [ ] Création d'icônes différentes selon les catégories
- [ ] Ajout des catégories touristiques
- [ ] Affichage d'informations détaillées dans les popups
- [ ] Gestion du nombre de résultats affichés
- [ ] Ajout d'un regroupement des marqueurs (clustering)
- [ ] Interaction entre carte et informations touristiques

---

# 🧑‍💻 User Story

## En tant que voyageur,

Je veux découvrir les lieux intéressants autour d'une destination,
Afin de préparer mes activités et organiser mon séjour.

---

# ✅ Critères d'acceptation

L'utilisateur doit pouvoir :

✔ Rechercher une destination.
✔ Visualiser la carte.
✔ Voir les points d'intérêt autour de cette destination.
✔ Identifier les lieux grâce à des marqueurs différents.
✔ Cliquer sur un marqueur pour obtenir des informations.
✔ Filtrer ou reconnaître les catégories de lieux.
✔ Utiliser la fonctionnalité sur mobile et desktop.

---

# 🧭 Parcours utilisateur

Après le Sprint 4 :

```text
Utilisateur
↓
Recherche une ville
↓
CityDTO
↓
WeatherDTO
↓
Carte Leaflet
↓
Marqueur destination
↓
Affichage localisation

```

Après le Sprint 5
```text
Utilisateur
↓
Recherche une ville
↓
Coordonnées GPS
↓
Recherche points d'intérêt
↓
API touristique
↓
PointOfInterestDTO
↓
Leaflet
↓
Marqueurs multiples
↓
Popups informations
↓
Découverte touristique
```

# 🔌 Technologies utilisées

## API Points d'intérêt

Une API gratuite sera intégrée afin de récupérer les lieux autour d'une destination.
Données recherchées :
- nom du lieu ;
- catégorie ;
- coordonnées GPS ;
- description ;
- adresse ;
- informations complémentaires.

## 🗺️ Leaflet

Leaflet sera enrichi avec :
- plusieurs marqueurs ;
- icônes personnalisées ;
- groupes de marqueurs ;
- popups détaillées ;
- clustering.


# 🏗️ Architecture technique

Ce sprint enrichit l'architecture existante avec une nouvelle source de données.

## Backend Symfony

Le backend sera responsable de :
- récupérer les points d'intérêt ;
- communiquer avec l'API externe ;
- transformer les données reçues ;
- transmettre des données propres au frontend.

## Service
### PointOfInterestService

Responsabilités :
- appeler l'API touristique ;
- gérer les paramètres de recherche ;
- récupérer les résultats ;
- transmettre les données au mapper.

## DTO
### PointOfInterestDTO

Objectif :
Ne pas exposer directement la réponse API.

Données API :
```json
{
"name":"Tour Eiffel",
"type":"attraction",
"lat":48.8584,
"lon":2.2945
}
```

Transformation :

```text
PointOfInterestDTO
name
category
latitude
longitude
address
```

# Mapper
## PointOfInterestMapper

Responsabilités :

- transformer les données API ;
- convertir les catégories ;
- préparer les données pour l'application.


# 📁 Nouvelle structure prévue
```text
src/

├── Controller/
│
├── Service/
│   ├── GeoLocationService.php
│   ├── WeatherService.php
│   └── PointOfInterestService.php
│
├── DTO/
│   ├── CityDTO.php
│   ├── WeatherDTO.php
│   └── PointOfInterestDTO.php
│
├── Mapper/
│   ├── WeatherMapper.php
│   └── PointOfInterestMapper.php
│
└── Exception/

```

# 🔄 Flux des données
```text
Utilisateur
↓
Recherche destination
↓
CityDTO
↓
Latitude / Longitude
↓
PointOfInterestService
↓
API touristique
↓
JSON
↓
PointOfInterestMapper
↓
PointOfInterestDTO
↓
Twig
↓
JavaScript
↓
Leaflet
↓
Marqueurs touristiques
```



# 🎨 Interface utilisateur

La carte devient une carte de découverte.
```text

Avant :

----------------------------

📍 Montpellier
🌤️ Météo
24°C
🗺️ Carte
📌 Position destination
----------------------------

Après Sprint 5 :
--------------------------------

📍 Montpellier
🌤️ Météo
24°C
🗺️ Carte interactive
📌 Destination
🍴 Restaurants
🏛️ Monuments
🌳 Parcs
🏨 Hébergements
--------------------------------
```

# 📱 Responsive Design

L'approche reste Mobile First.

## Mobile
- carte en pleine largeur ;
- marqueurs adaptés au tactile ;
- informations dans des cartes verticales ;
- popups simplifiées.

## Desktop
- carte plus grande ;
- affichage des catégories ;
- interaction carte / liste des lieux.

# 🧪 Tests

Les tests seront enrichis afin de sécuriser cette nouvelle fonctionnalité.

Tests prévus :
- Vérification de la récupération des points d'intérêt.
- Vérification de la transformation API → DTO.
- Vérification des catégories.
- Vérification du comportement sans résultat.
- Vérification d'une erreur API.


# 🚀 Évolutions futures

Les données touristiques serviront pour :

## Sprint 6
- amélioration UX ;
- fiche destination complète ;
- meilleure présentation des informations.
## Versions futures
- itinéraires personnalisés ;
- recommandations selon les préférences ;
- score touristique ;
- intelligence artificielle.


# Statut

Sprint 5 : En cours