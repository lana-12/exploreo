# Sprint X — Expérience destination : découverte & préparation de voyage

## 🌍 Vision Exploreo

Exploreo n'a pas pour objectif d'être uniquement un moteur de recherche de villes.

L'application doit devenir un assistant de préparation de voyage permettant à l'utilisateur :

* de découvrir une destination ;
* de comprendre son environnement ;
* de préparer son séjour grâce à des informations centralisées provenant de plusieurs sources.

L'expérience utilisateur repose sur deux axes complémentaires :


📌 Points à garder en tête UX
Illustration Exploreo
Voir la conversation dédiée à l'illustration Exploreo.
Objectif :
•	conserver une identité visuelle cohérente ; 
•	enlever l’avion de illustration
•	réfléchir à l'utilisation future de l'application avec des phrases. 
________________________________________
Outils à découvrir
•	ScreenToGif → à tester pour créer des démonstrations du projet. 
________________________________________
Idées d'améliorations futures
•	Affichage dynamique des drapeaux selon le pays retourné par l'API. 
•	Amélioration graphique des cartes destination. 
•	Enrichissement progressif de la page résultat. 
________________________________________



### 🌟 Découverte

Donner envie de découvrir une destination grâce à une présentation immersive.

### 🧳 Préparation

Fournir progressivement les informations utiles à l'organisation d'un séjour.

---

# 🎯 Objectif du sprint

Transformer la page résultat d'une simple réponse de recherche en une véritable fiche destination Exploreo.

L'utilisateur ne doit plus seulement voir :

* un nom de ville ;
* un pays ;
* des coordonnées GPS.

Il doit accéder à un espace regroupant les informations essentielles pour préparer son voyage.

---

# 🧭 Nouvelle expérience utilisateur

Parcours attendu :

```
Utilisateur

    ↓

Recherche d'une destination

    ↓

Fiche destination Exploreo

    ↓

Découverte de la ville

    ↓

Préparation du séjour
```

---

# 🖥️ Nouvelle structure de la page destination

La page sera organisée en plusieurs blocs indépendants.

## 1. Présentation destination

Objectif :

Présenter la destination et créer une première impression.

Contenu :

* nom de la ville ;
* pays ;
* introduction ;
* informations principales.

Exemple :

```
📍 Montpellier

France

Préparez votre séjour à Montpellier grâce aux informations essentielles réunies par Exploreo.

Découvrez progressivement la météo, la carte, les activités et les informations utiles pour organiser votre voyage.
```

---

## 2. Informations pratiques

Bloc destiné aux informations utiles :

* localisation ;
* coordonnées ;
* données géographiques.

Ces informations pourront être utilisées par les autres services.

---

## 3. Météo

Objectif :

Permettre à l'utilisateur de connaître les conditions climatiques.

Future intégration :

* température ;
* prévisions ;
* conditions météo ;
* meilleure période de visite.

Source :

API météo.

---

## 4. Carte interactive

Objectif :

Permettre de visualiser la destination.

Future intégration :

* position de la ville ;
* carte interactive ;
* points d'intérêt.

Technologies envisagées :

* Leaflet ;
* OpenStreetMap.

---

## 5. Activités et découvertes

Objectif :

Aider l'utilisateur à découvrir la destination.

Future intégration :

* monuments ;
* visites ;
* activités ;
* lieux culturels ;
* activités famille.

---

## 6. Restaurants et lieux utiles

Evolution possible :

* restaurants ;
* commerces ;
* services ;
* lieux pratiques.

---

# 🏗️ Architecture Twig envisagée

Organisation future :

```
templates/

search/

├── result.html.twig
│
├── _destination_header.html.twig
│
├── _location_card.html.twig
│
├── _weather_card.html.twig
│
├── _map_card.html.twig
│
├── _activities_card.html.twig
│
└── _places_card.html.twig
```

Chaque bloc correspondra à une fonctionnalité indépendante.

---

# 🎨 Direction graphique

L'identité visuelle repose sur trois principes :

## Bleu Exploreo

Rôle :

* exploration ;
* voyage ;
* action principale.

## Vert Nature

Rôle :

* découverte ;
* environnement ;
* authenticité.

## Blanc / surfaces

Rôle :

* lisibilité ;
* simplicité ;
* mise en valeur du contenu.

---

# 🖌️ Principes UI

Les informations seront présentées sous forme de cartes :

```
┌────────────────────┐
│ 🌤 Météo           │
│                    │
│ Disponible bientôt │
└────────────────────┘
```

Chaque carte pourra évoluer indépendamment lorsqu'une nouvelle API sera intégrée.

---

# 🔌 Architecture backend future

La page destination sera alimentée par plusieurs sources.

Aujourd'hui :

```
CityDTO
```

Evolution :

```
Destination

├── CityDTO

├── WeatherDTO

├── MapDTO

├── ActivityDTO

└── PlaceDTO
```

Chaque service aura une responsabilité unique.

---

# 🎯 Objectifs techniques

Ce sprint permettra de préparer :

✔ une architecture extensible ;
✔ une séparation claire des fonctionnalités ;
✔ une meilleure expérience utilisateur ;
✔ une base adaptée à plusieurs APIs ;
✔ une interface évolutive.

---

# 🚀 Evolutions liées

## Sprint météo

Ajout :

* WeatherService ;
* WeatherDTO ;
* affichage météo.

## Sprint cartographie

Ajout :

* carte interactive ;
* marqueurs ;
* points d'intérêt.

## Sprint découverte

Ajout :

* activités ;
* visites ;
* recommandations.

---

# ✅ Résultat attendu

Exploreo devient une véritable plateforme de préparation de voyage :

```
Rechercher une destination

        ↓

Découvrir une destination

        ↓

Préparer son séjour
```

L'objectif final :

> Une seule interface pour comprendre, explorer et organiser son prochain voyage.
