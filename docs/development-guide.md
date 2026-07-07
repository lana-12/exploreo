# 👨‍💻 Guide de développement

Ce document définit les conventions de développement du projet Exploreo.

L'objectif est de garantir un code lisible, cohérent et facilement maintenable.

---

# Architecture

Le projet suit une architecture orientée services.

Les responsabilités sont clairement séparées :

- Controller : gestion des requêtes HTTP
- Service : logique métier
- Api : communication avec les APIs externes
- DTO : transport des données
- Repository : accès aux données
- Entity : persistance
- Twig : affichage

---

# Principes de développement

## Contrôleurs

Les contrôleurs doivent rester les plus simples possible.

Ils ne contiennent jamais :

- de logique métier
- d'appel direct aux APIs
- de requêtes SQL

Ils doivent uniquement :

- recevoir la requête
- appeler un service
- retourner une réponse

---

## Services

Toute la logique métier est placée dans les services.

Chaque service possède une responsabilité unique.

Exemples :

- GeoLocationService
- WeatherService
- TourismService

---

## APIs

Chaque API externe possède son propre service.

Les appels HTTP ne sont jamais effectués directement dans un contrôleur.

---

## DTO

Les données provenant des APIs sont transformées en DTO.

L'application ne manipule jamais directement les réponses JSON des APIs.

---

## Twig

Les templates Twig ne doivent contenir aucune logique métier.

Ils servent uniquement à afficher les données.

---

# Conventions de nommage

## Classes

PascalCase

Exemple :

- SearchController
- GeoLocationService
- CityDTO

---

## Méthodes

camelCase

Exemple :

- searchCity()
- getWeather()

---

## Variables

camelCase

Exemple :

- cityName
- weatherData

---

# Git

## Branches

main

Branche stable.

feature/nom-fonctionnalite

Nouvelle fonctionnalité.

fix/nom-correction

Correction de bug.

---

## Commits

Le projet utilise les Conventional Commits.

Exemples :

add city search
improve geolocation service
update sprint documentation
improve homepage layout
initialize project

---

# Bonnes pratiques

- Respecter les principes SOLID lorsque cela est pertinent.
- Favoriser l'injection de dépendances.
- Limiter la duplication de code.
- Écrire un code lisible avant de chercher à l'optimiser.
- Documenter les choix techniques importants.

---

# Philosophie du projet

Exploreo est développé comme une application professionnelle.

L'objectif n'est pas seulement d'ajouter des fonctionnalités, mais de construire une architecture évolutive, propre et maintenable.

Chaque sprint doit apporter une valeur fonctionnelle tout en conservant une qualité de code constante.