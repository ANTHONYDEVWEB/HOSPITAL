<?php
require __DIR__ . '/../utils/db.connect.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT a.*, p.lastname, p.firstname
     FROM appointments a
     JOIN patients p ON p.id = a.patient_id
     WHERE a.id = ?"
);
$stmt->execute([$id]);
$rdv = $stmt->fetch();

if (!$rdv) {
    header('Location: liste-rendezvous.php');
    exit;
}

$patients = $pdo->query(
    "SELECT id, lastname, firstname FROM patients ORDER BY lastname, firstname"
)->fetchAll();

$title = 'Rendez-vous';
require __DIR__ . '/includes/header.php';
?>

<div class="max-w-lg mx-auto p-4 md:p-8">
  <a href="liste-rendezvous.php" class="text-sm text-teal-700 hover:underline">← Retour à la liste</a>

  <h1 class="text-2xl font-bold mt-2 mb-6">Rendez-vous</h1>

  <?php if (isset($_GET['ok'])): ?>
    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-3 mb-4 rounded">
      Rendez-vous modifié.
    </div>
  <?php endif; ?>

  <form action="../process/modifier-rendezvous.php" method="post" class="card space-y-4">
    <input type="hidden" name="id" value="<?= $rdv['id'] ?>">

    <div>
      <label class="label" for="patient_id">Patient *</label>
      <select id="patient_id" name="patient_id" required>
        <option value=""></option>
        <?php foreach ($patients as $p): ?>
          <option value="<?= $p['id'] ?>"
            <?= $p['id'] == $rdv['patient_id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($p['lastname'] . ' ' . $p['firstname']) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <p class="text-xs text-slate-500 mt-1">Tapez un nom pour filtrer la liste.</p>
    </div>

    <div>
      <label class="label" for="datehour">Date et heure *</label>
      <input type="datetime-local" id="datehour" name="datehour" class="input" required
             value="<?= date('Y-m-d\TH:i', strtotime($rdv['datehour'])) ?>">
    </div>

    <button type="submit" class="btn-primary w-full">Enregistrer les modifications</button>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/tom-select@2/dist/js/tom-select.complete.min.js"></script>
<script>
  new TomSelect('#patient_id', {
    maxOptions: 100,
    placeholder: 'Rechercher un patient…',
    sortField: { field: 'text', direction: 'asc' },
    render: {
      no_results: function () {
        return '<div class="p-3 text-sm text-slate-500">Aucun patient trouvé</div>';
      }
    }
  });
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>