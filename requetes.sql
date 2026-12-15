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
