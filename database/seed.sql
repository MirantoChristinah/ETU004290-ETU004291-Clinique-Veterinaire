-- Données de test pour le module catégories et produits
-- Exécuté après le schéma par init-db.php (si le fichier n'est pas vide).

-- 1. Catégories (permettent de tester le CRUD catégories)
INSERT INTO categories (nom, description) VALUES
  ('Chirurgie', 'Équipements et produits pour la chirurgie'),
  ('Dentaire', 'Produits et matériel dentaire'),
  ('Vaccination', 'Vaccins et produits de prévention');

-- 2. Produits et services (testent le CRUD produits/services)
-- Produits avec stock
INSERT INTO produits (categorie_id, nom, type, description, prix_unitaire, quantite_stock, est_actif, date_creation, date_modification) VALUES
  (1, 'Sutures absorbables', 'produit', 'Sutures absorbables de 50cm', 1500, 120, 1, datetime('now'), datetime('now')),
  (1, 'Gants chirurgicaux', 'produit', 'Gants stériles taille M', 800, 200, 1, datetime('now'), datetime('now')),
  (2, 'Brosse à dents électrique', 'service', 'Brosse à dents avec minuteur', 2500, NULL, 1, datetime('now'), datetime('now')),
  (2, 'Détartrage ultrasons', 'service', 'Appareil de détartrage pour cabinet', 18000, NULL, 1, datetime('now'), datetime('now'));

-- Services sans stock (quantite_stock NULL)
-- Produit de démonstration avec low stock
INSERT INTO produits (categorie_id, nom, type, description, prix_unitaire, quantite_stock, est_actif, date_creation, date_modification) VALUES
  (3, 'Vaccin chat', 'produit', 'Vaccin de base pour chat', 350, 50, 1, datetime('now'), datetime('now')),
  (3, 'Vaccin chien', 'produit', 'Vaccin de base pour chien', 420, 30, 1, datetime('now'), datetime('now'));

-- 3. Utilisateurs de test
-- Mot de passe "MotDePasse123!" hashed via password_hash()
-- Admin
INSERT INTO utilisateurs (nom_complet, email, mot_de_passe_hache, role_id, est_actif, date_creation, date_modification) VALUES
  ('Administrateur Teste', 'admin@test.clinic', '$2y$10$N.zQ7x.Fl8yHongHdPpPauYZo3.QlRz6iHajq6wGQ3Bx8R8I.xuC2', 3, 1, datetime('now'), datetime('now'));
-- Utilisateur regular
INSERT INTO utilisateurs (nom_complet, email, mot_de_passe_hache, role_id, est_actif, date_creation, date_modification) VALUES
  ('Client Teste', 'user@test.clinic', '$2y$10$N.zQ7x.Fl8yHongHdPpPauYZo3.QlRz6iHajq6wGQ3Bx8R8I.xuC2', 1, 1, datetime('now'), datetime('now'));

-- 4. Quelques entrées de journal (optionnel, test du journaliser)
-- Ces entrées simulent ce que les contrôleurs existants auraient journalisés
INSERT INTO journaux_actions (utilisateur_id, action, entite, entite_id, details) VALUES
  (1, 'connexion', 'utilisateurs', 1, 'Connexion administrateur'),
  (1, 'connexion', 'utilisateurs', 1, 'Connexion administrateur'),
  (2, 'connexion', 'utilisateurs', 2, 'Connexion utilisateur'),
  (1, 'création catégorie', 'categories', 1, 'Création de la catégorie Chirurgie'),
  (1, 'création produit', 'produits', 1, 'Création de Sutures absorbables');