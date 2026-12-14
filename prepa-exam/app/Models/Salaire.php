<?php
namespace App\Models;
 
use PDO;
 
class Salaire
{
    public function __construct(private PDO $db) {}
 
    public function findAll(): array
    {
        return $this->db->query(
            'WITH v AS (
                SELECT date(date_heure_debut) AS jour, livreur_id, moto_id,
                       SUM(recette) AS versement
                FROM tournee
                GROUP BY date(date_heure_debut), livreur_id, moto_id
            ), x AS (
                SELECT v.*,
                       (SELECT montant FROM versement_minimum vm
                        WHERE vm.moto_id = v.moto_id AND vm.date_effet <= v.jour
                        ORDER BY vm.date_effet DESC, vm.id DESC LIMIT 1) AS minimum,
                       (SELECT id FROM taux_salaire ts
                        WHERE ts.date_effet <= v.jour
                        ORDER BY ts.date_effet DESC, ts.id DESC LIMIT 1) AS taux_id
                FROM v
            )
            SELECT x.jour, l.nom, m.immatriculation, x.versement, x.minimum,
                   CASE WHEN x.versement >= x.minimum THEN ts.taux_haut ELSE ts.taux_bas END AS pourcentage,
                   ROUND(x.versement * CASE WHEN x.versement >= x.minimum THEN ts.taux_haut ELSE ts.taux_bas END / 100.0) AS salaire
            FROM x
            JOIN livreur l ON l.id = x.livreur_id
            JOIN moto m ON m.id = x.moto_id
            JOIN taux_salaire ts ON ts.id = x.taux_id
            ORDER BY x.jour, l.nom'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getParametresActuels(): array
    {
        $date = date('Y-m-d');
        $stmt = $this->db->prepare(
            'SELECT m.id, m.immatriculation,
                    (SELECT montant FROM versement_minimum vm
                     WHERE vm.moto_id = m.id AND vm.date_effet <= :jour
                     ORDER BY vm.date_effet DESC, vm.id DESC LIMIT 1) AS minimum
             FROM moto m ORDER BY m.immatriculation'
        );
        $stmt->execute([':jour' => $date]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTauxActuels(): array
    {
        $stmt = $this->db->prepare(
            'SELECT taux_haut, taux_bas FROM taux_salaire
             WHERE date_effet <= ? ORDER BY date_effet DESC, id DESC LIMIT 1'
        );
        $stmt->execute([date('Y-m-d')]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: ['taux_haut' => 25, 'taux_bas' => 8];
    }

    public function enregistrerParametres(string $date, float $haut, float $bas, array $minimums): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO taux_salaire (date_effet, taux_haut, taux_bas) VALUES (?, ?, ?)'
            );
            $stmt->execute([$date, $haut, $bas]);

            $stmt = $this->db->prepare(
                'INSERT INTO versement_minimum (moto_id, date_effet, montant) VALUES (?, ?, ?)'
            );
            foreach ($minimums as $motoId => $montant) {
                $stmt->execute([(int) $motoId, $date, (int) $montant]);
            }
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function prochaineDateEffet(): string
    {
        $last = $this->db->query(
            'SELECT MAX(date_effet) FROM (
                SELECT date_effet FROM taux_salaire
                UNION ALL
                SELECT date_effet FROM versement_minimum
             ) parametres'
        )->fetchColumn();
        $minimum = date('Y-m-d');
        if ($last && $last >= $minimum) {
            $minimum = (new \DateTimeImmutable($last))->modify('+1 day')->format('Y-m-d');
        }
        return $minimum;
    }
}
 
