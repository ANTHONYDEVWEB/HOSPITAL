<?php
$title = 'Patient + rendez-vous';
require __DIR__ . '/includes/header.php';
?>

<div class="max-w-lg mx-auto p-4 md:p-8">
  <h1 class="text-2xl font-bold mb-2">Patient + rendez-vous</h1>
  <p class="text-sm text-slate-500 mb-6">Crée le dossier patient et son rendez-vous en une seule fois.</p>

  <?php if (isset($_GET['erreur'])): ?>
    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-3 mb-4 rounded">
      Nom, prénom et date du rendez-vous sont obligatoires.
    </div>
  <?php endif; ?>

  <form action="../process/ajout-patient-rendez-vous.php" method="post" class="card space-y-4">
    <h2 class="font-semibold">Le patient</h2>
    <div>
      <label class="label">Nom *</label>
      <input type="text" name="lastname" class="input" required>
    </div>
    <div>
      <label class="label">Prénom *</label>
      <input type="text" name="firstname" class="input" required>
    </div>
    <div>
      <label class="label">Date de naissance *</label>
      <input type="date" name="birthdate" class="input">
    </div>
    <div>
      <label class="label">Téléphone</label>
      <input type="tel" name="phone" class="input">
    </div>
    <div>
      <label class="label">Email *</label>
      <input type="email" name="mail" class="input">
    </div>

    <h2 class="font-semibold pt-2">Le rendez-vous</h2>
    <div>
      <label class="label">Date et heure *</label>
      <input type="datetime-local" name="datehour" class="input" required>
    </div>

    <button type="submit" class="btn-primary w-full">Enregistrer le patient et le rendez-vous</button>
  </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
