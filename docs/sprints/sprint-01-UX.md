# Sprint 1 — Structure UX & première expérience utilisateur

## 🎯 Objectif

Construire la première expérience utilisateur d'Exploreo.

L'objectif est que l'utilisateur comprenne immédiatement :

- ce que fait Exploreo ;
- où effectuer une recherche ;
- qu'il peut utiliser l'application sans créer de compte.

Ce sprint pose les bases visuelles, ergonomiques et techniques de l'application.

Aucune donnée réelle n'est encore récupérée depuis une API.

---

# User Story

**En tant qu'utilisateur**, je souhaite découvrir Exploreo et comprendre son fonctionnement afin de pouvoir préparer une destination simplement.

---

# Objectifs UX

L'interface doit être :

- simple ;
- intuitive ;
- rapide à comprendre ;
- responsive ;
- accessible sans authentification.

Le parcours utilisateur doit être réduit au minimum :

Arrivée sur le site → compréhension → action principale.

---

# Objectifs techniques

## Frontend

- [x] Configuration Webpack Encore
- [x] Intégration SCSS
- [x] Intégration Bootstrap 5
- [x] Création de la page d'accueil
- [x] Création de la navbar responsive
- [x] Création du hero principal
- [x] Ajout du formulaire de recherche destination (UI uniquement)
- [x] Création des premières sections UI
- [x] Mise en place du design responsive mobile-first
- [x] Création des composants SCSS

---

# Structure de la page d'accueil

La page d'accueil constitue l'entrée principale d'Exploreo.

Elle comprend :

- une navbar légère ;
- une section Hero ;
- une présentation rapide du concept ;
- un formulaire de recherche ;
- une section avantages.

Structure :

La présentation et la recherche sont organisées différemment selon le support :

### Mobil 
```text
Accueil/
├── Navbar
├── Hero
├── Présentation Exploreo
├── Recherche destination
├── Pourquoi Exploreo ?

```
### Desktop
```text
Accueil/
├── Navbar
├── Hero
├── Recherche destination
├── Présentation Exploreo
├── Pourquoi Exploreo ?

```
---

# Navbar

La navigation reste volontairement minimaliste.


Le bouton **Se connecter** est présent mais secondaire.

L'utilisation d'Exploreo doit rester possible sans compte.

Pour le moment :

- le bouton affiche une information temporaire ;
- l'authentification sera développée dans un prochain sprint.

---

# Hero

## Objectif

Le Hero doit orienter naturellement l'utilisateur vers l'action principale : la recherche de destination.

## Titre

> Explorez votre prochaine destination intelligemment

## Sous-titre

> Météo, activités, tourisme et données utiles en un seul endroit.

Le bouton principal doit orienter naturellement vers la recherche.

---

# Présentation du produit

Une courte section explique le fonctionnement.

Exemple :

> Tapez une ville et découvrez les informations essentielles pour préparer votre voyage.

Cette présentation doit rester courte et accessible.

---

# Recherche destination

La recherche est l'action principale de la page.

## Interface

Champ :

> Tapez une ville (ex:Montpellier)

> Explorer

Dans ce sprint :

- le formulaire est uniquement visuel ;
- aucune recherche réelle n'est effectuée.

La logique métier sera développée dans le Sprint 2.

---

# Section "Pourquoi Exploreo ?"

Présenter simplement les bénéfices.

Exemple :

🌍 Préparez vos voyages rapidement.

🌤️ Retrouvez les informations essentielles d'une destination.

⚡ Utilisez Exploreo sans inscription.

---

# Responsive Design

Le développement suit une approche :

**Mobile First**

## Mobile

- contenu centré ;
- formulaire pleine largeur ;
- bouton facilement accessible ;
- sections empilées verticalement.

## Desktop

- largeur maximale du contenu ;
- présentation plus espacée ;
- cartes et blocs organisés en grille.

---

# Choix graphiques

Technologies :

- Twig ;
- Bootstrap 5 ;
- SCSS ;
- JavaScript ES6.

Principes :

- interface claire ;
- design moderne ;
- espaces importants ;
- hiérarchie visuelle forte ;
- animations discrètes.

---

# Composants SCSS

Organisation prévue :

```text
assets/styles

├── app.scss

├── base/
│   ├── _global.scss
│   ├── _reset.scss
│   ├── _variables.scss
│   └── _mixins.scss
    

├── components/
│   ├── _navbar.scss
│   └── footer.scss

└── pages/
    └── _home.scss

```
# Architecture Twig

La page d'accueil est découpée en composants :

```text
templates/

home/
├── index.html.twig
├── _hero.html.twig
├── _presentation.html.twig
├── _search.html.twig
└── _advantages.html.twig

_partial/
├── _header.html.twig
├── _footer.html.twig
└── _flash.html.twig

```
---

# Critères de validation Sprint 1

À la fin du sprint :

L'utilisateur doit pouvoir :

- accéder à la page d'accueil ;
- comprendre l'objectif d'Exploreo ;
- identifier immédiatement la recherche de destination comme action principale. ;
- utiliser l'application sans compte ;
- consulter une interface responsive et cohérente.


---


# Hors périmètre

Les éléments suivants ne sont pas développés :

- appel API ;
- recherche réelle ;
- géolocalisation ;
- météo ;
- carte interactive ;
- activités ;
- hébergements ;
- favoris ;
- historique ;
- authentification complète.

Ces fonctionnalités seront développées dans les prochains sprints.

# ✅ Statut

Sprint 2 : Terminé