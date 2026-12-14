<?php
// Recrée la base SQLite et son jeu de démonstration : php database/init.php
$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 
// moto
$pdo->exec('DROP TABLE IF EXISTS moto');
$pdo->exec('CREATE TABLE moto (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    immatriculation TEXT NOT NULL
)');
$sst = $pdo->prepare('INSERT INTO moto (immatriculation) VALUES (?)');
foreach ([
    ['ABC-123'], ['DEF-456'], ['GHI-789'], ['JKL-012'],
] as $row) { $sst->execute($row); }
 
// livreur
$pdo->exec('DROP TABLE IF EXISTS livreur');
$pdo->exec('CREATE TABLE livreur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
)');
$sst = $pdo->prepare('INSERT INTO livreur (nom) VALUES (?)');
foreach ([
    ['Dupont'], ['Durand'], ['Martin'], ['Rakoto'],
] as $row) { $sst->execute($row); }
 
// depot
$pdo->exec('DROP TABLE IF EXISTS depot');
$pdo->exec('CREATE TABLE depot (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
)');
$sst = $pdo->prepare('INSERT INTO depot (nom) VALUES (?)');
foreach ([
    ['Depot A'], ['Depot B'],
] as $row) { $sst->execute($row); }
 
// zone
$pdo->exec('DROP TABLE IF EXISTS zone');
$pdo->exec('CREATE TABLE zone (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
)');
$sst = $pdo->prepare('INSERT INTO zone (nom) VALUES (?)');
foreach ([
    ['Ivandry'], ['Ambohimanarina'], ['Ankadifotsy'], ['Andohalo'],
] as $row) { $sst->execute($row); }
 
// trajet
$pdo->exec('DROP TABLE IF EXISTS trajet');
$pdo->exec('CREATE TABLE trajet (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    depot_id INTEGER NOT NULL REFERENCES depot(id),
    zone_id INTEGER NOT NULL REFERENCES zone(id),
    distance_km INTEGER NOT NULL
)');
$sst = $pdo->prepare('INSERT INTO trajet (depot_id, zone_id, distance_km) VALUES (?, ?, ?)');
foreach ([
    [1, 1, 12.5], [1, 2, 9], [1, 3, 6.5], [1, 4, 5],
    [2, 1, 14], [2, 2, 11], [2, 3, 8], [2, 4, 7.5],
] as $row) { $sst->execute($row); }
 
// tournee
$pdo->exec('DROP TABLE IF EXISTS tournee');
$pdo->exec('CREATE TABLE tournee (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    moto_id INTEGER NOT NULL REFERENCES moto(id),
    livreur_id INTEGER NOT NULL REFERENCES livreur(id),
    trajet_id INTEGER NOT NULL REFERENCES trajet(id),
    date_heure_debut TEXT NOT NULL,
    date_heure_fin TEXT NOT NULL,
    recette INTEGER NOT NULL,
    carburant INTEGER NOT NULL,
    CHECK (date_heure_fin > date_heure_debut)
)');
$sst = $pdo->prepare('INSERT INTO tournee (moto_id, livreur_id, trajet_id, date_heure_debut, date_heure_fin, recette, carburant) VALUES (?, ?, ?, ?, ?, ?, ?)');
foreach ([
    [1, 1, 1, '2026-10-10 08:00:00', '2026-10-10 09:00:00', 18000, 3000],
    [1, 1, 2, '2026-10-10 10:00:00', '2026-10-10 10:50:00', 17000, 2500],
    [2, 2, 3, '2026-10-10 08:15:00', '2026-10-10 09:20:00', 12000, 3000],
    [2, 2, 4, '2026-10-10 11:00:00', '2026-10-10 11:45:00', 10000, 2500],
    [3, 3, 5, '2026-10-10 09:00:00', '2026-10-10 10:10:00', 30000, 3000],
    [2, 1, 6, '2026-10-11 08:00:00', '2026-10-11 08:45:00', 32000, 2500],
    [3, 2, 7, '2026-10-11 08:30:00', '2026-10-11 09:30:00', 15000, 3000],
    [1, 3, 8, '2026-10-11 09:00:00', '2026-10-11 10:00:00', 40000, 3000],
    [4, 4, 1, '2026-11-05 08:00:00', '2026-11-05 09:10:00', 36000, 4200],
    [4, 4, 3, '2026-11-05 10:00:00', '2026-11-05 10:40:00', 14000, 2200],
    [1, 1, 4, '2026-11-05 08:00:00', '2026-11-05 08:50:00', 21000, 2800],
    [2, 2, 5, '2026-11-05 09:00:00', '2026-11-05 10:00:00', 28000, 3500],
    [3, 3, 2, '2026-12-10 08:00:00', '2026-12-10 09:00:00', 42000, 4000],
    [3, 3, 6, '2026-12-10 10:00:00', '2026-12-10 11:00:00', 12000, 2500],
    [1, 1, 7, '2026-12-10 08:15:00', '2026-12-10 09:15:00', 16000, 3200],
    [2, 2, 8, '2026-12-10 09:30:00', '2026-12-10 10:30:00', 33000, 3800],
] as $row) { $sst->execute($row); }
 
// panne
$pdo->exec('DROP TABLE IF EXISTS panne');
$pdo->exec('CREATE TABLE panne (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    moto_id INTEGER NOT NULL REFERENCES moto(id),
    date_debut TEXT NOT NULL,
    date_fin TEXT
)');
$sst = $pdo->prepare('INSERT INTO panne (moto_id, date_debut, date_fin) VALUES (?, ?, ?)');
foreach ([
    [2, '2026-10-20', '2026-10-22'],
    [4, '2026-11-28', '2026-12-03'],
] as $row) { $sst->execute($row); }
 
// taux_salaire
$pdo->exec('DROP TABLE IF EXISTS taux_salaire');
$pdo->exec('CREATE TABLE taux_salaire (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    date_effet TEXT NOT NULL,
    taux_haut REAL NOT NULL,
    taux_bas REAL NOT NULL
)');
$sst = $pdo->prepare('INSERT INTO taux_salaire (date_effet, taux_haut, taux_bas) VALUES (?, ?, ?)');
foreach ([
    ['2026-10-01', 25, 8],
    ['2026-12-01', 25, 8],
] as $row) { $sst->execute($row); }
 
// versement_minimum
$pdo->exec('DROP TABLE IF EXISTS versement_minimum');
$pdo->exec('CREATE TABLE versement_minimum (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    moto_id INTEGER NOT NULL REFERENCES moto(id),
    date_effet TEXT NOT NULL,
    montant INTEGER NOT NULL
)');
$sst = $pdo->prepare('INSERT INTO versement_minimum (moto_id, date_effet, montant) VALUES (?, ?, ?)');
foreach ([
    [1, '2026-10-01', 30000],
    [2, '2026-10-01', 30000],
    [3, '2026-10-01', 30000],
    [4, '2026-10-01', 30000],
] as $row) { $sst->execute($row); }
 
echo "Base créée : database/app.sqlite\n";
 
