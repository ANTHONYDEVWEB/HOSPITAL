<?php
require __DIR__ . '/../utils/db.connect.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->execute([$id]);
$patient = $stmt->fetch();

if (!$patient) {
    header('Location: liste-patients.php');
    exit;
}

// Ses rendez-vous (exercice 9)
$stmt = $pdo->prepare(
    "SELECT id, datehour FROM appointments WHERE patient_id = ? ORDER BY datehour"
);
$stmt->execute([$id]);
$rdvs = $stmt->fetchAll();

$title = 'Profil patient';
require __DIR__ . '/includes/header.php';
?>

<div class="max-w-2xl mx-auto p-4 md:p-8">
  <a href="liste-patients.php" class="text-sm text-teal-700 hover:underline">← Retour à la liste</a>

  <h1 class="text-2xl font-bold mt-2 mb-6">
    <?= htmlspecialchars($patient['firstname'] . ' ' . $patient['lastname']) ?>
  </h1>

  <?php if (isset($_GET['ok'])): ?>
    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-3 mb-4 rounded">
      Modifications enregistrées.
    </div>
  <?php endif; ?>

  <!-- Modification (exercice 4) -->
  <form action="../process/modifier-patient.php" method="post" class="card space-y-4 mb-8">
    <input type="hidden" name="id" value="<?= $patient['id'] ?>">

    <div class="grid gap-4 sm:grid-cols-2">
      <div>
        <label class="label">Nom *</label>
        <input type="text" name="lastname" class="input" required
               value="<?= htmlspecialchars($patient['lastname']) ?>">
      </div>
      <div>
        <label class="label">Prénom *</label>
        <input type="text" name="firstname" class="input" required
               value="<?= htmlspecialchars($patient['firstname']) ?>">
      </div>
      <div>
        <label class="label">Date de naissance</label>
        <input type="date" name="birthdate" class="input"
               value="<?= htmlspecialchars($patient['birthdate'] ?? '') ?>">
      </div>
      <div>
        <label class="label">Téléphone</label>
        <input type="tel" name="phone" class="input"
               value="<?= htmlspecialchars($patient['phone'] ?? '') ?>">
      </div>
      <div class="sm:col-span-2">
        <label class="label">Email</label>
        <input type="email" name="mail" class="input"
               value="<?= htmlspecialchars($patient['mail'] ?? '') ?>">
      </div>
    </div>

    <button type="submit" class="btn-primary">Enregistrer les modifications</button>
  </form>

  <!-- Ses rendez-vous (exercice 9) -->
  <h2 class="font-semibold text-lg mb-3">Ses rendez-vous</h2>

  <?php if (empty($rdvs)): ?>
    <p class="text-sm text-slate-500 card">Aucun rendez-vous pour ce patient.</p>
  <?php else: ?>
    <ul class="card divide-y divide-slate-100 p-0">
      <?php foreach ($rdvs as $r): ?>
      <li class="flex items-center justify-between p-4">
        <span><?= date('d/m/Y à H:i', strtotime($r['datehour'])) ?></span>
        <a href="rendezvous.php?id=<?= $r['id'] ?>" class="text-teal-700 hover:underline text-sm">Détails</a>
      </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <a href="ajout-rendezvous.php" class="btn-secondary mt-4 inline-flex">+ Nouveau rendez-vous</a>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
