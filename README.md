
# Exploreo

Exploreo est une application web développée avec **Symfony 7** permettant d'agréger, de normaliser et de présenter des données provenant de plusieurs APIs afin d'aider les utilisateurs à préparer leurs voyages.

L'objectif est de centraliser, au sein d'une seule interface, les informations essentielles d'une destination : géolocalisation, météo, points d'intérêt, hébergements, activités et, à terme, des recommandations personnalisées grâce à l'intelligence artificielle.

Ce projet est développé progressivement selon une **méthode Agile**, avec une documentation complète des choix techniques et de l'évolution de chaque sprint.

---

# ✨ Fonctionnalités

## ✅ Actuelles

- Initialisation complète du projet Symfony
- Architecture applicative prête à évoluer
- Variables d'environnement sécurisées
- Base de données configurée
- Architecture frontend avec Twig, Bootstrap 5 et SCSS
- Interface utilisateur responsive (Mobile First)
- Page d'accueil complète
- Navigation minimaliste
- Hero section
- Barre de recherche (interface)
- Composants Twig réutilisables
- Documentation technique et fonctionnelle
- Recherche de destination
- Intégration de l'API Nominatim
- Géolocalisation d'une ville
- Normalisation des données avec un DTO
- Météo
- Carte interactive

## 🚀 À venir

- Points d'intérêt
- Activités touristiques
- Hébergements
- Authentification
- Favoris
- Historique des recherches
- Comparaison de destinations
- Tableau de bord utilisateur
- Recommandations personnalisées
- Intégration Python
- Intelligence artificielle

---
## Cartographie

Exploreo utilise Leaflet pour afficher les destinations recherchées.

Fonctionnalités :
- carte interactive ;
- marqueur personnalisé ;
- choix du fond de carte ;
- popup destination ;
- animation de déplacement.

---

## 🛠️ Technologies

### Backend

- PHP 8.2
- Symfony 7
- Doctrine ORM
- HttpClient

### Frontend

- Twig
- Bootstrap 5
- SCSS
- JavaScript (ES6)

### Base de données

- MariaDB

### Outils

- Webpack Encore
- npm
- Composer
- Git
- GitHub

---

## 🚀 Installation

```bash
git clone ...
cd exploreo
composer install
npm install
```

Créer ensuite le fichier :

```text
.env.local
```

Puis configurer :

```env
DATABASE_URL="mysql://..."
APP_SECRET="..."
```

Créer la base :

```bash
php bin/console doctrine:database:create
```

Lancer les serveurs :

```bash
symfony serve

```
Compiler les assets :

```bash
npm run dev
```


---

## 📅 Roadmap

- [x] Sprint 0 — Initialisation du projet
- [x] Sprint 1 — Interface utilisateur & expérience utilisateur
- [x] Sprint 2 — Recherche de destination & géolocalisation API
- [X] Sprint 3 — Informations météo d'une destination

- [ ] Sprint 4 — Carte interactive & localisation
- [ ] Sprint 5 — Points d'intérêt et activités touristiques
- [ ] Sprint 6 — Hébergements et informations pratiques
- [ ] Sprint 7 — Expérience utilisateur avancée (favoris, historique)
- [ ] Sprint 8 — Authentification et espace personnel
- [ ] Sprint 9 — Comparaison de destinations
- [ ] Sprint 10 — Tableau de bord utilisateur
- [ ] Sprint 11 — Traitements Python et analyse de données
- [ ] Sprint 12 — Intelligence artificielle et recommandations personnalisées

---

## 📂 Architecture

```text
src/
├── Cache/
├── Controller/
├── DTO/
├── Entity/
├── Enum/
├── EventSubscriber/
├── Exception/
├── Factory/
├── Mapper/
├── Repository/
├── Security/
└── Service/
```

---

# 📖 Documentation

Le projet est documenté à chaque étape de son développement.

Le dossier `docs/` contient notamment :

- Architecture technique
- Roadmap
- APIs utilisées
- Guide de développement
- Décisions techniques
- Documentation de chaque sprint

---


## 📖 Méthodologie

Ce projet est développé selon une approche Agile.

Chaque sprint comprend :


- Définition des objectifs ;
- Conception UX ;
- User Stories
- Développement
- Tests
- Documentation
- Commit Git dédié

---

## 📄 Licence

Projet personnel réalisé à des fins de démonstration technique et de constitution d'un portfolio Symfony.