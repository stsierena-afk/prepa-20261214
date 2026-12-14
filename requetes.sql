-- 1. Journal journalier : moto, livreur, kilomètres, recette et carburant.
-- La distance enregistrée correspond à l'aller; le kilométrage comptabilise l'aller-retour.
SELECT DATE(t.date_heure_debut) AS jour,
       m.immatriculation,
       l.nom AS livreur,
       SUM(2 * tr.distance_km) AS kilometres,
       SUM(t.recette) AS recette,
       SUM(t.carburant) AS carburant
FROM tournee t
JOIN moto m ON m.id = t.moto_id
JOIN livreur l ON l.id = t.livreur_id
JOIN trajet tr ON tr.id = t.trajet_id
GROUP BY DATE(t.date_heure_debut), m.id, m.immatriculation, l.id, l.nom
ORDER BY jour, m.immatriculation;

-- 2. Bénéfice total par moto (recette moins carburant).
SELECT m.immatriculation,
       SUM(t.recette - t.carburant) AS benefice
FROM tournee t
JOIN moto m ON m.id = t.moto_id
GROUP BY m.id, m.immatriculation
ORDER BY benefice DESC;

-- 3. Bénéfice total par jour.
SELECT DATE(date_heure_debut) AS jour,
       SUM(recette - carburant) AS benefice
FROM tournee
GROUP BY DATE(date_heure_debut)
ORDER BY jour;

-- 4. Tournée(s) ayant le plus grand bénéfice pour chaque jour (ex æquo conservés).
WITH classees AS (
  SELECT DATE(t.date_heure_debut) AS jour,
         TIME(t.date_heure_debut) AS heure,
         m.immatriculation,
         l.nom AS livreur,
         z.nom AS zone,
         t.recette - t.carburant AS benefice,
         RANK() OVER (
           PARTITION BY DATE(t.date_heure_debut)
           ORDER BY t.recette - t.carburant DESC
         ) AS rang
  FROM tournee t
  JOIN moto m ON m.id = t.moto_id
  JOIN livreur l ON l.id = t.livreur_id
  JOIN trajet tr ON tr.id = t.trajet_id
  JOIN zone z ON z.id = tr.zone_id
)
SELECT jour, heure, immatriculation, livreur, zone, benefice
FROM classees
WHERE rang = 1
ORDER BY jour;
