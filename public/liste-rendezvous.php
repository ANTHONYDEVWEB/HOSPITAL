<?php
require __DIR__ . '/../utils/db.connect.php';

$page    = max(1, (int) ($_GET['page'] ?? 1));
$parPage = 10;

// Nombre total de rendez-vous (pour calculer le nombre de pages)
$total   = (int) $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
$nbPages = max(1, (int) ceil($total / $parPage));
if ($page > $nbPages) {
    $page = $nbPages;
}
$offset = ($page - 1) * $parPage;

// Les rendez-vous de la page courante, avec le nom du patient (jointure)
// Ordre chronologique. Pour afficher d'abord les rendez-vous a venir, utiliser :
// ORDER BY (a.datehour >= NOW()) DESC, a.datehour
$sql = "SELECT a.id, a.datehour, p.lastname, p.firstname
        FROM appointments a
        JOIN patients p ON p.id = a.patient_id
        ORDER BY (a.datehour >= NOW()) DESC, a.datehour
        LIMIT $parPage OFFSET $offset";
$rdv = $pdo->query($sql)->fetchAll();

$title = 'Rendez-vous';
require __DIR__ . '/includes/header.php';
?>

<div class="max-w-4xl mx-auto p-4 md:p-8">
  <div class="flex items-center justify-between mb-6">
    <div>
      <h1 class="text-2xl font-bold">Rendez-vous</h1>
      <p class="text-sm text-slate-500 mt-1"><?= $total ?> rendez-vous au total</p>
    </div>
        <div class="flex flex-wrap justify-end gap-2">
      <a href="ajout-rendezvous.php" class="btn-primary">+ Nouveau</a>
      <a href="ajout-patient-rendez-vous.php" class="btn-secondary">Patient + RDV</a>
    </div>
  </div>

  <?php if (isset($_GET['ok'])): ?>
    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-3 mb-4 rounded">
      Rendez-vous enregistré.
    </div>
  <?php endif; ?>
  <?php if (isset($_GET['supprime'])): ?>
    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-3 mb-4 rounded">
      Rendez-vous supprimé.
    </div>
  <?php endif; ?>

  <div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-teal-700 text-white">
        <tr>
          <th class="p-3 text-left">Date et heure</th>
          <th class="p-3 text-left">Patient</th>
          <th class="p-3 text-right">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rdv as $r): ?>
        <tr class="border-b border-slate-100 hover:bg-slate-50">
          <td class="p-3"><?= date('d/m/Y à H:i', strtotime($r['datehour'])) ?></td>
          <td class="p-3 font-medium">
            <?= htmlspecialchars($r['lastname'] . ' ' . $r['firstname']) ?>
          </td>
          <td class="p-3 text-right whitespace-nowrap">
            <a href="rendezvous.php?id=<?= $r['id'] ?>"
               class="text-teal-700 hover:underline">Voir</a>
            <a href="../process/supprimer-rendezvous.php?id=<?= $r['id'] ?>"
               onclick="return confirm('Supprimer ce rendez-vous ?')"
               class="text-red-600 hover:underline ml-3">Supprimer</a>
          </td>
        </tr>
        <?php endforeach; ?>

        <?php if (empty($rdv)): ?>
        <tr>
          <td colspan="3" class="p-6 text-center text-slate-500">
            Aucun rendez-vous pour le moment.
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <?php if ($nbPages > 1): ?>
  <div class="flex items-center justify-center gap-2 mt-6">
    <?php if ($page > 1): ?>
      <a href="liste-rendezvous.php?page=<?= $page - 1 ?>"
         class="btn-secondary">← Précédent</a>
    <?php endif; ?>

    <span class="text-sm text-slate-500">Page <?= $page ?> / <?= $nbPages ?></span>

    <?php if ($page < $nbPages): ?>
      <a href="liste-rendezvous.php?page=<?= $page + 1 ?>"
         class="btn-secondary">Suivant →</a>
    <?php endif; ?>
  </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>