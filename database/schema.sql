PRAGMA foreign_keys = ON;


CREATE TABLE roles (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE,
    descri TEXT,
    date_creation DATETIME NOT NULL DEFAULT (datetime('now'))
);
INSERT INTO roles (nom) VALUES ('utilisateur'), ('gestionnaire'), ('administrateur');

CREATE TABLE utilisateurs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_complet TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE COLLATE NOCASE,
    mot_de_passe_hache TEXT NOT NULL,
    role_id INTEGER NOT NULL,
    est_actif INTEGER NOT NULL DEFAULT 1 CHECK (est_actif IN (0,1)),
    -- NULL = adresse non vérifiée ; date = adresse vérifiée à cet instant
    date_verification_email DATETIME,
    date_creation DATETIME NOT NULL DEFAULT (datetime('now')),
    date_modification DATETIME NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT
);

CREATE TABLE jetons_reinitialisation (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER NOT NULL,
    jeton_hache TEXT NOT NULL UNIQUE,
    date_expiration DATETIME NOT NULL,
    date_utilisation DATETIME,
    date_creation DATETIME NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

-- Vérification de l'adresse e-mail (inscription et changement d'adresse).
-- email_cible conserve la nouvelle adresse jusqu'à confirmation ; l'ancienne
-- adresse reste dans utilisateurs.email tant que le jeton n'est pas utilisé.
CREATE TABLE jetons_verification_email (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER NOT NULL,
    jeton_hache TEXT NOT NULL UNIQUE,
    email_cible TEXT NOT NULL COLLATE NOCASE,
    date_expiration DATETIME NOT NULL,
    date_utilisation DATETIME,
    date_creation DATETIME NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

-- date_suppression : NULL = actif, sinon dans la corbeille
CREATE TABLE clients (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    prenom TEXT NOT NULL,
    nom TEXT NOT NULL,
    telephone TEXT,
    email TEXT COLLATE NOCASE,
    adresse TEXT,
    date_suppression DATETIME,
    date_creation DATETIME NOT NULL DEFAULT (datetime('now')),
    date_modification DATETIME NOT NULL DEFAULT (datetime('now'))
);
CREATE TABLE espece (
    id_espece INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE COLLATE NOCASE
);

CREATE TABLE race (
    id_race INTEGER PRIMARY KEY AUTOINCREMENT,
    id_espece INTEGER NOT NULL,
    nom TEXT NOT NULL COLLATE NOCASE,
    UNIQUE (id_espece, nom),
    FOREIGN KEY (id_espece) REFERENCES espece(id_espece) ON DELETE RESTRICT
);

CREATE TABLE animaux (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    client_id INTEGER NOT NULL,
    nom TEXT NOT NULL,
    id_espece INTEGER NOT NULL,
    id_race INTEGER,
    date_naissance DATE,
    sexe TEXT NOT NULL DEFAULT 'inconnu' CHECK (sexe IN ('male','femelle','inconnu')),
    poids_kg REAL CHECK (poids_kg > 0),
    notes TEXT,
    date_suppression DATETIME,
    date_creation DATETIME NOT NULL DEFAULT (datetime('now')),
    date_modification DATETIME NOT NULL DEFAULT (datetime('now')),
    UNIQUE (id, client_id),
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE RESTRICT,
    FOREIGN KEY (id_espece) REFERENCES espece(id_espece) ON DELETE RESTRICT,
    FOREIGN KEY (id_race) REFERENCES race(id_race) ON DELETE RESTRICT
);

CREATE TABLE categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE COLLATE NOCASE,
    description TEXT,
    date_creation DATETIME NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE produits (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    categorie_id INTEGER,
    nom TEXT NOT NULL,
    type TEXT NOT NULL CHECK (type IN ('produit','service')),
    description TEXT,
    prix_unitaire INTEGER NOT NULL CHECK (prix_unitaire >= 0),
    quantite_stock INTEGER CHECK (quantite_stock >= 0),
    est_actif INTEGER NOT NULL DEFAULT 1 CHECK (est_actif IN (0,1)),
    date_suppression DATETIME,
    date_creation DATETIME NOT NULL DEFAULT (datetime('now')),
    date_modification DATETIME NOT NULL DEFAULT (datetime('now')),
    CHECK ((type = 'produit' AND quantite_stock IS NOT NULL)
        OR (type = 'service' AND quantite_stock IS NULL)),
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE commandes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    client_id INTEGER NOT NULL,
    animal_id INTEGER,
    utilisateur_id INTEGER NOT NULL,
    date_commande DATETIME NOT NULL DEFAULT (datetime('now')),
    statut TEXT NOT NULL DEFAULT 'draft'
        CHECK (statut IN ('draft','validated','delivered','cancelled')),
    montant_total INTEGER NOT NULL DEFAULT 0 CHECK (montant_total >= 0),
    notes TEXT,
    date_suppression DATETIME,
    date_creation DATETIME NOT NULL DEFAULT (datetime('now')),
    date_modification DATETIME NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE RESTRICT,
    -- l'animal doit appartenir au client de la commande
    FOREIGN KEY (animal_id, client_id) REFERENCES animaux(id, client_id) ON DELETE RESTRICT,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE RESTRICT
);

CREATE TABLE lignes_commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    commande_id INTEGER NOT NULL,
    produit_id INTEGER NOT NULL,
    quantite INTEGER NOT NULL CHECK (quantite > 0),
    prix_unitaire INTEGER NOT NULL CHECK (prix_unitaire >= 0),  -- prix au moment de la vente
    total_ligne INTEGER GENERATED ALWAYS AS (quantite * prix_unitaire) STORED,
    date_creation DATETIME NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE RESTRICT
);

