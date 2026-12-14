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
