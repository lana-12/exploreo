# 🏗️ Architecture du projet

## Objectif

Exploreo est développé selon une architecture orientée services afin de garantir un code lisible, maintenable et évolutif.

L'objectif est de séparer clairement les responsabilités de chaque couche de l'application.

---

## Arborescence principale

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
├── Form/
├── Mapper/
├── Overpass/
├── Repository/
├── Security/
└── Service/
```

---

## Principes

- Les contrôleurs restent légers.
- Toute la logique métier est placée dans les services.
- Chaque API externe possède son propre service.
- Les données des APIs sont normalisées via des DTO.
- Les entités représentent uniquement les données persistées en base.
- Les vues sont réalisées avec Twig.

---

## Évolutions prévues

- Cache des réponses API
- Messenger pour les traitements asynchrones
- Python pour les traitements avancés
- IA pour les recommandations personnalisées