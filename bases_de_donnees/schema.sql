CREATE TABLE IF NOT EXISTS utilisateurs (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    login VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL CHECK (role IN ('administrateur', 'proprietaire', 'agent'))
);

CREATE TABLE IF NOT EXISTS pharmacies (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    adresse VARCHAR(255) NOT NULL,
    telephone VARCHAR(50),
    proprietaire_id INTEGER NOT NULL REFERENCES utilisateurs(id),
    UNIQUE (nom, adresse)
);

CREATE TABLE IF NOT EXISTS agents (
    id SERIAL PRIMARY KEY,
    utilisateur_id INTEGER NOT NULL UNIQUE REFERENCES utilisateurs(id),
    pharmacie_id INTEGER NOT NULL REFERENCES pharmacies(id)
);

CREATE TABLE IF NOT EXISTS categories (
    id SERIAL PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS medicaments (
    id SERIAL PRIMARY KEY,
    libelle VARCHAR(150) NOT NULL,
    prix NUMERIC(10, 2) NOT NULL CHECK (prix >= 0),
    categorie_id INTEGER NOT NULL REFERENCES categories(id),
    UNIQUE (libelle, categorie_id)
);

CREATE TABLE IF NOT EXISTS stocks (
    pharmacie_id INTEGER NOT NULL REFERENCES pharmacies(id) ON DELETE CASCADE,
    medicament_id INTEGER NOT NULL REFERENCES medicaments(id) ON DELETE CASCADE,
    quantite INTEGER NOT NULL DEFAULT 0 CHECK (quantite >= 0),
    PRIMARY KEY (pharmacie_id, medicament_id)
);

CREATE TABLE IF NOT EXISTS gardes (
    id SERIAL PRIMARY KEY,
    pharmacie_id INTEGER NOT NULL REFERENCES pharmacies(id),
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL CHECK (date_fin >= date_debut),
    UNIQUE (date_debut, pharmacie_id)
);

CREATE INDEX IF NOT EXISTS idx_gardes_dates ON gardes(date_debut, date_fin);
CREATE INDEX IF NOT EXISTS idx_pharmacies_nom ON pharmacies(nom);

INSERT INTO utilisateurs (nom, prenom, login, mot_de_passe, role)
VALUES
    ('Niang', 'Baba', 'admin', '$2y$10$l/W8hKxu.jkdeHZ3V56.J.7ewCmo3L6xZOyIYEtJnXfXPMT9PyMjW', 'administrateur'),
    ('Diop', 'Moussa', 'proprietaire', '$2y$10$0xyf6GnlOaGHcBtr9DObm.SlujYlRg228NIdhY0saF1w/EHjb./TO', 'proprietaire'),
    ('Ndiaye', 'Awa', 'agent', '$2y$10$NtEodvwmBPW.UpIU1bxtu.b02RRZYHfFrM0IwE3zCDwU/EnfSFI8i', 'agent')
ON CONFLICT (login) DO NOTHING;

INSERT INTO pharmacies (nom, adresse, telephone, proprietaire_id)
SELECT 'Pharmacie du Centre', 'Route de Dakar, Diamniadio', '33 000 00 00', id
FROM utilisateurs WHERE login = 'proprietaire'
ON CONFLICT (nom, adresse) DO NOTHING;

INSERT INTO agents (utilisateur_id, pharmacie_id)
SELECT u.id, p.id
FROM utilisateurs u
CROSS JOIN pharmacies p
WHERE u.login = 'agent' AND p.nom = 'Pharmacie du Centre'
ON CONFLICT (utilisateur_id) DO NOTHING;

INSERT INTO categories (libelle)
VALUES ('Antalgiques'), ('Antibiotiques'), ('Pediatrie'), ('Soins dermatologiques')
ON CONFLICT (libelle) DO NOTHING;

INSERT INTO medicaments (libelle, prix, categorie_id)
SELECT 'Paracetamol 500 mg', 1500, id FROM categories WHERE libelle = 'Antalgiques'
ON CONFLICT (libelle, categorie_id) DO NOTHING;

INSERT INTO medicaments (libelle, prix, categorie_id)
SELECT 'Amoxicilline 500 mg', 3500, id FROM categories WHERE libelle = 'Antibiotiques'
ON CONFLICT (libelle, categorie_id) DO NOTHING;

INSERT INTO medicaments (libelle, prix, categorie_id)
SELECT 'Sirop Pediatrique', 2800, id FROM categories WHERE libelle = 'Pediatrie'
ON CONFLICT (libelle, categorie_id) DO NOTHING;

INSERT INTO stocks (pharmacie_id, medicament_id, quantite)
SELECT p.id, m.id, 25
FROM pharmacies p
CROSS JOIN medicaments m
WHERE p.nom = 'Pharmacie du Centre' AND m.libelle = 'Paracetamol 500 mg'
ON CONFLICT (pharmacie_id, medicament_id) DO UPDATE SET quantite = EXCLUDED.quantite;

INSERT INTO stocks (pharmacie_id, medicament_id, quantite)
SELECT p.id, m.id, 12
FROM pharmacies p
CROSS JOIN medicaments m
WHERE p.nom = 'Pharmacie du Centre' AND m.libelle = 'Amoxicilline 500 mg'
ON CONFLICT (pharmacie_id, medicament_id) DO UPDATE SET quantite = EXCLUDED.quantite;

INSERT INTO gardes (pharmacie_id, date_debut, date_fin)
SELECT p.id, CURRENT_DATE, CURRENT_DATE + 6
FROM pharmacies p
WHERE p.nom = 'Pharmacie du Centre'
ON CONFLICT (date_debut, pharmacie_id) DO NOTHING;