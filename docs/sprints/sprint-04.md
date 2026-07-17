# Sprint 4 — Cartographie interactive d'une destination

## 🗺️ Visualisation géographique Exploreo

---

# 🎯 Objectif

Après avoir enrichi une destination avec ses informations météorologiques, Exploreo va permettre à l'utilisateur de visualiser cette destination sur une carte interactive.

L'objectif de ce sprint est de transformer les coordonnées géographiques récupérées précédemment en une expérience visuelle.

---

# 📌 Sprint 4 — Objectifs attendus

À la fin du sprint :

- [x] Intégration d'une librairie cartographique JavaScript
- [x] Mise en place d'une carte interactive
- [x] Transmission des coordonnées GPS de Symfony vers JavaScript
- [x] Affichage automatique de la destination recherchée
- [x] Positionnement grâce aux coordonnées latitude / longitude
- [x] Création d'un marqueur personnalisé Exploreo
- [x] Ajout d'une popup destination
- [x] Gestion du responsive de la carte
- [x] Intégration cohérente avec le design Exploreo
- [x] Ajout de plusieurs fonds de carte
- [x] Gestion du zoom et des déplacements
- [x] Ajout d'une animation de déplacement avec flyTo()
- [x] Mise en place des premiers tests fonctionnels Symfony
---

# 🧑‍💻 User Story

## En tant que voyageur,

Je veux visualiser une destination sur une carte,
Afin de mieux comprendre sa localisation géographique.

---

# ✅ Critères d'acceptation

L'utilisateur doit pouvoir :

✔ Rechercher une destination.
✔ Obtenir les informations de localisation.
✔ Voir la destination affichée sur une carte interactive.
✔ Identifier précisément l'emplacement grâce à un marqueur.
✔ Consulter la carte sur mobile et desktop.
✔ Interagir avec la carte grâce aux contrôles Leaflet.
---

# 🧭 Parcours utilisateur

Après le Sprint 3 :

```text
Utilisateur
↓
Recherche une ville
↓
CityDTO
↓
WeatherDTO
↓
Affichage :
- Ville
- Pays
- Coordonnées
- Météo
```

---

Après le Sprint 4 :

```text
Utilisateur
↓
Recherche une ville
↓
CityDTO
↓
Latitude / Longitude
↓
Carte interactive
↓
Position GPS
↓
Marqueur destination
↓
Affichage dans Exploreo
```

---

# 🔌 Technologie utilisée

## Leaflet

Librairie JavaScript open source permettant d'intégrer des cartes interactives.

## Rôle

Leaflet permettra :

- l'affichage d'une carte ;
- le centrage automatique sur une destination ;
- l'ajout de marqueurs ;
- les interactions utilisateur.

---

# 🏗️ Architecture technique

Ce sprint introduit davantage de logique frontend JavaScript.

---

## Backend Symfony

Le backend reste responsable de :
- récupérer les coordonnées géographiques ;
- transmettre les données nécessaires au frontend.

Données utilisées :

```text
Latitude
Longitude
Nom de la ville
Pays
```

---

## Frontend JavaScript


Responsabilités :

- initialiser la carte ;
- utiliser les coordonnées reçues ;
- positionner le marqueur ;
- gérer l'affichage dynamique.

---

# 📁 Nouvelle structure 

```text
assets/
├── app.js
├── js/
│   ├── map/
│   │   └── map.js
│
└── styles/
    └── components/
        └── _map.scss
```

---

# 🔄 Flux des données

```text
Utilisateur
↓
Recherche destination
↓
SearchController
↓
GeoLocationService
↓
CityDTO
↓
Twig
↓
JavaScript
↓
Leaflet
↓
Carte interactive
```

---

# 🎨 Interface utilisateur

La fiche destination sera enrichie.

Avant :
```text
----------------------------
📍 Montpellier
🇫🇷 France
🌤️ Météo actuelle
Température :
24°C
Conditions :
Ensoleillé

----------------------------
```

---

Après Sprint 4 :

```text
--------------------------------

📍 Montpellier
🇫🇷 France
🌤️ Météo actuelle
24°C
Ensoleillé

🗺️ Carte

[       CARTE INTERACTIVE       ]

📌 Position destination


--------------------------------
```

---

# 📱 Responsive Design

L'approche reste Mobile First.

## Mobile

- carte pleine largeur ;
- hauteur adaptée à l'écran ;
- affichage sous les informations principales.
- interaction tactile.

## Desktop

- informations destination à gauche ;
- météo et carte dans une colonne secondaire ;
- espace réservé aux futures fonctionnalités touristiques.
---

# 🧪 Tests

Des premiers tests fonctionnels Symfony ont été ajoutés afin de sécuriser les fonctionnalités principales.

Tests réalisés :
- Vérification de l'accès à une destination.
- Vérification de la transmission des coordonnées GPS.
- Vérification de l'affichage des données météo.
- Gestion d'une destination inconnue.

```text
4 tests
10 assertions
OK
```

---

# 🚀 Évolutions futures

La carte servira de base aux prochaines fonctionnalités :

## Sprint 5
- points d'intérêt ;
- restaurants ;
- monuments ;
- activités touristiques ;
- hôtels.

## Versions futures
- géolocalisation utilisateur ;
- calcul de distances ;
- itinéraires ;
- recommandations personnalisées ;
- intelligence artificielle.

---

# ✅ Statut

Sprint 4 : Terminé