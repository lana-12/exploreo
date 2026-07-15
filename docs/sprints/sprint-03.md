# Sprint 3 — Informations météo d'une destination

## 🌤️ Première donnée enrichie Exploreo

---

# 🎯 Objectif

Après avoir permis à l'utilisateur de rechercher une destination et de récupérer ses coordonnées géographiques, Exploreo va enrichir cette information avec les premières données utiles au voyageur.

L'objectif de ce sprint est d'afficher les conditions météorologiques d'une destination.

---

# 📌 Sprint 3 — Objectifs attendus

À la fin du sprint :

- [ ] Intégration d'une API météo gratuite
- [ ] Création d'un service météo dédié
- [ ] Création d'un DTO météo
- [ ] Récupération des données météorologiques
- [ ] Affichage de la température actuelle
- [ ] Affichage des conditions météo
- [ ] Liaison entre les données géographiques et météorologiques
- [ ] Affichage dans une interface cohérente avec Exploreo

---

# 🧑‍💻 User Story

## En tant que voyageur,

Je veux connaître la météo d'une destination,

Afin de savoir si les conditions sont adaptées à mon séjour.

---

# ✅ Critères d'acceptation

L'utilisateur doit pouvoir :

✔ Rechercher une destination.

✔ Obtenir ses coordonnées géographiques.

✔ Consulter la température actuelle.

✔ Voir une indication des conditions météo.

✔ Comprendre rapidement les informations affichées.

---

# 🧭 Parcours utilisateur

Après le Sprint 2 :

```text
Utilisateur

↓

Recherche une ville

↓

Informations géographiques

↓

Affichage :
Ville
Pays
Latitude
Longitude
```

---

Après le Sprint 3 :

```text
Utilisateur

↓

Recherche une ville

↓

SearchController

↓

GeoLocationService

↓

CityDTO

↓

WeatherService

↓

Weather API

↓

WeatherDTO

↓

Twig

↓

Affichage destination enrichie
```

---

# 🔌 API utilisée

## API météo

Une API météo gratuite sera intégrée.

Objectif :

Récupérer les informations nécessaires grâce aux coordonnées GPS obtenues lors du Sprint 2.

Données recherchées :

- température actuelle ;
- conditions météo ;
- humidité ;
- vitesse du vent ;
- prévisions futures (évolution possible).

---

# 🏗️ Architecture technique

Le sprint reprend l'architecture mise en place précédemment.

---

## Service

### WeatherService

Responsabilités :

- communiquer avec l'API météo ;
- envoyer latitude et longitude ;
- récupérer les données météo ;
- transformer la réponse.

Le service reste indépendant du contrôleur.

---

## DTO

### WeatherDTO

Objectif :

Normaliser les données provenant de l'API.

Exemple :

Avant :

```json
{
 "temperature": 24.5,
 "weathercode": 1,
 "windspeed": 12
}
```

Après :

```text
WeatherDTO

temperature
condition
windSpeed
```

---

# 📁 Nouvelle structure

```text
src/

├── Controller/
│
├── Service/
│   ├── GeoLocationService.php
│   └── WeatherService.php
│
├── DTO/
│   ├── CityDTO.php
│   └── WeatherDTO.php
│
└── Exception/
```

---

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

WeatherService

↓

API météo

↓

WeatherDTO

↓

Twig

↓

Carte information météo
```

---

# 🎨 Interface utilisateur

La fiche destination sera enrichie.

Avant :

```text
-----------------------

📍 Montpellier

🇫🇷 France

Latitude :
43.6108

Longitude :
3.8767

-----------------------
```

---

Après Sprint 3 :

```text
----------------------------

📍 Montpellier

🇫🇷 France


🌤️ Météo actuelle

Température :
24°C

Conditions :
Ensoleillé

Vent :
12 km/h


----------------------------
```

---

# 📱 Responsive Design

L'approche reste Mobile First.

## Mobile

- carte météo sous les informations destination ;
- affichage vertical ;
- lecture rapide.

## Desktop

- informations destination et météo côte à côte ;
- préparation pour les futures cartes et widgets.

---

# 🧠 Compétences développées

Ce sprint permettra de travailler :

✔ Consommation d'une nouvelle API REST  
✔ Réutilisation d'un service existant  
✔ Passage de données entre services  
✔ Création de DTO supplémentaires  
✔ Enrichissement d'un modèle de données  
✔ Affichage dynamique Twig  
✔ Gestion de plusieurs sources de données

---

# 🚀 Évolutions futures

Les données météo serviront aux prochaines fonctionnalités :

## Sprint 4

- carte interactive ;
- positionnement géographique ;
- visualisation de la destination.

## Sprint 5

- activités ;
- points d'intérêt ;
- tourisme.

## Versions futures

- score de destination ;
- recommandations personnalisées ;
- intelligence artificielle.

---

# 📌 Commit prévu

```bash
git add .

git commit -m "feat: add destination weather information"
```

---

# ✅ Statut

Sprint 3 : En préparation