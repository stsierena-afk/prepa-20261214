-- Jeu de démonstration. À exécuter après create_tables.sql.
INSERT INTO moto (immatriculation) VALUES
 ('ABC-123'), ('DEF-456'), ('GHI-789'), ('JKL-012');
INSERT INTO livreur (nom) VALUES
 ('Dupont'), ('Durand'), ('Martin'), ('Rakoto');
INSERT INTO depot (nom) VALUES ('Analakely'), ('Anosy');
INSERT INTO zone (nom) VALUES ('Ivandry'), ('Ambohimanarina'), ('Ankadifotsy'), ('Andohalo');
INSERT INTO trajet (depot_id, zone_id, distance_km) VALUES
 (1,1,12.5),(1,2,9.0),(1,3,6.5),(1,4,5.0),
 (2,1,14.0),(2,2,11.0),(2,3,8.0),(2,4,7.5);
INSERT INTO taux_salaire (date_effet, taux_haut, taux_bas) VALUES
 ('2026-10-01',25,8);
INSERT INTO taux_salaire (date_effet, taux_haut, taux_bas) VALUES
 ('2026-12-01',25,8);
INSERT INTO versement_minimum (moto_id,date_effet,montant) VALUES
 (1,'2026-10-01',30000),(2,'2026-10-01',30000),
 (3,'2026-10-01',30000),(4,'2026-10-01',30000);

-- Plusieurs tournées par jour; le même binôme peut faire plusieurs trajets,
-- sans chevauchement. Le livreur 1 passe de la moto 1 au jour 2 à la moto 2.
INSERT INTO tournee
 (moto_id,livreur_id,trajet_id,date_heure_debut,date_heure_fin,recette,carburant) VALUES
 (1,1,1,'2026-10-10 08:00:00','2026-10-10 09:00:00',18000,3000),
 (1,1,2,'2026-10-10 10:00:00','2026-10-10 10:50:00',17000,2500),
 (2,2,3,'2026-10-10 08:15:00','2026-10-10 09:20:00',12000,3000),
 (2,2,4,'2026-10-10 11:00:00','2026-10-10 11:45:00',10000,2500),
 (3,3,5,'2026-10-10 09:00:00','2026-10-10 10:10:00',30000,3000),
 (2,1,6,'2026-10-11 08:00:00','2026-10-11 08:45:00',32000,2500),
 (3,2,7,'2026-10-11 08:30:00','2026-10-11 09:30:00',15000,3000),
 (1,3,8,'2026-10-11 09:00:00','2026-10-11 10:00:00',40000,3000),
 (4,4,1,'2026-11-05 08:00:00','2026-11-05 09:10:00',36000,4200),
 (4,4,3,'2026-11-05 10:00:00','2026-11-05 10:40:00',14000,2200),
 (1,1,4,'2026-11-05 08:00:00','2026-11-05 08:50:00',21000,2800),
 (2,2,5,'2026-11-05 09:00:00','2026-11-05 10:00:00',28000,3500),
 (3,3,2,'2026-12-10 08:00:00','2026-12-10 09:00:00',42000,4000),
 (3,3,6,'2026-12-10 10:00:00','2026-12-10 11:00:00',12000,2500),
 (1,1,7,'2026-12-10 08:15:00','2026-12-10 09:15:00',16000,3200),
 (2,2,8,'2026-12-10 09:30:00','2026-12-10 10:30:00',33000,3800);

INSERT INTO panne (moto_id,date_debut,date_fin) VALUES
 (2,'2026-10-20','2026-10-22'),
 (4,'2026-11-28','2026-12-03');
