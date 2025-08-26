-- Création de la base de données
DROP DATABASE IF EXISTS gestion_loyer;
CREATE DATABASE gestion_loyer CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestion_loyer;

-- Table des administrateurs
CREATE TABLE administrateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(100) NOT NULL, -- Changé de password_hash à mot_de_passe
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table des propriétaires
CREATE TABLE proprietaires (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    mot_de_passe VARCHAR(100) NOT NULL, -- Changé de password_hash à mot_de_passe
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB;

-- Table des immeubles
CREATE TABLE immeubles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    adresse TEXT NOT NULL,
    ville VARCHAR(100) NOT NULL,
    code_postal VARCHAR(10) NOT NULL,
    nombre_etages INT NOT NULL CHECK (nombre_etages BETWEEN 1 AND 4),
    proprietaire_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (proprietaire_id) REFERENCES proprietaires(id) ON DELETE CASCADE,
    INDEX idx_proprietaire (proprietaire_id)
) ENGINE=InnoDB;

-- Table des appartements
CREATE TABLE appartements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(20) NOT NULL,
    etage INT NOT NULL CHECK (etage BETWEEN 0 AND 4),
    superficie DECIMAL(10,2),
    loyer_mensuel DECIMAL(10,2) NOT NULL,
    charges DECIMAL(10,2) DEFAULT 0,
    immeuble_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (immeuble_id) REFERENCES immeubles(id) ON DELETE CASCADE,
    UNIQUE KEY uk_appartement_immeuble (numero, immeuble_id),
    INDEX idx_immeuble (immeuble_id)
) ENGINE=InnoDB;

-- Table des locataires
CREATE TABLE locataires (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    mot_de_passe VARCHAR(100) NOT NULL, -- Changé de password_hash à mot_de_passe
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,
    INDEX idx_email (email)
) ENGINE=InnoDB;

-- Table de liaison entre locataires et appartements
CREATE TABLE locations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    locataire_id INT NOT NULL,
    appartement_id INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE,
    loyer_mensuel DECIMAL(10,2) NOT NULL,
    charges_mensuelles DECIMAL(10,2) DEFAULT 0,
    actif BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (locataire_id) REFERENCES locataires(id) ON DELETE CASCADE,
    FOREIGN KEY (appartement_id) REFERENCES appartements(id) ON DELETE CASCADE,
    INDEX idx_locataire (locataire_id),
    INDEX idx_appartement (appartement_id),
    INDEX idx_actif (actif)
) ENGINE=InnoDB;

-- Table des paiements
CREATE TABLE paiements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    location_id INT NOT NULL,
    montant DECIMAL(10,2) NOT NULL,
    date_paiement DATETIME NOT NULL,
    mois_couvert VARCHAR(20) NOT NULL, -- Format: "MM/YYYY"
    methode_paiement ENUM('carte', 'virement', 'espece', 'mobile') NOT NULL,
    reference_paiement VARCHAR(100),
    statut ENUM('complet', 'partiel', 'en_attente', 'rembourse') DEFAULT 'complet',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (location_id) REFERENCES locations(id) ON DELETE CASCADE,
    INDEX idx_location (location_id),
    INDEX idx_mois_couvert (mois_couvert),
    INDEX idx_statut (statut)
) ENGINE=InnoDB;

-- Table des reçus
CREATE TABLE recus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paiement_id INT NOT NULL,
    numero_recu VARCHAR(50) UNIQUE NOT NULL,
    date_emission DATETIME NOT NULL,
    chemin_fichier VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (paiement_id) REFERENCES paiements(id) ON DELETE CASCADE,
    INDEX idx_paiement (paiement_id)
) ENGINE=InnoDB;

-- Table des retards de paiement
CREATE TABLE retards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    location_id INT NOT NULL,
    mois_concerne VARCHAR(20) NOT NULL, -- Format: "MM/YYYY" (corrigé l'accent)
    montant_du DECIMAL(10,2) NOT NULL,
    jours_retard INT NOT NULL,
    penalite DECIMAL(10,2) DEFAULT 0,
    regle BOOLEAN DEFAULT FALSE,
    date_reglement DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (location_id) REFERENCES locations(id) ON DELETE CASCADE,
    INDEX idx_location (location_id),
    INDEX idx_mois (mois_concerne),
    INDEX idx_regle (regle)
) ENGINE=InnoDB;

