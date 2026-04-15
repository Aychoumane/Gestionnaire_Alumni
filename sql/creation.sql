-- =========================
-- BASE DE DONNÉES
-- =========================
CREATE DATABASE IF NOT EXISTS alumni_db;
USE alumni_db;

-- =========================
-- TABLE UFR
-- =========================
CREATE TABLE UFR (
    id_ufr INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    universite VARCHAR(150) NOT NULL,
    ville VARCHAR(100) NOT NULL
);

-- =========================
-- TABLE DEPARTEMENT
-- =========================
CREATE TABLE DEPARTEMENT (
    id_dept INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    id_ufr INT NOT NULL,
    FOREIGN KEY (id_ufr) REFERENCES UFR(id_ufr)
);

-- =========================
-- TABLE FORMATION
-- =========================
CREATE TABLE FORMATION (
    id_form INT AUTO_INCREMENT PRIMARY KEY,
    intitule VARCHAR(150) NOT NULL,
    niveau ENUM('Licence', 'Master', 'Licence Pro') NOT NULL,
    id_dept INT NOT NULL,
    FOREIGN KEY (id_dept) REFERENCES DEPARTEMENT(id_dept)
);

-- =========================
-- TABLE ALUMNI
-- =========================
CREATE TABLE ALUMNI (
    id_alumni INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(80) NOT NULL,
    prenom VARCHAR(80) NOT NULL,
    date_naissance DATE,
    promo YEAR NOT NULL,
    email VARCHAR(150) UNIQUE,
    linkedin_url VARCHAR(300),
    id_formation INT NOT NULL,
    FOREIGN KEY (id_formation) REFERENCES FORMATION(id_form),
    CHECK (promo BETWEEN 2000 AND 2030)
);

-- =========================
-- TABLE LOCALISATION
-- =========================
CREATE TABLE LOCALISATION (
    id_loc INT AUTO_INCREMENT PRIMARY KEY,
    ville VARCHAR(100) NOT NULL,
    pays VARCHAR(100) NOT NULL,
    region VARCHAR(100)
);

-- =========================
-- TABLE EXPERIENCE_PRO
-- =========================
CREATE TABLE EXPERIENCE_PRO (
    id_exp INT AUTO_INCREMENT PRIMARY KEY,
    entreprise VARCHAR(150) NOT NULL,
    poste VARCHAR(150) NOT NULL,
    secteur VARCHAR(100),
    grade ENUM('Cadre', 'Non-cadre') NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE,
    id_alumni INT NOT NULL,
    id_loc INT,
    FOREIGN KEY (id_alumni) REFERENCES ALUMNI(id_alumni),
    FOREIGN KEY (id_loc) REFERENCES LOCALISATION(id_loc),
    CHECK (date_fin IS NULL OR date_fin >= date_debut)
);

-- =========================
-- TABLE EVENEMENT
-- =========================
CREATE TABLE EVENEMENT (
    id_evt INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    date_evt DATE NOT NULL,
    type VARCHAR(100),
    description TEXT,
    capacite INT,
    id_ufr INT NOT NULL,
    FOREIGN KEY (id_ufr) REFERENCES UFR(id_ufr)
);

-- =========================
-- TABLE PARTICIPATION
-- =========================
CREATE TABLE PARTICIPATION (
    id_alumni INT,
    id_evt INT,
    date_inscription DATE,
    presence_effective BOOLEAN,
    PRIMARY KEY (id_alumni, id_evt),
    FOREIGN KEY (id_alumni) REFERENCES ALUMNI(id_alumni),
    FOREIGN KEY (id_evt) REFERENCES EVENEMENT(id_evt)
);

-- ===========
--    INDEX 
-- ===========
CREATE INDEX idx_alumni_promo ON ALUMNI(promo);
CREATE INDEX idx_exp_alumni ON EXPERIENCE_PRO(id_alumni);