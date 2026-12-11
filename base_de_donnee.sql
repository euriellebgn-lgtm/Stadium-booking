create database base_de_donnee ;
CREATE TABLE utilisateur (
    id_utilisateur INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'CLIENT',
    date_creation TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_utilisateur_role CHECK (role IN ('CLIENT', 'MANAGER', 'ADMIN'))
);

CREATE TABLE artiste (
    id_artiste INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nom_scene VARCHAR(150) NOT NULL UNIQUE,
    genre_musical VARCHAR(100),
    biographie TEXT,
    photo_url VARCHAR(500),
    id_manager INTEGER NOT NULL,
    CONSTRAINT fk_artiste_manager 
        FOREIGN KEY (id_manager) REFERENCES utilisateur(id_utilisateur)
        ON DELETE RESTRICT 
        ON UPDATE CASCADE
);

CREATE TABLE salle (
    id_salle INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    adresse VARCHAR(255) NOT NULL,
    ville VARCHAR(100) NOT NULL,
    pays VARCHAR(100) NOT NULL,
    capacite_max INTEGER NOT NULL,
    CONSTRAINT chk_salle_capacite CHECK (capacite_max > 0)
);

CREATE TABLE concert (
    id_concert INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    description TEXT,
    date_heure_debut TIMESTAMPTZ NOT NULL,
    date_heure_fin TIMESTAMPTZ NOT NULL,
    statut VARCHAR(20) NOT NULL DEFAULT 'BROUILLON',
    id_salle INTEGER NOT NULL,
    CONSTRAINT chk_concert_dates CHECK (date_heure_fin > date_heure_debut),
    CONSTRAINT chk_concert_statut CHECK (statut IN ('BROUILLON', 'PUBLIE', 'ANNULE', 'TERMINE')),
    CONSTRAINT fk_concert_salle 
        FOREIGN KEY (id_salle) REFERENCES salle(id_salle)
        ON DELETE RESTRICT 
        ON UPDATE CASCADE
);

CREATE TABLE concert_artiste (
    id_concert INTEGER NOT NULL,
    id_artiste INTEGER NOT NULL,
    ordre_passage INTEGER NOT NULL DEFAULT 1,
    PRIMARY KEY (id_concert, id_artiste),
    CONSTRAINT chk_ordre_passage CHECK (ordre_passage >= 1),
    CONSTRAINT fk_ca_concert 
        FOREIGN KEY (id_concert) REFERENCES concert(id_concert)
        ON DELETE CASCADE 
        ON UPDATE CASCADE,
    CONSTRAINT fk_ca_artiste 
        FOREIGN KEY (id_artiste) REFERENCES artiste(id_artiste)
        ON DELETE CASCADE 
        ON UPDATE CASCADE
);

CREATE TABLE categorie_billet (
    id_categorie INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    id_concert INTEGER NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prix NUMERIC(10, 2) NOT NULL,
    quantite_totale INTEGER NOT NULL,
    quantite_restante INTEGER NOT NULL,
    CONSTRAINT chk_billet_prix CHECK (prix >= 0),
    CONSTRAINT chk_billet_quantites CHECK (quantite_totale > 0 AND quantite_restante >= 0 AND quantite_restante <= quantite_totale),
    CONSTRAINT fk_categorie_concert 
        FOREIGN KEY (id_concert) REFERENCES concert(id_concert)
        ON DELETE CASCADE 
        ON UPDATE CASCADE
);

CREATE TABLE billet (
    id_billet INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    code_unique UUID NOT NULL UNIQUE DEFAULT gen_random_uuid(),
    date_achat TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut VARCHAR(20) NOT NULL DEFAULT 'VALIDE',
    id_categorie INTEGER NOT NULL,
    id_acheteur INTEGER NOT NULL,
    CONSTRAINT chk_billet_statut CHECK (statut IN ('VALIDE', 'UTILISE', 'REMBOURSE')),
    CONSTRAINT fk_billet_categorie 
        FOREIGN KEY (id_categorie) REFERENCES categorie_billet(id_categorie)
        ON DELETE RESTRICT 
        ON UPDATE CASCADE,
    CONSTRAINT fk_billet_acheteur 
        FOREIGN KEY (id_acheteur) REFERENCES utilisateur(id_utilisateur)
        ON DELETE RESTRICT 
        ON UPDATE CASCADE
);

