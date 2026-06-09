-- ============================================================
--  AGENCE IMMOBILIÈRE — Script de création de la base de données
--  Version 1.0
-- ============================================================

CREATE DATABASE IF NOT EXISTS agence_immo
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE agence_immo;

-- ------------------------------------------------------------
--  TABLE : administrateur
-- ------------------------------------------------------------
CREATE TABLE administrateur (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email        VARCHAR(150)  NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255)  NOT NULL,
    date_creation DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Compte admin par défaut — mot de passe : Admin1234!
-- (hashé avec password_hash en PHP, bcrypt)
INSERT INTO administrateur (email, mot_de_passe)
VALUES (
    'admin@agence-immo.ci',
    '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
);

-- ------------------------------------------------------------
--  TABLE : bien
-- ------------------------------------------------------------
CREATE TABLE bien (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titre             VARCHAR(200)  NOT NULL,
    description       TEXT          NOT NULL,
    type_bien         VARCHAR(100)  NOT NULL,
    localisation      VARCHAR(150)  NOT NULL,
    prix              DECIMAL(15,2) NOT NULL,
    statut            ENUM('disponible','vendu','loue') NOT NULL DEFAULT 'disponible',
    date_creation     DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_modification DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  TABLE : photo
-- ------------------------------------------------------------
CREATE TABLE photo (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    bien_id       INT UNSIGNED NOT NULL,
    chemin_fichier VARCHAR(255) NOT NULL,
    ordre         INT UNSIGNED NOT NULL DEFAULT 1,
    CONSTRAINT fk_photo_bien
        FOREIGN KEY (bien_id) REFERENCES bien(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  TABLE : commentaire
-- ------------------------------------------------------------
CREATE TABLE commentaire (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    bien_id         INT UNSIGNED NOT NULL,
    nom_visiteur    VARCHAR(100) NOT NULL,
    message         TEXT         NOT NULL,
    date_soumission DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut          ENUM('en_attente','approuve','masque') NOT NULL DEFAULT 'en_attente',
    CONSTRAINT fk_commentaire_bien
        FOREIGN KEY (bien_id) REFERENCES bien(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  TABLE : message_contact
-- ------------------------------------------------------------
CREATE TABLE message_contact (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom_expediteur   VARCHAR(100) NOT NULL,
    email_expediteur VARCHAR(150) NOT NULL,
    message          TEXT         NOT NULL,
    date_envoi       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut           ENUM('non_lu','lu') NOT NULL DEFAULT 'non_lu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  TABLE : reservation_visite
-- ------------------------------------------------------------
CREATE TABLE reservation_visite (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    bien_id        INT UNSIGNED NOT NULL,
    nom            VARCHAR(120) NOT NULL,
    email          VARCHAR(180) NOT NULL,
    telephone      VARCHAR(30) NOT NULL,
    date_visite    DATE NOT NULL,
    message        TEXT NULL,
    statut         ENUM('en_attente','confirmee','annulee') NOT NULL DEFAULT 'en_attente',
    date_creation  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_reservation_bien
        FOREIGN KEY (bien_id) REFERENCES bien(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  FIN DU SCRIPT
-- ============================================================
