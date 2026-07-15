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

Elles sont transformées dans des objets internes appelés DTO (Data Transfer Object).

Cela permet :

- de ne pas dépendre directement du format des APIs externes ;
- de contrôler les données utilisées dans l'application ;
- de faciliter le remplacement d'une API ;
- de garder une séparation claire entre données externes et logique métier.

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