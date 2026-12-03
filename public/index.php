<?php
$title = 'Accueil';
require __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="max-w-5xl mx-auto px-4 py-16 md:py-24">
    <p class="text-teal-200 text-xs font-semibold uppercase tracking-widest mb-3">
      Gestion hospitalière
    </p>
    <h1 class="text-3xl md:text-5xl font-bold leading-tight">
      Les patients et les rendez-vous,<br class="hidden md:block">
      au même endroit.
    </h1>
    <p class="mt-4 text-teal-50 max-w-xl text-base md:text-lg">
      Enregistrez un patient en quelques secondes et planifiez ses rendez-vous
      depuis une interface simple, claire et accessible sur mobile.
    </p>
    <div class="mt-8 flex flex-wrap gap-3">
      <a href="ajout-patient.php" class="btn-white">Ajouter un patient</a>
      <a href="liste-patients.php" class="btn-ghost">Voir les patients</a>
    </div>
  </div>
</section>

<section class="max-w-5xl mx-auto px-4 -mt-10 md:-mt-14">
  <div class="grid gap-4 md:grid-cols-3">
    <a href="ajout-patient.php" class="card hover:shadow-md hover:-translate-y-0.5 transition">
      <div class="text-2xl mb-3">👤</div>
      <h2 class="font-semibold text-lg">Nouveau patient</h2>
      <p class="text-sm text-slate-500 mt-1">Créer un dossier patient en quelques champs.</p>
    </a>
    <a href="liste-patients.php" class="card hover:shadow-md hover:-translate-y-0.5 transition">
      <div class="text-2xl mb-3">📋</div>
      <h2 class="font-semibold text-lg">Liste des patients</h2>
      <p class="text-sm text-slate-500 mt-1">Consulter et retrouver tous les dossiers enregistrés.</p>
    </a>
    <a href="liste-rendezvous.php" class="card hover:shadow-md hover:-translate-y-0.5 transition">
      <div class="text-2xl mb-3">📅</div>
      <h2 class="font-semibold text-lg">Rendez-vous</h2>
      <p class="text-sm text-slate-500 mt-1">Planifier et suivre les rendez-vous à venir.</p>
    </a>
  </div>
</section>

<section class="max-w-5xl mx-auto px-4 py-14 grid gap-8 md:grid-cols-3 text-center">
  <div>
    <p class="text-2xl mb-2">🔒</p>
    <h3 class="font-semibold">Données sécurisées</h3>
    <p class="text-sm text-slate-500 mt-1">Requêtes préparées contre l'injection SQL.</p>
  </div>
  <div>
    <p class="text-2xl mb-2">📱</p>
    <h3 class="font-semibold">Responsive</h3>
    <p class="text-sm text-slate-500 mt-1">Pensé mobile d'abord, lisible sur tout écran.</p>
  </div>
  <div>
    <p class="text-2xl mb-2">⚡</p>
    <h3 class="font-semibold">Rapide</h3>
    <p class="text-sm text-slate-500 mt-1">Une interface légère, sans superflu.</p>
  </div>
</section>
<section class="max-w-5xl mx-auto px-4 pb-14">
  <div class="card flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
    <div>
      <h2 class="font-semibold text-lg">Patient + rendez-vous en une seule fois</h2>
      <p class="text-sm text-slate-500 mt-1">
        Créer le dossier du patient et planifier son rendez-vous simultanément.
      </p>
    </div>
    <a href="ajout-patient-rendez-vous.php" class="btn-primary">Enregistrer les deux</a>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>