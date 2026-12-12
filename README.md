# Pharmacies de garde de Diamniadio

Application PHP/PDO avec PostgreSQL.

## Installation

1. Activer les extensions `pdo_pgsql` et `pgsql` dans `php.ini`.
2. Créer la base PostgreSQL :
   `createdb pharmacies_diamniadio`
3. Charger le schéma :
   `psql -d pharmacies_diamniadio -f bases_de_donnees/schema.sql`
4. Configurer les variables d'environnement si nécessaire :
   `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`.
5. Lancer le site avec Apache/XAMPP depuis la racine du dépôt.

## Comptes de démonstration

- Administrateur : `admin` / `Admin123!`
- Propriétaire : `proprietaire` / `Owner123!`
- Agent : `agent` / `Agent123!`
