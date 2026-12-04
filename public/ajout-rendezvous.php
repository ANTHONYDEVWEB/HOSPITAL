<?php
require __DIR__ . '/../utils/db.connect.php';

$patients = $pdo->query(
  "SELECT id, lastname, firstname FROM patients ORDER BY lastname, firstname"
)->fetchAll();

$title = 'Nouveau rendez-vous';
require __DIR__ . '/includes/header.php';
?>

<div class="max-w-lg mx-auto p-4 md:p-8">
  <h1 class="text-2xl font-bold mb-6">Nouveau rendez-vous</h1>

  <?php if (isset($_GET['erreur'])): ?>
    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-3 mb-4 rounded">
      Choisis un patient et une date/heure valides.
    </div>
  <?php endif; ?>

  <?php if (empty($patients)): ?>
    <div class="bg-amber-50 border-l-4 border-amber-500 text-amber-800 p-3 mb-4 rounded">
      Aucun patient enregistré.
      <a href="ajout-patient.php" class="underline">Ajoute d'abord un patient</a>.
    </div>
  <?php else: ?>
    <form action="../process/ajout-rendezvous.php" method="post" class="card space-y-4">
      <div>
        <label id="patient" class="label">Patient *</label>
        <select for="patient" id="patient_id" name="patient_id"  required>
          <option value=""></option>
          <?php foreach ($patients as $p): ?>
            <option value="<?= $p['id'] ?>">
              <?= htmlspecialchars($p['lastname'] . ' ' . $p['firstname']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="label">Date et heure *</label>
        <input type="datetime-local" name="datehour" class="input" required>
      </div>
      <button type="submit" class="btn-primary w-full">Enregistrer</button>
    </form>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/tom-select@2/dist/js/tom-select.complete.min.js"></script>
<script>
  new TomSelect('#patient_id', {
    maxOptions: 100,
    allowEmptyOption: true,
    placeholder: 'Rechercher un patient…',
    sortField: {
      field: 'text',
      direction: 'asc'
    }
  });
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>