# Décisions techniques Exploreo


---

# Décision n°1

## Pourquoi Twig et pas React ?

### Décision

Le projet met l'accent sur Symfony et les technologies les plus demandées sur les postes visés.

Twig permet de démontrer la maîtrise du rendu côté serveur tout en gardant une interface moderne grâce à Bootstrap, SCSS et JavaScript.


---

# Décision n°2

## Pourquoi l'application fonctionne-t-elle sans authentification ?

### Décision

L'objectif est de permettre aux visiteurs et aux recruteurs de tester immédiatement l'application.

L'authentification apporte uniquement des fonctionnalités supplémentaires (favoris, historique, notes), ce qui améliore l'expérience utilisateur sans créer de friction.


---

# Décision n°3

## Pourquoi utiliser des DTO ?

### Décision

Les réponses provenant des APIs externes ne sont pas utilisées directement dans l'application.

Elles sont transformées dans des objets internes appelés DTO (**Data Transfer Object**).

Les DTO permettent :

- de ne pas dépendre directement du format des APIs externes ;
- de contrôler précisément les données utilisées dans l'application ;
- de faciliter le remplacement d'une API par une autre ;
- de conserver une séparation claire entre les données externes et la logique métier.

Les DTO utilisés dans Exploreo sont déclarés avec des propriétés `readonly`.

### Pourquoi utiliser `readonly` ?

Un DTO représente une **photo d'une donnée à un instant donné**.

Une fois que les informations provenant d'une API ont été transformées en DTO, elles ne doivent plus être modifiées pendant leur utilisation dans l'application.

L'utilisation de propriétés `readonly` permet :

- de garantir l'immuabilité des données transportées ;
- d'éviter les modifications accidentelles ;
- d'avoir des objets plus prévisibles ;
- de faciliter le débogage en conservant une donnée stable.

Le DTO n'a donc pas vocation à faire évoluer son état. Si une nouvelle représentation des données est nécessaire, un nouveau DTO doit être créé.

Exemple :

```php
final class WeatherDto
{
    public function __construct(
        public readonly float $temperature,
        public readonly string $condition,
        public readonly string $city
    ) {}
}
```


---

# Décision n°4

## Pourquoi utiliser le pattern PRG (Post Redirect Get) ?

### Décision

Exploreo utilise le pattern **PRG (Post Redirect Get)** pour gérer les formulaires de recherche.

Après l'envoi du formulaire, la requête POST ne réalise pas directement l'affichage du résultat.

Elle effectue une redirection vers une page dédiée qui récupère et affiche les informations.

Cette approche permet de séparer clairement :

- l'action de traitement de la recherche ;
- l'affichage du résultat utilisateur.

---

## Pourquoi ce choix ?

Le pattern PRG permet :

- d'éviter les doubles soumissions lors d'un rafraîchissement de page ;
- d'avoir des URLs plus propres et compréhensibles ;
- de séparer la logique de traitement et la présentation ;
- d'améliorer l'expérience utilisateur.

---
# Décision n°5

## Suppression du dossier Api/

### Décision

Le dossier Api/ initialement prévu n'est pas conservé.

Les appels vers les services externes sont actuellement réalisés directement depuis les services métiers.

### Raisons

- L'application ne possède pas de clients API distincts à ce stade.
- Éviter de créer des couches supplémentaires inutilisées.
- Garder une architecture simple et adaptée au périmètre actuel.

### Architecture retenue

Controller
↓
Service
↓
API externe
↓
Mapper
↓
DTO

### Évolution possible

Si le nombre d'intégrations externes augmente, une couche Api pourra être réintroduite afin d'isoler les clients externes.

---

rer nous-mêmes les assets de Leaflet ?

### Décision

Lors de l'intégration de Leaflet, la carte fonctionnait correctement mais le marqueur par défaut ne s'affichait pas.

L'origine du problème ne provenait pas de Leaflet lui-même, mais de la manière dont la bibliothèque gère ses ressources graphiques.

### Analyse

Leaflet référence ses images directement depuis son propre dossier d'assets.

À l'inverse, Symfony utilise Webpack Encore pour compiler, optimiser et déplacer les ressources du projet.

Les chemins d'accès générés par Leaflet ne sont donc pas directement compatibles avec le fonctionnement de Webpack Encore.

### Choix retenu

Plutôt que de dépendre des assets internes de Leaflet, le projet utilise désormais un marqueur stocké dans les ressources de l'application.

Le chemin de cette image est explicitement défini dans la configuration de Leaflet.

### Pourquoi ce choix ?

Cette approche permet :

- de maîtriser complètement les assets utilisés ;
- d'éviter les dépendances aux chemins internes d'une bibliothèque externe ;
- d'assurer une compatibilité totale avec Webpack Encore ;
- de garantir un fonctionnement stable après compilation des assets.

### Enseignement

Cette intégration a montré qu'une bibliothèque JavaScript peut fonctionner correctement tout en nécessitant des adaptations pour s'intégrer au système de gestion des assets de l'application.

---

# Décision n°7

## Pourquoi conserver Leaflet plutôt que Google Maps ?

### Décision

Lors du Sprint 4, une réflexion a été menée concernant la technologie cartographique à utiliser dans Exploreo.

Deux solutions ont été étudiées :

- Leaflet + OpenStreetMap ;
- Google Maps Platform.

Google Maps propose de nombreuses fonctionnalités intégrées :

- recherche de lieux ;
- commerces ;
- hôtels ;
- restaurants ;
- avis utilisateurs ;
- photos ;
- calcul d'itinéraires ;
- Street View.

Cependant, cette solution nécessite l'utilisation de plusieurs API Google, la gestion d'une clé API, le respect des quotas ainsi qu'une éventuelle facturation selon le volume de requêtes.

### Choix retenu

Le projet conserve Leaflet comme bibliothèque cartographique.

Ce choix est cohérent avec les objectifs actuels d'Exploreo, qui privilégient une architecture modulaire et l'intégration progressive de services externes.

### Pourquoi ce choix ?

Leaflet offre plusieurs avantages :

- intégration simple avec Symfony et Webpack Encore ;
- solution open source largement adoptée ;
- indépendance vis-à-vis d'un fournisseur unique ;
- excellente base pour apprendre l'intégration d'APIs ;
- architecture facilement extensible.

Les futurs sprints enrichiront progressivement la carte grâce à des APIs spécialisées (points d'intérêt, activités, hôtels, restaurants, etc.) sans remettre en cause cette architecture.

### Perspective d'évolution

Une migration vers Google Maps Platform reste envisageable dans une future version de l'application.

Cette évolution pourra être étudiée lorsque le projet nécessitera des fonctionnalités avancées comme :

- les avis utilisateurs ;
- les photos des établissements ;
- les horaires d'ouverture ;
- les itinéraires détaillés ;
- Street View ;
- des recommandations enrichies.

À ce stade du projet, Leaflet répond pleinement aux objectifs techniques et pédagogiques d'Exploreo tout en laissant la possibilité d'évoluer vers Google Maps si les besoins fonctionnels le justifient.

---