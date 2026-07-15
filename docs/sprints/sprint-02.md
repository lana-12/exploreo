# Sprint 2 — Recherche de destination & première API

## 🌍 Première fonctionnalité métier Exploreo

---

# 🎯 Objectif

Rendre la recherche de destination fonctionnelle.

Lorsqu'un utilisateur saisit une ville, Exploreo doit :

- récupérer la destination recherchée ;
- interroger une API externe ;
- transformer les données reçues ;
- afficher un résultat propre à l'utilisateur.

Ce sprint marque le passage d'une interface statique à une première fonctionnalité dynamique.

---

# 📌 Sprint 2 — Objectifs atteints

À la fin du sprint :

✔ Formulaire de recherche fonctionnel  
✔ Appel à une API externe  
✔ Création d'un service Symfony dédié  
✔ Création d'un DTO de normalisation  
✔ Séparation Controller / Service / DTO  
✔ Gestion des erreurs utilisateur  
✔ Affichage dynamique des résultats dans Twig  

---
# 🧠 Décisions techniques

Les choix d'architecture appliqués durant ce sprint sont détaillés dans :

`docs/decisions.md`

Décisions concernées :

- utilisation des DTO pour normaliser les données API ;
- utilisation du pattern PRG pour la gestion du formulaire.

# User Story

En tant que voyageur,

Je veux rechercher une destination,

Afin d'obtenir ses premières informations géographiques et commencer la préparation de mon séjour.

## Critères d'acceptation

✔ Je peux saisir une destination dans le formulaire.

✔ Je peux lancer une recherche.

✔ Les informations principales de la destination sont affichées.

✔ Les coordonnées géographiques sont récupérées pour alimenter les futures fonctionnalités.

✔ Un message clair apparaît si la recherche échoue.

---

# 🧭 Parcours utilisateur

## Avant Sprint 2

La recherche était uniquement visuelle.

```text
Utilisateur

    ↓

Champ recherche

    ↓

Bouton Explorer

    ↓

Aucune action
```

---

## Après Sprint 2

La recherche devient fonctionnelle.

```text
Utilisateur

    ↓

Recherche d'une ville

    ↓

SearchController

    ↓

GeoLocationService

    ↓

API Nominatim

    ↓

CityDTO

    ↓

Twig

    ↓

Affichage résultat
```

---

# 🔌 API utilisée

## Nominatim

Service de géocodage basé sur les données OpenStreetMap.

## Rôle

Transformer un nom de ville en informations géographiques.

Exemple :

Entrée :

```text
Montpellier
```

Résultat :

```text
Nom :
Montpellier

Pays :
France

Latitude :
43.6108

Longitude :
3.8767
```

---

# 🏗️ Architecture technique

Le développement respecte une séparation claire des responsabilités.

---

## Controller

### SearchController

Responsabilités :

- récupérer la recherche utilisateur ;
- appeler le service métier ;
- transmettre les données à Twig.

Le contrôleur ne contient aucune logique métier.

---

## Service

### GeoLocationService

Responsabilités :

- communiquer avec l'API Nominatim ;
- gérer la requête HTTP ;
- analyser la réponse ;
- retourner un objet métier.

---

## DTO

### CityDTO

Objectif :

Ne pas utiliser directement les réponses JSON des APIs.

Les données externes sont transformées dans un objet interne à l'application.

---

# 📁 Structure créée

```text
src/

├── Controller/
│   └── SearchController.php
│
├── Service/
│   └── GeoLocationService.php
│
├── DTO/
│   └── CityDTO.php
│
└── Exception/
    └── ApiException.php
```

---

# 🔄 Flux des données

```text
Utilisateur

↓

HTTP Request

↓

Symfony Router

↓

SearchController

↓

GeoLocationService

↓

HttpClient

↓

API Nominatim

↓

JSON

↓

CityDTO

↓

Twig

↓

HTML
```

---

# 🧱 Technologies utilisées

## Backend

- PHP 8.2
- Symfony 7
- HttpClient Symfony

## Frontend

- Twig
- Bootstrap 5
- SCSS
- JavaScript

## API

- Nominatim
- OpenStreetMap

---

# 🧪 Gestion des cas utilisateurs

## Recherche valide

Exemple :

```text
Montpellier
```

Résultat :

```text
Ville trouvée
Pays affiché
Coordonnées disponibles
```

---

## Recherche vide

Exemple :

```text
[           ]
```

Résultat :

```text
Veuillez saisir une destination.
```

---

## Ville inexistante

Exemple :

```text
Ville inconnue123
```

Résultat :

```text
Aucun résultat trouvé.
```

---

## API indisponible

Résultat :

```text
Le service de localisation est temporairement indisponible.
```

---

# 📱 Responsive Design

L'approche reste Mobile First.

## Mobile

- formulaire pleine largeur ;
- résultat affiché sous la recherche ;
- cartes empilées verticalement.

## Desktop

- contenu centré ;
- formulaire conservé comme point d'entrée ;
- résultat affiché dans une fiche destination dédiée ;
- structure prévue pour accueillir les futures cartes (météo, carte, activités).

---

# 🎨 Interface utilisateur

Nouveau composant Twig :

```text
templates/

search/

├── result.html.twig
├── _headerResult.html.twig
```

Affichage :

```text
---------------------------------

📍 Montpellier

🇫🇷 France

Latitude :
43.6108

Longitude :
3.8767

---------------------------------
```

---

# 🧠 Compétences développées

Ce sprint permet de mettre en pratique :

✔ Consommation d'une API REST  
✔ Utilisation de HttpClient Symfony  
✔ Création d'un service métier  
✔ Création d'un DTO  
✔ Injection de dépendances  
✔ Séparation des responsabilités  
✔ Gestion des erreurs  

---

## Evolutions fonctionnelles

### Sprint 3

- météo ;
- conditions climatiques ;
- prévisions.

### Sprint 4

- carte interactive ;
- points d'intérêt ;
- activités.


## Améliorations UX/UI futures

- ajout dynamique des drapeaux ;
- amélioration des cartes destination ;
- harmonisation graphique complète.

## Versions futures

- recommandations personnalisées ;
- historique ;
- intelligence artificielle.

---

# 📌 Commit prévu

```bash
git add .

git commit -m "feat: implement destination search with geolocation API"
```

---

# ✅ Statut

Sprint 2 : Terminé