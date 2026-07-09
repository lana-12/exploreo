
# Exploreo

Exploreo est une application web permettant d'agréger, de normaliser et de présenter des données provenant de plusieurs APIs afin d'aider l'utilisateur à préparer une destination.

L'objectif est d'aider les voyageurs à préparer un séjour grâce à des données provenant de plusieurs APIs (météo, géolocalisation, points d'intérêt, activités, etc.).

Ce projet est développé progressivement en suivant une méthode Agile.

---

## ✨ Fonctionnalités

### Actuelles

- Structure Symfony opérationnelle
- Architecture frontend avec Twig, Bootstrap et SCSS
- Première interface utilisateur en préparation


### À venir

- Météo
- Points d'intérêt
- Carte interactive
- Favoris
- Historique
- Comparaison de destinations
- Recommandations personnalisées
- IA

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
- Git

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


npm run dev


npm run build
```

---

## 📅 Roadmap

- [x] Sprint 0 — Initialisation du projet
- [ ] Sprint 1 — Recherche de destination
- [ ] Sprint 2 — Météo
- [ ] Sprint 3 — Tourisme
- [ ] Sprint 4 — Authentification
- [ ] Sprint 5 — Comparaison
- [ ] Sprint 6 — Score personnalisé
- [ ] Sprint 7 — Python
- [ ] Sprint 8 — IA

---

## 📂 Architecture

```text
src/
├── Api/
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

## 📖 Méthodologie

Ce projet est développé selon une approche Agile.

Chaque sprint comprend :

- User Stories
- Développement
- Tests
- Documentation
- Commit Git dédié

---

## 📄 Licence

Projet personnel à but pédagogique et démonstratif.