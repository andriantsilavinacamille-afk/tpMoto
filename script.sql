DROP DATABASE IF EXISTS livraison_moto;
CREATE DATABASE livraison_moto CHARACTER SET utf8mb4;
USE livraison_moto;

-- ========== TABLES ==========
CREATE TABLE moto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(20) NOT NULL UNIQUE,
    versement_minimum DECIMAL(12,2) NOT NULL
);

CREATE TABLE livreur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

CREATE TABLE depot (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

CREATE TABLE zone_livraison (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

CREATE TABLE distance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_depot INT NOT NULL,
    id_zone INT NOT NULL,
    km DECIMAL(6,2) NOT NULL,
    UNIQUE (id_depot, id_zone),
    FOREIGN KEY (id_depot) REFERENCES depot(id),
    FOREIGN KEY (id_zone) REFERENCES zone_livraison(id)
);

CREATE TABLE affectation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date_jour DATE NOT NULL,
    id_moto INT NOT NULL,
    id_livreur INT NOT NULL,
    UNIQUE (date_jour, id_moto),
    UNIQUE (date_jour, id_livreur),
    FOREIGN KEY (id_moto) REFERENCES moto(id),
    FOREIGN KEY (id_livreur) REFERENCES livreur(id)
);

CREATE TABLE tournee (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_affectation INT NOT NULL,
    id_depot INT NOT NULL,
    id_zone INT NOT NULL,
    date_heure_debut DATETIME NOT NULL,
    date_heure_fin DATETIME NOT NULL,
    recette DECIMAL(12,2) NOT NULL,
    carburant DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (id_affectation) REFERENCES affectation(id),
    FOREIGN KEY (id_depot, id_zone) REFERENCES distance(id_depot, id_zone)
);

CREATE TABLE panne (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_moto INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    FOREIGN KEY (id_moto) REFERENCES moto(id)
);

CREATE TABLE parametre_salaire (
    id INT AUTO_INCREMENT PRIMARY KEY,
    taux_haut DECIMAL(5,2) NOT NULL,
    taux_bas DECIMAL(5,2) NOT NULL,
    date_effet DATE NOT NULL
);

CREATE TABLE utilisateur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL 
);

-- ========== DONNEES DE TEST ==========
-- compte de connexion : admin / admin123 (mot de passe hashé avec password_hash)
INSERT INTO utilisateur (login, mot_de_passe) VALUES
('admin', '$2y$10$fKUjIGwBvwvRZ5KolT67DeOeuPyRtAEdUDgwnlzP2V6cMMwPXKRYK');

INSERT INTO moto (immatriculation, versement_minimum) VALUES
('1234 TAA', 60000),
('5678 TBB', 50000),
('7865 TBA', 20000),
('9012 TCC', 70000);



INSERT INTO livreur (nom) VALUES
('Rakoto'), ('Rabe'), ('Randria'),('Razafy');

INSERT INTO depot (nom) VALUES
('Depot Antaninarenina'), ('Depot Ankorondrano');

INSERT INTO zone_livraison (nom) VALUES
('Analakely'), ('Ivandry'), ('Ambohimanarina'),('Andoharanofotsy');

-- km d'une tournee (aller + retour)
INSERT INTO distance (id_depot, id_zone, km) VALUES
(1, 1, 6), (1, 2, 18), (1, 3, 22),
(2, 1, 12), (2, 2, 8),  (2, 3, 14);

INSERT INTO affectation (date_jour, id_moto, id_livreur) VALUES
('2026-12-01', 1, 1), -- 1
('2026-12-01', 2, 2), -- 2
('2026-12-01', 3, 3), -- 3
('2026-12-02', 1, 2), -- 4
('2026-12-02', 2, 1), -- 5
('2026-12-02', 3, 3), -- 6
('2026-12-03', 1, 3), -- 7
('2026-12-03', 2, 2); -- 8 (moto 3 en panne)

INSERT INTO tournee (id_affectation, id_depot, id_zone, date_heure_debut, date_heure_fin, recette, carburant) VALUES
(1, 1, 1, '2026-12-01 07:30', '2026-12-01 09:00', 25000, 3000),
(1, 1, 2, '2026-12-01 09:30', '2026-12-01 12:00', 45000, 8000),
(2, 2, 2, '2026-12-01 08:00', '2026-12-01 10:00', 30000, 4000),
(2, 2, 3, '2026-12-01 10:30', '2026-12-01 13:00', 28000, 6000),
(3, 1, 3, '2026-12-01 08:00', '2026-12-01 11:00', 50000, 9000),
(3, 1, 1, '2026-12-01 11:30', '2026-12-01 13:00', 22000, 3000),
(4, 1, 2, '2026-12-02 07:30', '2026-12-02 10:00', 40000, 7500),
(4, 2, 1, '2026-12-02 10:30', '2026-12-02 12:30', 35000, 5000),
(5, 2, 3, '2026-12-02 08:00', '2026-12-02 11:00', 32000, 6000),
(5, 2, 2, '2026-12-02 11:30', '2026-12-02 13:30', 20000, 3500),
(6, 1, 3, '2026-12-02 08:30', '2026-12-02 11:30', 55000, 9500),
(6, 1, 2, '2026-12-02 12:00', '2026-12-02 14:30', 42000, 7000),
(7, 1, 1, '2026-12-03 07:30', '2026-12-03 09:00', 24000, 3000),
(7, 2, 3, '2026-12-03 09:30', '2026-12-03 12:00', 38000, 6500),
(8, 2, 2, '2026-12-03 08:00', '2026-12-03 10:00', 33000, 4000),
(8, 1, 3, '2026-12-03 10:30', '2026-12-03 13:30', 52000, 9000);

