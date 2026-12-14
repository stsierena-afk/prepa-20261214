<?php ob_start(); ?>
<h1>Salaire journalier des livreurs</h1>
<?php if (!empty($error)): ?><p role="alert" style="color:#b00"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<?php if (!empty($success)): ?><p style="color:#070"><?= htmlspecialchars($success) ?></p><?php endif; ?>
<table border="1" cellpadding="6">
  <tr><th>Jour</th><th>Livreur</th><th>Moto</th><th>Versement (Ar)</th>
    <th>Minimum (Ar)</th><th>Taux</th><th>Salaire (Ar)</th></tr>
  <?php foreach ($salaires as $s): ?>
    <tr>
      <td><?= htmlspecialchars($s['jour']) ?></td>
      <td><?= htmlspecialchars($s['nom']) ?></td>
      <td><?= htmlspecialchars($s['immatriculation']) ?></td>
      <td><?= number_format($s['versement'], 0, ',', ' ') ?></td>
      <td><?= number_format((float) $s['minimum'], 0, ',', ' ') ?></td>
      <td><?= $s['pourcentage'] ?> %</td>
      <td><?= number_format($s['salaire'], 0, ',', ' ') ?></td>
    </tr>
  <?php endforeach; ?>
</table>

<h2>Paramètres de salaire</h2>
<p>Les paramètres sont historisés. La date proposée est la première date disponible afin de préserver les salaires déjà calculés pour les dates antérieures.</p>
<form method="post" action="/Salaire/parametres">
  <p><label for="date_effet">Date d’application</label>
    <input type="date" id="date_effet" name="date_effet" min="<?= htmlspecialchars($dateMin) ?>" value="<?= htmlspecialchars($dateMin) ?>" required></p>
  <p><label for="taux_haut">Taux si versement supérieur ou égal au minimum (%)</label>
    <input type="number" id="taux_haut" name="taux_haut" min="0" max="100" step="0.01" value="<?= htmlspecialchars((string) $tauxActuels['taux_haut']) ?>" required></p>
  <p><label for="taux_bas">Taux si versement inférieur au minimum (%)</label>
    <input type="number" id="taux_bas" name="taux_bas" min="0" max="100" step="0.01" value="<?= htmlspecialchars((string) $tauxActuels['taux_bas']) ?>" required></p>
  <?php foreach ($parametres as $p): ?>
    <p><label for="minimum_<?= (int) $p['id'] ?>">Versement minimum — <?= htmlspecialchars($p['immatriculation']) ?> (Ar)</label>
      <input type="number" id="minimum_<?= (int) $p['id'] ?>" name="minimum[<?= (int) $p['id'] ?>]" min="0" step="1" value="<?= htmlspecialchars((string) ($p['minimum'] ?? 0)) ?>" required></p>
  <?php endforeach; ?>
  <button type="submit">Enregistrer les paramètres</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
