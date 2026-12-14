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

INSERT INTO distance (id_depot, id_zone, km) VALUES
(1, 1, 6), (1, 2, 18), (1, 3, 22),
(2, 1, 12), (2, 2, 8),  (2, 3, 14);

INSERT INTO tournee (id_affectation, id_depot, id_zone, date_heure_debut, date_heure_fin, recette, carburant) VALUES
(1, 1, 1, '2026-12-01 07:30', '2026-12-01 09:00', 25000, 3000),
(1, 1, 2, '2026-12-01 09:30', '2026-12-01 12:00', 45000, 8000),
(2, 1, 1, '2027-04-01 07:30', '2026-12-01 09:00', 25000, 3000),
(2, 1, 2, '2027-04-01 09:30', '2026-12-01 12:00', 45000, 8000),
(3, 1, 1, '2027-07-01 07:30', '2026-12-01 09:00', 25000, 3000),
(3, 1, 2, '2027-07-01 09:30', '2026-12-01 12:00', 45000, 8000);

INSERT INTO affectation (date_jour, id_moto, id_livreur) VALUES
('2026-12-01', 1, 1), 
('2026-12-02', 2, 1); 

INSERT INTO panne (id_moto, date_debut, date_fin) VALUES
(3, '2026-08-03', '2026-10-05'),
(1, '2026-11-10', '2026-12-11'),
(2, '2026-12-20', '2026-12-20');


-- Liste par jour des motos et du livreur correspondant
SELECT a.date_jour, m.immatriculation, l.nom AS livreur
FROM affectation a
JOIN moto m ON m.id = a.id_moto
JOIN livreur l ON l.id = a.id_livreur
GROUP BY a.id, a.date_jour, m.immatriculation, l.nom
ORDER BY a.date_jour;

-- Colonne « kilomètres effectués » 

SELECT a.date_jour, m.immatriculation, l.nom AS livreur,
       SUM(d.km) AS km_effectues
FROM affectation a
JOIN moto m ON m.id = a.id_moto
JOIN livreur l ON l.id = a.id_livreur
JOIN tournee t ON t.id_affectation = a.id
JOIN distance d ON d.id_depot = t.id_depot AND d.id_zone = t.id_zone
GROUP BY a.id, a.date_jour, m.immatriculation, l.nom
ORDER BY a.date_jour;

-- Colonne « montant recette »
SELECT a.date_jour, m.immatriculation, l.nom AS livreur,
       SUM(t.recette) AS recette
FROM affectation a
JOIN moto m ON m.id = a.id_moto
JOIN livreur l ON l.id = a.id_livreur
JOIN tournee t ON t.id_affectation = a.id
GROUP BY a.id, a.date_jour, m.immatriculation, l.nom
ORDER BY a.date_jour;

--montant carburant 
SELECT a.date_jour, m.immatriculation, l.nom AS livreur,
       SUM(t.carburant) AS carburant
FROM affectation a
JOIN moto m ON m.id = a.id_moto
JOIN livreur l ON l.id = a.id_livreur
JOIN tournee t ON t.id_affectation = a.id
GROUP BY a.id, a.date_jour, m.immatriculation, l.nom
ORDER BY a.date_jour;

--BENEFICE PAR MOTO
SELECT m.immatriculation, SUM(t.recette - t.carburant) AS benefice
FROM tournee t
JOIN affectation a ON a.id = t.id_affectation
JOIN moto m ON m.id = a.id_moto
GROUP BY m.id, m.immatriculation;

-- Benefice total par jour
SELECT a.date_jour, SUM(t.recette - t.carburant) AS benefice
FROM tournee t
JOIN affectation a ON a.id = t.id_affectation
GROUP BY a.date_jour;

--Tournee la plus rentable par jour
SELECT a.date_jour, t.id, (t.recette - t.carburant) AS benefice
FROM tournee t
JOIN affectation a ON a.id = t.id_affectation
WHERE (t.recette - t.carburant) = (
    SELECT MAX(t2.recette - t2.carburant)
    FROM tournee t2
    JOIN affectation a2 ON a2.id = t2.id_affectation
    WHERE a2.date_jour = a.date_jour
);