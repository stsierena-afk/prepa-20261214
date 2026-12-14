-- Schéma MySQL/MariaDB pour la coopérative de livraison à moto.
-- À exécuter dans une base vide avec UTF-8.
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS versement_minimum;
DROP TABLE IF EXISTS taux_salaire;
DROP TABLE IF EXISTS panne;
DROP TABLE IF EXISTS tournee;
DROP TABLE IF EXISTS trajet;
DROP TABLE IF EXISTS zone;
DROP TABLE IF EXISTS depot;
DROP TABLE IF EXISTS livreur;
DROP TABLE IF EXISTS moto;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE moto (
  id INT AUTO_INCREMENT PRIMARY KEY,
  immatriculation VARCHAR(30) NOT NULL UNIQUE
) ENGINE=InnoDB;
CREATE TABLE livreur (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(120) NOT NULL
) ENGINE=InnoDB;
CREATE TABLE depot (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;
CREATE TABLE zone (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;
CREATE TABLE trajet (
  id INT AUTO_INCREMENT PRIMARY KEY,
  depot_id INT NOT NULL,
  zone_id INT NOT NULL,
  distance_km DECIMAL(8,2) NOT NULL CHECK (distance_km > 0),
  UNIQUE (depot_id, zone_id),
  FOREIGN KEY (depot_id) REFERENCES depot(id),
  FOREIGN KEY (zone_id) REFERENCES zone(id)
) ENGINE=InnoDB;
CREATE TABLE tournee (
  id INT AUTO_INCREMENT PRIMARY KEY,
  moto_id INT NOT NULL,
  livreur_id INT NOT NULL,
  trajet_id INT NOT NULL,
  date_heure_debut DATETIME NOT NULL,
  date_heure_fin DATETIME NOT NULL,
  recette BIGINT NOT NULL CHECK (recette >= 0),
  carburant BIGINT NOT NULL CHECK (carburant >= 0),
  CHECK (date_heure_fin > date_heure_debut),
  INDEX idx_tournee_debut (date_heure_debut),
  INDEX idx_tournee_moto (moto_id, date_heure_debut),
  INDEX idx_tournee_livreur (livreur_id, date_heure_debut),
  FOREIGN KEY (moto_id) REFERENCES moto(id),
  FOREIGN KEY (livreur_id) REFERENCES livreur(id),
  FOREIGN KEY (trajet_id) REFERENCES trajet(id)
) ENGINE=InnoDB;
CREATE TABLE panne (
  id INT AUTO_INCREMENT PRIMARY KEY,
  moto_id INT NOT NULL,
  date_debut DATE NOT NULL,
  date_fin DATE NULL,
  CHECK (date_fin IS NULL OR date_fin >= date_debut),
  INDEX idx_panne_dates (moto_id, date_debut, date_fin),
  FOREIGN KEY (moto_id) REFERENCES moto(id)
) ENGINE=InnoDB;
CREATE TABLE taux_salaire (
  id INT AUTO_INCREMENT PRIMARY KEY,
  date_effet DATE NOT NULL,
  taux_haut DECIMAL(5,2) NOT NULL CHECK (taux_haut BETWEEN 0 AND 100),
  taux_bas DECIMAL(5,2) NOT NULL CHECK (taux_bas BETWEEN 0 AND 100),
  INDEX idx_taux_effet (date_effet, id)
) ENGINE=InnoDB;
CREATE TABLE versement_minimum (
  id INT AUTO_INCREMENT PRIMARY KEY,
  moto_id INT NOT NULL,
  date_effet DATE NOT NULL,
  montant BIGINT NOT NULL CHECK (montant >= 0),
  INDEX idx_minimum_effet (moto_id, date_effet, id),
  FOREIGN KEY (moto_id) REFERENCES moto(id)
) ENGINE=InnoDB;
