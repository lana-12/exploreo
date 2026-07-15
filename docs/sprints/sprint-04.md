# Sprint 4 — Cartographie interactive d'une destination

## 🗺️ Visualisation géographique Exploreo

---

# 🎯 Objectif

Après avoir enrichi une destination avec ses informations météorologiques, Exploreo va permettre à l'utilisateur de visualiser cette destination sur une carte interactive.

L'objectif de ce sprint est de transformer les coordonnées géographiques récupérées précédemment en une expérience visuelle.

---

# 📌 Sprint 4 — Objectifs attendus

À la fin du sprint :

- [ ] Intégration d'une librairie cartographique JavaScript
- [ ] Mise en place d'une carte interactive
- [ ] Affichage automatique de la destination recherchée
- [ ] Positionnement grâce aux coordonnées GPS
- [ ] Création d'un marqueur personnalisé
- [ ] Gestion du responsive de la carte
- [ ] Intégration cohérente avec le design Exploreo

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
✔ Voir la destination affichée sur une carte.
✔ Identifier précisément l'emplacement grâce à un marqueur.
✔ Utiliser la carte sur mobile et desktop.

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

# 📁 Nouvelle structure prévue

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

## Desktop

- carte intégrée dans la fiche destination ;
- affichage possible en colonne avec météo et informations.

---

# 🧠 Compétences développées

Ce sprint permettra de travailler :

✔ Intégration d'une librairie JavaScript externe  
✔ Communication Symfony / JavaScript  
✔ Manipulation du DOM  
✔ Gestion de données géographiques  
✔ Affichage dynamique côté frontend  
✔ Responsive design avancé  

---
# 🧪 Tests

Mise en place des premiers tests automatisés afin de sécuriser les fonctionnalités principales.

Objectifs :

- vérifier que la recherche d'une destination fonctionne ;
- vérifier la transformation des données API ;
- vérifier le comportement en cas d'erreur ;
- sécuriser les futurs développements.


---

# 🚀 Évolutions futures

La carte servira de base aux prochaines fonctionnalités :

## Sprint 5

- points d'intérêt ;
- activités touristiques ;
- lieux à visiter.

## Versions futures

- itinéraires ;
- calcul de distances ;
- recommandations selon la position ;
- suggestions personnalisées.

---

# ✅ Statut

Sprint 4 : En préparation