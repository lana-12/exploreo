# Sprint 1 — UX & Recherche de destination

## 🎯 Objectif

Développer la première fonctionnalité d'Exploreo : permettre à un utilisateur de rechercher une destination sans avoir besoin de créer un compte.

Ce sprint pose les bases ergonomiques, fonctionnelles et techniques de l'application.

L'objectif principal est que l'utilisateur comprenne en moins de cinq secondes :

* ce que fait l'application ;
* où effectuer sa recherche ;
* qu'il peut utiliser Exploreo sans créer de compte.

---

# User Story

**En tant qu'utilisateur**, je souhaite rechercher une ville afin d'obtenir rapidement les premières informations utiles pour préparer mon voyage.

---

# Objectifs UX

L'interface doit être :

* simple ;
* intuitive ;
* rapide à comprendre ;
* accessible sans authentification.

Le cœur de l'application est la recherche d'une destination.

Le parcours utilisateur doit rester fluide, sans distraction ni navigation complexe.

---

# Structure de la page

La page d'accueil est volontairement minimaliste et constitue l'unique point d'entrée de l'application.

Elle comprend :

* une navbar légère ;
* une section Hero ;
* une courte présentation du produit ;
* une zone de recherche ;
* une zone d'affichage des résultats ;
* une section présentant les principaux avantages d'Exploreo.

---

# Navbar

La navigation reste volontairement minimaliste.

```text
Exploreo                    Se connecter
```

Le bouton **Se connecter** est présent mais secondaire. L'utilisateur doit pouvoir utiliser l'application sans être authentifié.

---

# Hero

## Titre

> Explorez votre prochaine destination intelligemment

## Sous-titre

> Météo, activités, tourisme et données utiles en un seul endroit.

---

# Présentation du produit

Sous le Hero, une courte description permet de comprendre immédiatement l'objectif de l'application.

Exemple :

> Tapez une ville et obtenez immédiatement les données utiles : météo, localisation et informations pratiques.

Cette section doit rester concise (une ou deux phrases maximum).

---

# Recherche

La recherche constitue l'élément central de l'interface.

## Champ

Placeholder :

```text
Tapez une ville (ex : Marseille, Tokyo...)
```

## Bouton

```text
Explorer
```

L'utilisateur doit identifier immédiatement cette zone comme l'action principale de la page.

---

# Résultats

Après la recherche, les informations sont affichées directement sous le formulaire.

## Sprint 1

Les données affichées sont :

* le nom de la ville ;
* le pays ;
* les coordonnées GPS (latitude / longitude).

## Sprints suivants

Les fonctionnalités suivantes seront progressivement ajoutées :

* météo ;
* carte interactive ;
* activités ;
* hébergements ;
* score de destination.

---

# Responsive Design

Le développement suit une approche **Mobile First**.

## Mobile

* champ de recherche pleine largeur ;
* bouton large et facilement accessible ;
* résultats affichés verticalement ;
* contenu centré avec des espacements confortables.

## Desktop

* contenu centré ;
* largeur maximale de 900 px ;
* cartes affichées en grille lorsque nécessaire.

---

# Section « Pourquoi Exploreo ? »

Une courte section en bas de page présente les bénéfices de l'application.

Exemple :

* 🌍 Planifiez vos voyages rapidement.
* 🌤️ Consultez les informations essentielles d'une destination.
* ⚡ Utilisez l'application sans inscription.

Cette section informe l'utilisateur sans surcharger l'interface.

---

# Authentification

Deux modes d'utilisation sont prévus.

## Mode public

Accessible sans connexion.

Fonctionnalités :

* recherche d'une destination ;
* consultation des résultats.

## Mode connecté

Fonctionnalités prévues :

* favoris ;
* historique des recherches ;
* préférences utilisateur.

L'authentification ne doit jamais bloquer l'utilisation des fonctionnalités principales.

---

# Choix graphiques

Technologies utilisées :

* Twig ;
* Bootstrap 5 ;
* SCSS ;
* JavaScript.

Principes de conception :

* interface épurée ;
* fond clair ou léger dégradé ;
* carte centrale mettant en valeur la recherche ;
* bouton d'action (CTA) bien visible ;
* animations discrètes.

---

# Hiérarchie visuelle

L'ordre de lecture de la page doit guider naturellement l'utilisateur :

1. le titre ;
2. le sous-titre ;
3. la présentation du produit ;
4. le champ de recherche ;
5. les résultats.

Cette hiérarchie permet de comprendre rapidement le fonctionnement de l'application.

---

# Parcours utilisateur

Le scénario d'utilisation attendu est le suivant :

1. l'utilisateur arrive sur la page d'accueil ;
2. il identifie immédiatement le champ de recherche ;
3. il saisit une ville (ex. : Montpellier) ;
4. il clique sur **Explorer** ;
5. les premiers résultats s'affichent sous le formulaire.

Le parcours se limite volontairement à une seule action afin de limiter la friction.

---

# Architecture technique

## API

* Nominatim

## Composants Symfony

### Controller

* SearchController

### Service

* GeoLocationService

### DTO

* CityDTO

---

# Flux applicatif

```text
Utilisateur
      │
      ▼
Saisie d'une ville
      │
      ▼
SearchController
      │
      ▼
GeoLocationService
      │
      ▼
API Nominatim
      │
      ▼
CityDTO
      │
      ▼
Twig
      │
      ▼
Affichage des résultats
```

---

# Critères de validation

À la fin du sprint, l'utilisateur doit pouvoir :

* accéder à la page d'accueil ;
* comprendre immédiatement l'objectif de l'application ;
* saisir une ville ;
* lancer une recherche ;
* récupérer les coordonnées de la ville ;
* consulter les résultats dans une interface claire et responsive.

---

# Hors périmètre

Les fonctionnalités suivantes ne sont pas incluses dans ce sprint :

* météo ;
* carte interactive ;
* activités ;
* hébergements ;
* favoris ;
* historique ;
* authentification complète.

Ces fonctionnalités seront développées lors des prochains sprints.
