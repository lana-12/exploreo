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