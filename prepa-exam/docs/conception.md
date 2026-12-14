# Conception de la base

## Règles de gestion

- Une tournée utilise une moto, un livreur et un trajet pendant un intervalle horaire.
- La fin d'une tournée doit être postérieure au début.
- Une moto et un livreur ne peuvent pas participer à deux tournées qui se chevauchent.
- Un livreur peut changer de moto entre deux jours; les données de démonstration illustrent ce cas.
- Une moto en panne à une date ne peut pas être affectée à une tournée ce jour-là.
- Le trajet relie un dépôt de départ à une zone et porte la distance en kilomètres.
- Le bénéfice opérationnel d'une tournée est recette moins carburant.
- Le salaire journalier est calculé sur les recettes journalières du binôme moto/livreur. Le taux et le minimum applicables sont ceux en vigueur à la date de la tournée.
- Les taux et minima sont historisés par date d'effet. Les nouveaux paramètres sont ajoutés; les dates antérieures ne sont pas modifiées.

## MCD (Mermaid)

```mermaid
erDiagram
  MOTO ||--o{ TOURNEE : utilise
  LIVREUR ||--o{ TOURNEE : effectue
  TRAJET ||--o{ TOURNEE : concerne
  DEPOT ||--o{ TRAJET : depart
  ZONE ||--o{ TRAJET : destination
  MOTO ||--o{ PANNE : connait
  MOTO ||--o{ VERSEMENT_MINIMUM : seuil_historique
```

Le taux applicable à une tournée est sélectionné par date d'effet; il n'est pas une clé étrangère enregistrée directement sur chaque tournée.

## MLD

- `moto(id, immatriculation)`
- `livreur(id, nom)`
- `depot(id, nom)`
- `zone(id, nom)`
- `trajet(id, depot_id FK, zone_id FK, distance_km)`
- `tournee(id, moto_id FK, livreur_id FK, trajet_id FK, date_heure_debut, date_heure_fin, recette, carburant)`
- `panne(id, moto_id FK, date_debut, date_fin nullable)`
- `taux_salaire(id, date_effet, taux_haut, taux_bas)`
- `versement_minimum(id, moto_id FK, date_effet, montant)`

Le script exécutable du schéma est `database/create_tables.sql` (MySQL/MariaDB).