CREATE INDEX idx_concert_statut_date ON concert(statut, date_heure_debut);
CREATE INDEX idx_salle_ville ON salle(ville);
CREATE INDEX idx_billet_acheteur ON billet(id_acheteur);
CREATE INDEX idx_artiste_manager ON artiste(id_manager);
CREATE INDEX idx_categorie_concert ON categorie_billet(id_concert);

CREATE OR REPLACE FUNCTION decrementer_quantite_restante() 
RETURNS TRIGGER AS $dqr$
DECLARE
    v_restante INTEGER;
BEGIN
    SELECT quantite_restante INTO v_restante
    FROM categorie_billet
    WHERE id_categorie = NEW.id_categorie
    FOR UPDATE;

    IF v_restante IS NULL OR v_restante <= 0 THEN
        RAISE EXCEPTION 'Stock épuisé pour cette catégorie de billet (id_categorie: %)', NEW.id_categorie;
    END IF;

    UPDATE categorie_billet 
    SET quantite_restante = quantite_restante - 1 
    WHERE id_categorie = NEW.id_categorie;

    RETURN NEW;
END;
$dqr$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS trigger_decrementer_quantite_restante ON billet;

CREATE TRIGGER trigger_decrementer_quantite_restante
    BEFORE INSERT ON billet
    FOR EACH ROW 
    EXECUTE FUNCTION decrementer_quantite_restante();

CREATE OR REPLACE FUNCTION incrementer_quantite_remboursement() 
RETURNS TRIGGER AS $iqr$
BEGIN
    IF OLD.statut = 'VALIDE' AND NEW.statut = 'REMBOURSE' THEN
        UPDATE categorie_billet
        SET quantite_restante = quantite_restante + 1
        WHERE id_categorie = NEW.id_categorie;
    END IF;
    RETURN NEW;
END;
$iqr$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS trigger_incrementer_quantite_remboursement ON billet;
CREATE TRIGGER trigger_incrementer_quantite_remboursement
    AFTER UPDATE OF statut ON billet
    FOR EACH ROW
    EXECUTE FUNCTION incrementer_quantite_remboursement();

CREATE OR REPLACE FUNCTION verifier_salle_libre()
RETURNS TRIGGER AS $vsl$
BEGIN
    IF NEW.statut = 'ANNULE' THEN
        RETURN NEW;
    END IF;

    IF EXISTS (
        SELECT 1
        FROM concert
        WHERE id_salle = NEW.id_salle
          AND statut IN ('PUBLIE', 'BROUILLON')
          AND id_concert IS DISTINCT FROM NEW.id_concert
          AND (NEW.date_heure_debut, NEW.date_heure_fin) 
              OVERLAPS (date_heure_debut - INTERVAL '2 hours', date_heure_fin + INTERVAL '2 hours')
    ) THEN
        RAISE EXCEPTION 'La salle (id_salle: %) est déjà réservée ou en préparation sur ce créneau.', NEW.id_salle;
    END IF;
    RETURN NEW;
END;
$vsl$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS trigger_verifier_salle_libre ON concert;
CREATE TRIGGER trigger_verifier_salle_libre
    BEFORE INSERT OR UPDATE OF id_salle, date_heure_debut, date_heure_fin, statut ON concert
    FOR EACH ROW
    EXECUTE FUNCTION verifier_salle_libre();

ALTER TABLE concert ADD COLUMN affiche_url VARCHAR(500);
Select * from salle;

CREATE OR REPLACE FUNCTION verifier_max_artistes_par_concert()
RETURNS TRIGGER AS $vma$
BEGIN
    IF (SELECT COUNT(*) FROM concert_artiste WHERE id_concert = NEW.id_concert) >= 10 THEN
        RAISE EXCEPTION 'Un concert ne peut pas avoir plus de 10 artistes.';
    END IF;
    RETURN NEW;
END;
$vma$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS trigger_verifier_max_artistes_par_concert ON concert_artiste;
CREATE TRIGGER trigger_verifier_max_artistes_par_concert
    BEFORE INSERT ON concert_artiste
    FOR EACH ROW
    EXECUTE FUNCTION verifier_max_artistes_par_concert();

ALTER TABLE concert_artiste ADD CONSTRAINT chk_artiste_unique_per_concert UNIQUE (id_concert, id_artiste, ordre_passage);
ALTER TABLE concert_artiste ADD COLUMN ordre_passage CHECK (ordre_passage >= 1 AND ordre_passage <= 10) DEFAULT 1;