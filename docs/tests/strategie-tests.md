# Stratégie de tests Exploreo

## Objectif

Les tests permettent de garantir la stabilité d'Exploreo
lors de l'ajout progressif de nouvelles fonctionnalités.

L'application étant composée de plusieurs couches communicantes,
les tests vérifient que les données circulent correctement
entre le contrôleur, les services, les DTO et l'affichage utilisateur.

---

# Organisation des tests

Les tests sont réalisés avec PHPUnit intégré à Symfony.

Structure :

tests/

├── Controller/
│   └── SearchControllerTest.php
│
└── bootstrap.php

---

# Types de tests utilisés

## Tests fonctionnels

Les tests fonctionnels vérifient le comportement d'une fonctionnalité
du point de vue utilisateur.

Exemple :

- rechercher une destination ;
- afficher une fiche destination ;
- afficher les informations associées.

---

## Tests d'intégration

Les tests d'intégration vérifient les échanges entre plusieurs composants.

Exemple dans Exploreo :

Controller
↓
Service
↓
DTO
↓
Twig
↓
JavaScript

---

# Isolation des services externes

Exploreo utilise plusieurs API externes :

- API de géolocalisation ;
- API météo.

Ces services ne doivent pas être appelés directement lors des tests.

Des mocks sont utilisés afin de :

- rendre les tests indépendants d'Internet ;
- obtenir des résultats reproductibles ;
- réduire le temps d'exécution.

---

# Tests réalisés Sprint 4

## Recherche d'une destination

Vérification que la page destination est accessible.

---

## Transmission des coordonnées GPS

Vérification que les données :

- latitude ;
- longitude ;

sont bien transmises au frontend afin d'initialiser la carte Leaflet.

---

## Affichage météo

Vérification que le WeatherDTO est correctement transmis
jusqu'au rendu Twig.

Données vérifiées :

- température ;
- condition météo.

---

## Gestion des erreurs

Vérification du comportement utilisateur lorsqu'une destination
n'est pas trouvée.

Résultat attendu :

- message utilisateur ;
- redirection vers l'accueil.

---

# Évolutions futures

Les prochains tests pourront couvrir :

- recherche d'activités ;
- points d'intérêt ;
- itinéraires ;
- authentification utilisateur ;
- gestion des favoris.