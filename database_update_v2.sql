-- ============================================
-- MISE A JOUR BASE DE DONNEES V2
-- Ajout du rôle patient et nouvelles fonctionnalités
-- ============================================

USE labo_medical;

-- ============================================
-- 1. MODIFIER LA TABLE utilisateurs pour ajouter le rôle patient
-- ============================================
ALTER TABLE utilisateurs 
MODIFY COLUMN role ENUM('administrateur', 'receptionniste', 'technicien', 'patient') NOT NULL;

-- ============================================
-- 2. Ajouter la colonne patient_id pour lier utilisateur patient à sa fiche patient
-- ============================================
ALTER TABLE utilisateurs 
ADD COLUMN patient_id INT NULL AFTER role,
ADD FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE SET NULL;

-- ============================================
-- 3. Modifier la table notifications pour améliorer le système
-- ============================================
ALTER TABLE notifications 
ADD COLUMN lien VARCHAR(255) NULL AFTER type,
ADD COLUMN reference_id INT NULL AFTER lien,
ADD COLUMN reference_type VARCHAR(50) NULL AFTER reference_id;

-- ============================================
-- 4. Créer un patient utilisateur de test
-- ============================================
-- Mot de passe: password
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, role, statut, patient_id)
SELECT 'Dubois', 'Sophie', 'patient@labo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0633333333', 'patient', 'actif', 1
WHERE NOT EXISTS (SELECT 1 FROM utilisateurs WHERE email = 'patient@labo.com');

-- ============================================
-- INDEX SUPPLEMENTAIRES
-- ============================================
CREATE INDEX IF NOT EXISTS idx_notifications_reference ON notifications(reference_type, reference_id);
CREATE INDEX IF NOT EXISTS idx_utilisateurs_patient ON utilisateurs(patient_id);



-- GPT code généré 

-- ============================================
-- MISE A JOUR BASE DE DONNEES V2 (CORRIGÉE)
-- ============================================

USE labo_medical;

-- ============================================
-- 1. MODIFIER LE ROLE (OK)
-- ============================================
ALTER TABLE utilisateurs 
MODIFY COLUMN role ENUM('administrateur', 'receptionniste', 'technicien', 'patient') NOT NULL;

-- ============================================
-- 2. AJOUT patient_id (SÉCURISÉ)
-- ============================================

-- Ajouter la colonne seulement si elle n'existe pas
ALTER TABLE utilisateurs 
ADD COLUMN IF NOT EXISTS patient_id INT NULL AFTER role;

-- Ajouter la clé étrangère seulement si elle n'existe pas
SET @fk_exists = (
    SELECT COUNT(*) 
    FROM information_schema.KEY_COLUMN_USAGE 
    WHERE TABLE_NAME = 'utilisateurs' 
    AND COLUMN_NAME = 'patient_id' 
    AND REFERENCED_TABLE_NAME = 'patients'
);

SET @sql = IF(@fk_exists = 0,
    'ALTER TABLE utilisateurs ADD FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE SET NULL;',
    'SELECT "Foreign key already exists";'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ============================================
-- 3. MODIFIER notifications (SÉCURISÉ)
-- ============================================

ALTER TABLE notifications 
ADD COLUMN IF NOT EXISTS lien VARCHAR(255) NULL AFTER type,
ADD COLUMN IF NOT EXISTS reference_id INT NULL AFTER lien,
ADD COLUMN IF NOT EXISTS reference_type VARCHAR(50) NULL AFTER reference_id;

-- ============================================
-- 4. PATIENT TEST (OK)
-- ============================================

INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, role, statut, patient_id)
SELECT 'Dubois', 'Sophie', 'patient@labo.com',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
'0633333333', 'patient', 'actif', 1
WHERE NOT EXISTS (
    SELECT 1 FROM utilisateurs WHERE email = 'patient@labo.com'
);

-- ============================================
-- 5. INDEX (VERSION COMPATIBLE)
-- ============================================

-- Notifications index
SET @index1 = (
    SELECT COUNT(*) FROM information_schema.STATISTICS 
    WHERE table_name = 'notifications' 
    AND index_name = 'idx_notifications_reference'
);

SET @sql1 = IF(@index1 = 0,
    'CREATE INDEX idx_notifications_reference ON notifications(reference_type, reference_id);',
    'SELECT "Index notifications already exists";'
);

PREPARE stmt1 FROM @sql1;
EXECUTE stmt1;
DEALLOCATE PREPARE stmt1;

-- Utilisateurs index
SET @index2 = (
    SELECT COUNT(*) FROM information_schema.STATISTICS 
    WHERE table_name = 'utilisateurs' 
    AND index_name = 'idx_utilisateurs_patient'
);

SET @sql2 = IF(@index2 = 0,
    'CREATE INDEX idx_utilisateurs_patient ON utilisateurs(patient_id);',
    'SELECT "Index utilisateurs already exists";'
);

PREPARE stmt2 FROM @sql2;
EXECUTE stmt2;
DEALLOCATE PREPARE stmt2;

--corriger a nouveau 

-- ============================================
-- 2. AJOUT patient_id (COMPATIBLE TOUTES VERSIONS)
-- ============================================

-- Vérifier si la colonne existe
SET @col_exists = (
    SELECT COUNT(*) 
    FROM information_schema.COLUMNS 
    WHERE TABLE_NAME = 'utilisateurs' 
    AND COLUMN_NAME = 'patient_id'
);

SET @sql = IF(@col_exists = 0,
    'ALTER TABLE utilisateurs ADD COLUMN patient_id INT NULL AFTER role;',
    'SELECT "Colonne patient_id existe déjà";'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Vérifier si la clé étrangère existe
SET @fk_exists = (
    SELECT COUNT(*) 
    FROM information_schema.KEY_COLUMN_USAGE 
    WHERE TABLE_NAME = 'utilisateurs' 
    AND COLUMN_NAME = 'patient_id' 
    AND REFERENCED_TABLE_NAME = 'patients'
);

SET @sql2 = IF(@fk_exists = 0,
    'ALTER TABLE utilisateurs ADD FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE SET NULL;',
    'SELECT "Clé étrangère déjà existante";'
);

PREPARE stmt2 FROM @sql2;
EXECUTE stmt2;
DEALLOCATE PREPARE stmt2;