-- Table des remises exceptionnelles
CREATE TABLE remises (
    id INT AUTO_INCREMENT PRIMARY KEY,
    location_id INT NOT NULL,
    mois_concerne VARCHAR(20) NOT NULL, -- Format: "MM/YYYY" (corrigé l'accent)
    montant_remise DECIMAL(10,2) NOT NULL,
    raison TEXT NOT NULL,
    created_by INT NOT NULL, -- ID du propriétaire ou admin qui a fait la remise
    user_type ENUM('proprietaire', 'admin') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (location_id) REFERENCES locations(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table des notifications
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    user_type ENUM('locataire', 'proprietaire', 'admin') NOT NULL,
    titre VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    lien VARCHAR(255),
    lue BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user (user_id, user_type),
    INDEX idx_lue (lue)
) ENGINE=InnoDB;

-- Table des logs d'activité
CREATE TABLE logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    user_type ENUM('locataire', 'proprietaire', 'admin', 'system') NOT NULL,
    action VARCHAR(255) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user (user_id, user_type),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB;

-- Insertion d'un administrateur par défaut
INSERT INTO administrateurs (nom, prenom, email, mot_de_passe) 
VALUES (
  'Fils', 
  'Bargo', 
  'bargo.bachelorita@gmail.com', 
  'fils123'
);

-- 3 propriétaires
INSERT INTO proprietaires (nom, prenom, email, telephone, mot_de_passe) VALUES
('Bandaogo', 'Fatima Zahara', 'bandaogofatimazahara@gmail.com', '0500849065', 'fatima123'),
('Ouattara', 'Moussa', 'moussa.ouattara@gmail.com', '0700112233', 'moussa123'),
('Kouassi', 'Awa', 'awa.kouassi@gmail.com', '0600223344', 'awa123');

-- 3 locataires
INSERT INTO locataires (nom, prenom, email, telephone, mot_de_passe) VALUES
('Yao', 'Yves Anicet', 'yaoyvesanicet@gmail.com', '0504030201', 'yves123'),
('Traoré', 'Salimata', 'salimata.traore@gmail.com', '0700556677', 'salimata123'),
('Diallo', 'Mamadou', 'mamadou.diallo@gmail.com', '0600667788', 'mamadou123');

-- 3 immeubles pour Fatima (proprietaire_id = 1), tous à 4 étages
INSERT INTO immeubles (nom, adresse, ville, code_postal, nombre_etages, proprietaire_id) VALUES
('Immeuble FPI', 'Rue des propriétaires, Quartier Cocody', 'Abidjan', '22501', 4, 1),
('Résidence Azur', 'Avenue des Palmiers, Zone 4', 'Abidjan', '22502', 4, 1),
('Tour Ébène', 'Boulevard de la République', 'Abidjan', '22503', 4, 1);

-- 3 appartements par immeuble, sur 4 étages (étages 0 à 3)
INSERT INTO appartements (numero, etage, superficie, loyer_mensuel, charges, immeuble_id) VALUES
-- Immeuble FPI (id=1)
('A1', 0, 45.00, 150000, 10000, 1),
('A2', 1, 60.00, 180000, 12000, 1),
('A3', 2, 80.00, 220000, 15000, 1),
('A4', 3, 90.00, 250000, 18000, 1),
-- Résidence Azur (id=2)
('B1', 0, 40.00, 120000, 8000, 2),
('B2', 1, 55.00, 160000, 10000, 2),
('B3', 2, 70.00, 200000, 12000, 2),
('B4', 3, 85.00, 230000, 16000, 2),
-- Tour Ébène (id=3)
('C1', 0, 50.00, 140000, 9000, 3),
('C2', 1, 65.00, 170000, 11000, 3),
('C3', 2, 75.00, 210000, 13000, 3),
('C4', 3, 95.00, 260000, 19000, 3);

-- Locations
INSERT INTO locations (locataire_id, appartement_id, date_debut, loyer_mensuel, charges_mensuelles, actif) VALUES
(1, 1, '2024-01-01', 150000, 10000, TRUE), -- Yves Anicet dans A1 (Immeuble FPI)
(2, 2, '2024-02-01', 180000, 12000, TRUE), -- Salimata dans A2 (Immeuble FPI)
(3, 5, '2024-03-01', 120000, 8000, TRUE);  -- Mamadou dans B1 (Résidence Azur)