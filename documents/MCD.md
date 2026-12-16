# MCD - Plateforme des pharmacies de garde de Diamniadio

## Entites

### Utilisateur

- id
- nom
- prenom
- login
- mot_de_passe
- role

### Pharmacie

- id
- nom
- adresse
- telephone
- proprietaire_id

### Agent

- id
- utilisateur_id
- pharmacie_id

### Categorie

- id
- libelle

### Medicament

- id
- libelle
- prix
- categorie_id

### Stock

- pharmacie_id
- medicament_id
- quantite

### Garde

- id
- pharmacie_id
- date_debut
- date_fin

## Associations et cardinalites

- Un **Utilisateur** ayant le role proprietaire possede entre 1 et plusieurs **Pharmacies**.
- Une **Pharmacie** appartient a un seul **Utilisateur** proprietaire.
- Un **Utilisateur** ayant le role agent travaille dans une seule **Pharmacie**.
- Une **Pharmacie** peut employer plusieurs utilisateurs agents.
- Une **Categorie** regroupe plusieurs **Medicaments**.
- Un **Medicament** appartient a une seule **Categorie**.
- Une **Pharmacie** contient plusieurs **Medicaments**.
- Un **Medicament** peut etre en stock dans plusieurs **Pharmacies**.
- L'association **Stock** contient la quantite disponible pour chaque couple pharmacie-medicament.
- Une **Pharmacie** peut etre publiee plusieurs fois comme pharmacie de garde.
- Une **Garde** concerne une seule **Pharmacie**.

## Representation Mermaid

```mermaiderDiagram

    UTILISATEUR ||--o{ PHARMACIE : "possede"
    UTILISATEUR ||--o| AGENT : "est rattache"
    AGENT }o--|| PHARMACIE : "travaille dans"

    PHARMACIE ||--o{ STOCK : "contient"
    MEDICAMENT ||--o{ STOCK : "est stocke dans"

    CATEGORIE ||--o{ MEDICAMENT : "regroupe"
    PHARMACIE ||--o{ GARDE : "est publiee"

    UTILISATEUR {
        int id PK
        varchar nom
        varchar prenom
        varchar login UK
        varchar mot_de_passe
        varchar role
    }

    PHARMACIE {
        int id PK
        varchar nom
        varchar adresse
        varchar telephone
        int proprietaire_id FK
    }

    AGENT {
        int id PK
        int utilisateur_id FK
        int pharmacie_id FK
    }

    CATEGORIE {
        int id PK
        varchar libelle UK
    }

    MEDICAMENT {
        int id PK
        varchar libelle
        decimal prix
        int categorie_id FK
    }

    STOCK {
        int pharmacie_id PK,FK
        int medicament_id PK,FK
        int quantite
    }

    GARDE {
        int id PK
        int pharmacie_id FK
        date date_debut
        date date_fin
    }
```