INSERT INTO panne (id_moto, date_debut, date_fin) VALUES
(3, '2026-12-03', '2026-12-05'),
(1, '2026-12-10', '2026-12-11'),
(2, '2026-12-20', '2026-12-20');

-- historique des taux : on garde l'ancien et le nouveau
INSERT INTO parametre_salaire (taux_haut, taux_bas, date_effet) VALUES
(25, 8, '2026-01-01');

-- ========== EXEMPLES DE REQUETES ==========
-- 1. Liste par jour des motos, livreur, km, recette, carburant
SELECT a.date_jour, m.immatriculation, l.nom AS livreur,
       SUM(d.km) AS km_effectues,
       SUM(t.recette) AS recette,
       SUM(t.carburant) AS carburant
FROM affectation a
JOIN moto m ON m.id = a.id_moto
JOIN livreur l ON l.id = a.id_livreur
JOIN tournee t ON t.id_affectation = a.id
JOIN distance d ON d.id_depot = t.id_depot AND d.id_zone = t.id_zone
GROUP BY a.id, a.date_jour, m.immatriculation, l.nom
ORDER BY a.date_jour;

-- 2. Benefice total par moto
SELECT m.immatriculation, SUM(t.recette - t.carburant) AS benefice
FROM tournee t
JOIN affectation a ON a.id = t.id_affectation
JOIN moto m ON m.id = a.id_moto
GROUP BY m.id, m.immatriculation;

-- 3. Benefice total par jour
SELECT a.date_jour, SUM(t.recette - t.carburant) AS benefice
FROM tournee t
JOIN affectation a ON a.id = t.id_affectation
GROUP BY a.date_jour;

-- 4. Tournee la plus rentable par jour
SELECT a.date_jour, t.id, (t.recette - t.carburant) AS benefice
FROM tournee t
JOIN affectation a ON a.id = t.id_affectation
WHERE (t.recette - t.carburant) = (
    SELECT MAX(t2.recette - t2.carburant)
    FROM tournee t2
    JOIN affectation a2 ON a2.id = t2.id_affectation
    WHERE a2.date_jour = a.date_jour
);

-- 5. Motos disponibles a une date donnee (ici 2026-12-03)
SELECT m.* FROM moto m
WHERE NOT EXISTS (
    SELECT 1 FROM panne p
    WHERE p.id_moto = m.id
      AND '2026-12-03' BETWEEN p.date_debut AND p.date_fin
);

-- 6. Taux de pannes par mois (25 jours de travail par mois)
SELECT m.immatriculation,
       DATE_FORMAT(p.date_debut, '%Y-%m') AS mois,
       ROUND(SUM(DATEDIFF(p.date_fin, p.date_debut) + 1) / 25 * 100, 2) AS taux_panne_pct
FROM panne p
JOIN moto m ON m.id = p.id_moto
GROUP BY m.id, m.immatriculation, mois;

-- 7. Salaire journalier de chaque livreur (taux en vigueur a la date du jour)
SELECT a.date_jour, l.nom AS livreur, SUM(t.recette) AS versement,
       CASE WHEN SUM(t.recette) >= m.versement_minimum
            THEN ps.taux_haut ELSE ps.taux_bas END AS taux,
       SUM(t.recette) * CASE WHEN SUM(t.recette) >= m.versement_minimum
            THEN ps.taux_haut ELSE ps.taux_bas END / 100 AS salaire
FROM affectation a
JOIN livreur l ON l.id = a.id_livreur
JOIN moto m ON m.id = a.id_moto
JOIN tournee t ON t.id_affectation = a.id
JOIN parametre_salaire ps ON ps.date_effet = (
    SELECT MAX(date_effet) FROM parametre_salaire WHERE date_effet <= a.date_jour
)
GROUP BY a.id, a.date_jour, l.nom, m.versement_minimum, ps.taux_haut, ps.taux_bas
ORDER BY a.date_jour;