-- Historique des changements de statut d'une commande.
CREATE TABLE historique_statuts_commandes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    commande_id INTEGER NOT NULL,
    ancien_statut TEXT,
    nouveau_statut TEXT NOT NULL,
    utilisateur_id INTEGER,
    date_creation DATETIME NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE SET NULL
);

CREATE TABLE journaux_actions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER,
    action TEXT NOT NULL,
    entite TEXT NOT NULL,
    entite_id INTEGER,
    details TEXT,
    date_creation DATETIME NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE SET NULL
);

-- Préférences utilisateur (stockées côté serveur, liées au compte).
CREATE TABLE preferences_utilisateur (
    utilisateur_id INTEGER PRIMARY KEY,
    langue TEXT NOT NULL DEFAULT 'fr' CHECK (langue IN ('fr', 'en')),
    notifications_activees INTEGER NOT NULL DEFAULT 1 CHECK (notifications_activees IN (0, 1)),
    date_creation DATETIME NOT NULL DEFAULT (datetime('now')),
    date_modification DATETIME NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

CREATE UNIQUE INDEX uq_clients_email ON clients(email) WHERE date_suppression IS NULL;
CREATE INDEX idx_clients_nom ON clients(nom, prenom);
CREATE INDEX idx_animaux_client ON animaux(client_id);
CREATE INDEX idx_animaux_espece ON animaux(id_espece);
CREATE INDEX idx_animaux_race ON animaux(id_race);
CREATE INDEX idx_race_espece ON race(id_espece);
CREATE INDEX idx_produits_categorie ON produits(categorie_id);
CREATE INDEX idx_produits_nom ON produits(nom);
CREATE INDEX idx_commandes_client ON commandes(client_id);
CREATE INDEX idx_commandes_animal ON commandes(animal_id);
CREATE INDEX idx_commandes_date ON commandes(date_commande);
CREATE INDEX idx_commandes_statut ON commandes(statut);
CREATE INDEX idx_lignes_commande ON lignes_commande(commande_id);
CREATE INDEX idx_lignes_produit ON lignes_commande(produit_id);
CREATE INDEX idx_jetons_utilisateur ON jetons_reinitialisation(utilisateur_id);
CREATE INDEX idx_jetons_verification_utilisateur ON jetons_verification_email(utilisateur_id);
CREATE INDEX idx_historique_statuts_commande ON historique_statuts_commandes(commande_id);
CREATE INDEX idx_journal_utilisateur ON journaux_actions(utilisateur_id);