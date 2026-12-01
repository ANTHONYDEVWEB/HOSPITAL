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

  <!-- Modification (exercice 8) -->
  <form action="../process/modifier-rendezvous.php" method="post" class="card space-y-4">
    <input type="hidden" name="id" value="<?= $rdv['id'] ?>">

    <div>
      <label class="label">Patient *</label>
      <select name="patient_id" class="input" required>
        <?php foreach ($patients as $p): ?>
          <option value="<?= $p['id'] ?>"
            <?= $p['id'] == $rdv['patient_id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($p['lastname'] . ' ' . $p['firstname']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div>
      <label class="label">Date et heure *</label>
      <input type="datetime-local" name="datehour" class="input" required
             value="<?= date('Y-m-d\TH:i', strtotime($rdv['datehour'])) ?>">
    </div>

    <button type="submit" class="btn-primary w-full">Enregistrer les modifications</button>
  </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
