
-- Données de test pour le module catégories et produits
-- Exécuté après le schéma par init-db.php (si le fichier n'est pas vide).
PRAGMA foreign_keys = ON;

-- Utilisateurs (rôles déjà insérés par schema.sql : 1=utilisateur, 2=gestionnaire, 3=administrateur)
INSERT INTO utilisateurs (id, nom_complet, email, mot_de_passe_hache, role_id, est_actif, date_creation, date_modification) VALUES
	(1, 'Admin VetCare',      'admin@vetcare.test',       '$2y$12$wXQuygC9gQV931S/QVwffOXFGBkGu8jQ2b2BOuhv3vsQyJFIvWcbO', 3, 1, datetime('now','-30 days'), datetime('now','-30 days')),
	(2, 'Miora Gestionnaire', 'gestion@vetcare.test',     '$2y$12$wXQuygC9gQV931S/QVwffOXFGBkGu8jQ2b2BOuhv3vsQyJFIvWcbO', 2, 1, datetime('now','-20 days'), datetime('now','-20 days')),
	(3, 'Jean Utilisateur',   'utilisateur@vetcare.test', '$2y$12$wXQuygC9gQV931S/QVwffOXFGBkGu8jQ2b2BOuhv3vsQyJFIvWcbO', 1, 1, datetime('now','-10 days'), datetime('now','-10 days'));

-- Catégories
INSERT INTO categories (id, nom, description, date_creation) VALUES
	(1, 'Médicaments',      'Traitements et médicaments vétérinaires', datetime('now','-25 days')),
	(2, 'Alimentation',     'Nourriture et compléments pour animaux',  datetime('now','-25 days')),
	(3, 'Hygiène & soins',  'Produits d''hygiène et de soin',          datetime('now','-25 days')),
	(4, 'Services',         'Prestations vétérinaires',                datetime('now','-25 days'));

-- Produits / services
INSERT INTO produits (id, categorie_id, nom, type, description, prix_unitaire, quantite_stock, est_actif, date_suppression, date_creation, date_modification) VALUES
	(1, 1, 'Antiparasitaire chien',      'produit', 'Traitement antiparasitaire pour chien (1 pipette).', 15000, 12, 1, NULL, datetime('now','-20 days'), datetime('now','-20 days')),
	(2, 1, 'Vermifuge chat',             'produit', 'Vermifuge oral pour chat.',                          8000,  3,  1, NULL, datetime('now','-20 days'), datetime('now','-20 days')),
	(3, 2, 'Croquettes chien 2kg',       'produit', 'Croquettes premium pour chien adulte.',              25000, 20, 1, NULL, datetime('now','-20 days'), datetime('now','-20 days')),
	(4, 2, 'Pâtée chat 400g',            'produit', 'Boîte de pâtée pour chat.',                           5000,  4,  1, NULL, datetime('now','-20 days'), datetime('now','-20 days')),
	(5, 3, 'Shampoing doux animal',      'produit', 'Shampoing doux pour chiens et chats.',               12000, 8,  1, NULL, datetime('now','-20 days'), datetime('now','-20 days')),
	(6, 4, 'Consultation générale',      'service', 'Examen clinique général.',                           35000, NULL, 1, NULL, datetime('now','-20 days'), datetime('now','-20 days')),
	(7, 4, 'Vaccination',                'service', 'Vaccination (hors prix du vaccin).',                 20000, NULL, 1, NULL, datetime('now','-20 days'), datetime('now','-20 days')),
	(8, 1, 'Antibiotique (ancienne réf.)','produit', 'Produit inactif pour test.',                        10000, 0,  0, NULL, datetime('now','-60 days'), datetime('now','-60 days'));

-- Clients
INSERT INTO clients (id, prenom, nom, telephone, email, adresse, date_suppression, date_creation, date_modification) VALUES
	(1, 'Rasoa',  'Rakoto',     '034 12 345 67', 'rasoa.rakoto@example.com',  'Lot II A 12, Antananarivo', NULL,                 datetime('now','-15 days'), datetime('now','-15 days')),
	(2, 'Hery',   'Andrianina', '033 98 765 43', 'hery.andrianina@example.com','Ambatonakanga, Antananarivo', NULL,               datetime('now','-12 days'), datetime('now','-12 days')),
	(3, 'Mialy',  'Rabe',       '032 11 222 33', 'mialy.rabe@example.com',    'Analakely, Antananarivo',    NULL,                 datetime('now','-9 days'),  datetime('now','-9 days')),
	(4, 'Tiana',  'Randria',    '034 55 666 77', 'tiana.randria@example.com', 'Ambohijatovo, Antananarivo', datetime('now','-1 day'), datetime('now','-8 days'),  datetime('now','-1 day'));

-- Espèces et races (tables de référence pour les listes déroulantes)
INSERT INTO espece (id_espece, nom) VALUES
	(1, 'Chien'),
	(2, 'Chat'),
	(3, 'Oiseau'),
	(4, 'Lapin'),
	(5, 'Rongeur'),
	(6, 'Reptile');

INSERT INTO race (id_race, id_espece, nom) VALUES
	(1,  1, 'Labrador'),
	(2,  2, 'Européen'),
	(3,  1, 'Berger allemand'),
	(4,  2, 'Persan'),
	(5,  3, 'Perruche'),
	(6,  1, 'Berger malinois'),
	(7,  1, 'Golden retriever'),
	(8,  1, 'Beagle'),
	(9,  1, 'Caniche'),
	(10, 1, 'Yorkshire'),
	(11, 1, 'Husky'),
	(12, 1, 'Rottweiler'),
	(13, 1, 'Croisé'),
	(14, 2, 'Siamois'),
	(15, 2, 'Maine coon'),
	(16, 2, 'Bengal'),
	(17, 2, 'Chartreux'),
	(18, 2, 'Sacré de Birmanie'),
	(19, 2, 'Croisé'),
	(20, 3, 'Canari'),
	(21, 3, 'Perroquet'),
	(22, 3, 'Cockatiel'),
	(23, 4, 'Lapin nain'),
	(24, 4, 'Bélier'),
	(25, 4, 'Angora'),
	(26, 5, 'Hamster'),
	(27, 5, 'Cobaye'),
	(28, 5, 'Souris'),
	(29, 5, 'Rat'),
	(30, 6, 'Tortue'),
	(31, 6, 'Gecko'),
	(32, 6, 'Serpent');

-- Animaux
INSERT INTO animaux (id, client_id, nom, id_espece, id_race, date_naissance, sexe, poids_kg, notes, date_suppression, date_creation, date_modification) VALUES
	(1, 1, 'Fido', 1, 1, '2021-03-10', 'male',    24.5, 'Très sociable.',            NULL,                      datetime('now','-14 days'), datetime('now','-14 days')),
	(2, 1, 'Mimi', 2, 2, '2022-07-01', 'femelle',  4.2, 'Sensibles aux puces.',      NULL,                      datetime('now','-14 days'), datetime('now','-14 days')),
	(3, 2, 'Rex',  1, 3, '2020-11-20', 'male',    31.0, 'Contrôle annuel.',          NULL,                      datetime('now','-11 days'), datetime('now','-11 days')),
	(4, 3, 'Nala', 2, 4, '2023-02-14', 'femelle',  3.6, NULL,                        NULL,                      datetime('now','-8 days'),  datetime('now','-8 days')),
	(5, 3, 'Kiki', 3, 5, '2024-01-05', 'inconnu',  0.1, 'Ancien patient (supprimé).',datetime('now','-2 days'), datetime('now','-7 days'),  datetime('now','-2 days'));

-- Commandes
INSERT INTO commandes (id, client_id, animal_id, utilisateur_id, date_commande, statut, montant_total, notes, date_suppression, date_creation, date_modification) VALUES
	(1, 1, 1, 2, datetime('now'),             'validated', 65000, 'Consultation + antiparasitaire.', NULL,                 datetime('now'),             datetime('now')),
	(2, 2, 3, 2, datetime('now','-1 day'),    'draft',      8000, 'Vermifuge à récupérer.',          NULL,                 datetime('now','-1 day'),    datetime('now','-1 day')),
	(3, 3, 4, 1, datetime('now','-3 days'),   'delivered', 47000, 'Toilettage et alimentation.',     NULL,                 datetime('now','-3 days'),   datetime('now','-3 days')),
	(4, 1, 2, 2, datetime('now','-10 days'),  'cancelled', 10000, 'Commande annulée par le client.', NULL,                 datetime('now','-10 days'),  datetime('now','-10 days')),
	(5, 2, NULL, 1, datetime('now','-5 days'),'validated', 35000, 'Commande sans animal (supprimée).', datetime('now','-1 day'), datetime('now','-5 days'), datetime('now','-1 day'));

-- Lignes de commande
INSERT INTO lignes_commande (id, commande_id, produit_id, quantite, prix_unitaire, date_creation) VALUES
	(1, 1, 1, 1, 15000, datetime('now')),
	(2, 1, 3, 2, 25000, datetime('now')),
	(3, 2, 2, 1,  8000, datetime('now','-1 day')),
	(4, 3, 5, 1, 12000, datetime('now','-3 days')),
	(5, 3, 6, 1, 35000, datetime('now','-3 days')),
	(6, 4, 4, 2,  5000, datetime('now','-10 days')),
	(7, 5, 6, 1, 35000, datetime('now','-5 days'));

-- Historique des statuts (exemples)
INSERT INTO historique_statuts_commandes (commande_id, ancien_statut, nouveau_statut, utilisateur_id, date_creation) VALUES
	(1, NULL,      'draft',     2, datetime('now','-2 days')),
	(1, 'draft',   'validated', 2, datetime('now','-1 day')),
	(2, NULL,      'draft',     2, datetime('now','-1 day')),
	(3, NULL,      'draft',     1, datetime('now','-4 days')),
	(3, 'draft',   'validated', 1, datetime('now','-3 days')),
	(3, 'validated','delivered',1, datetime('now','-3 days')),
	(4, NULL,      'draft',     2, datetime('now','-10 days')),
	(4, 'draft',   'cancelled', 2, datetime('now','-10 days')),
	(5, NULL,      'draft',     1, datetime('now','-5 days')),
	(5, 'draft',   'validated', 1, datetime('now','-4 days'));

-- Journal d'actions (exemples)
INSERT INTO journaux_actions (id, utilisateur_id, action, entite, entite_id, details, date_creation) VALUES
	(1, 1, 'connexion',     'utilisateurs', 1, 'Connexion administrateur.',            datetime('now','-2 hours')),
	(2, 2, 'creation',      'client',       1, 'Création du client Rasoa Rakoto.',     datetime('now','-15 days')),
	(3, 2, 'creation',      'commande',     1, 'Création de la commande #1.',          datetime('now')),
	(4, 2, 'modification',  'commande',     2, 'Mise à jour de la commande #2.',       datetime('now','-1 day')),
	(5, 1, 'mise_en_corbeille', 'commande', 5, 'Commande #5 mise en corbeille.',       datetime('now','-1 day'));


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
-- Mot de passe "Admin1234!" hashed via password_hash()
-- Admin
INSERT INTO utilisateurs (nom_complet, email, mot_de_passe_hache, role_id, est_actif, date_creation, date_modification) VALUES
  ('Administrateur Teste', 'admin@test.clinic', '$2y$12$wXQuygC9gQV931S/QVwffOXFGBkGu8jQ2b2BOuhv3vsQyJFIvWcbO', 3, 1, datetime('now'), datetime('now'));
-- Utilisateur regular
INSERT INTO utilisateurs (nom_complet, email, mot_de_passe_hache, role_id, est_actif, date_creation, date_modification) VALUES
  ('Client Teste', 'user@test.clinic', '$2y$12$wXQuygC9gQV931S/QVwffOXFGBkGu8jQ2b2BOuhv3vsQyJFIvWcbO', 1, 1, datetime('now'), datetime('now'));

-- Les comptes de démonstration ont une adresse e-mail considérée comme vérifiée.
UPDATE utilisateurs SET date_verification_email = datetime('now');

-- 4. Quelques entrées de journal (optionnel, test du journaliser)
-- Ces entrées simulent ce que les contrôleurs existants auraient journalisés
INSERT INTO journaux_actions (utilisateur_id, action, entite, entite_id, details) VALUES
  (1, 'connexion', 'utilisateurs', 1, 'Connexion administrateur'),
  (1, 'connexion', 'utilisateurs', 1, 'Connexion administrateur'),
  (2, 'connexion', 'utilisateurs', 2, 'Connexion utilisateur'),
  (1, 'création catégorie', 'categories', 1, 'Création de la catégorie Chirurgie'),
  (1, 'création produit', 'produits', 1, 'Création de Sutures absorbables');

-- Données de démonstration de la clinique vétérinaire.
-- Mot de passe pour tous les comptes de test : Test1234!

