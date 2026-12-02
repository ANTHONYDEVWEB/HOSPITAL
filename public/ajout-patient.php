<?php
$title = 'Nouveau patient';
require __DIR__ . '/includes/header.php';
?>

<div class="max-w-lg mx-auto p-4 md:p-8">
  <h1 class="text-2xl font-bold mb-6">Nouveau patient</h1>

  <?php if (isset($_GET['erreur'])): ?>
    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-3 mb-4 rounded">
      <?php if ($_GET['erreur'] === 'mail'): ?>
        L'adresse email n'est pas valide.
      <?php else: ?>
        Le nom, le prénom, la date de naissance et l'email sont obligatoires.
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <form action="../process/ajout-patient.php" method="post" class="card space-y-4">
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
      <input type="date" name="birthdate" class="input" required>
    </div>
    <div>
      <label class="label">Téléphone</label>
      <input type="tel" name="phone" class="input">
    </div>
    <div>
      <label class="label">Email *</label>
      <input type="email" name="mail" class="input" required>
    </div>

    <button type="submit" class="btn-primary w-full">Enregistrer</button>
  </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>