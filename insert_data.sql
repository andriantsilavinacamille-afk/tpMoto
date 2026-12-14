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


