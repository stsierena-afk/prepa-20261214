<?php
namespace App\Controllers;

use App\Models\Salaire;
use DateTime;
use Flight;

class SalaireController
{
    public function index(): void
    {
        $message = Flight::request()->query->maj ? 'Paramètres enregistrés.' : '';
        $this->afficher('', $message);
    }

    public function enregistrerParametres(): void
    {
        $data = Flight::request()->data;
        $date = trim((string) $data->date_effet);
        $haut = filter_var($data->taux_haut, FILTER_VALIDATE_FLOAT);
        $bas = filter_var($data->taux_bas, FILTER_VALIDATE_FLOAT);
        $minimums = $data->minimum ?? [];
        $model = new Salaire(Flight::db());

        if (!$this->dateValide($date, $model->prochaineDateEffet())
            || $haut === false || $haut < 0 || $haut > 100
            || $bas === false || $bas < 0 || $bas > 100
            || !$this->minimumsValides($minimums)) {
            $this->afficher('Vérifiez la date, les taux et les versements minimums.');
            return;
        }

        try {
            $model->enregistrerParametres($date, $haut, $bas, $minimums);
            Flight::redirect('/Salaire?maj=1');
        } catch (\Throwable $e) {
            $this->afficher('Impossible d’enregistrer les paramètres.');
        }
    }

    private function dateValide(string $date, string $dateMin): bool
    {
        $valeur = DateTime::createFromFormat('!Y-m-d', $date);
        return $valeur && $valeur->format('Y-m-d') === $date && $date >= $dateMin;
    }

    private function minimumsValides(array $minimums): bool
    {
        foreach ($minimums as $id => $montant) {
            if ((int) $id < 1 || filter_var($montant, FILTER_VALIDATE_INT) === false || $montant < 0) {
                return false;
            }
        }
        return count($minimums) > 0;
    }

    private function afficher(string $error = '', string $success = ''): void
    {
        $model = new Salaire(Flight::db());
        Flight::render('Salaire', [
            'salaires' => $model->findAll(),
            'parametres' => $model->getParametresActuels(),
            'tauxActuels' => $model->getTauxActuels(),
            'dateMin' => $model->prochaineDateEffet(),
            'error' => $error,
            'success' => $success
        ]);
    }
}
