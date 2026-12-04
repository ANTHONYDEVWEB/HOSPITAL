<?php
require __DIR__ . '/../utils/db.connect.php';

$q    = trim($_GET['q'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));

// Nombre de patients affichés par page de la pagination
$parPage = 8;
$offset  = ($page - 1) * $parPage;

$where  = '';
$params = [];

if ($q !== '') {
    $where  = "WHERE lastname LIKE ? OR firstname LIKE ?";
    $like   = "%$q%";
    $params = [$like, $like];
}

// Nombre total de résultats (pour la pagination)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM patients $where");
$stmt->execute($params);
$total = (int) $stmt->fetchColumn();
$nbPages = max(1, (int) ceil($total / $parPage));
if ($page > $nbPages) {
    $page   = $nbPages;
    $offset = ($page - 1) * $parPage;
}

// La liste de la page courante
$sql = "SELECT id, lastname, firstname, birthdate, phone, mail
        FROM patients $where
        ORDER BY lastname, firstname
        LIMIT $parPage OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$patients = $stmt->fetchAll();

$title = 'Patients';
require __DIR__ . '/includes/header.php';
?>

  <div class="flex items-center justify-between gap-2 mb-6">
    <h1 class="text-2xl font-bold">Patients</h1>
    <div class="flex flex-wrap justify-end gap-2">
      <a href="ajout-patient.php" class="btn-primary">+ Ajouter</a>
      <a href="ajout-patient-rendez-vous.php" class="btn-secondary">Patient + RDV</a>
    </div>
  </div>

  <?php if (isset($_GET['ok'])): ?>
    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-3 mb-4 rounded">
      Patient enregistré avec succès.
    </div>
  <?php endif; ?>
  <?php if (isset($_GET['supprime'])): ?>
    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-3 mb-4 rounded">
      Patient supprimé (ses rendez-vous aussi).
    </div>
  <?php endif; ?>

  <!-- Recherche -->
  <form method="get" class="flex gap-2 mb-4">
    <input type="text" name="q" value="<?= htmlspecialchars($q) ?>"
           placeholder="Rechercher un nom ou un prénom…" class="input">
    <button type="submit" class="btn-secondary">Rechercher</button>
    <?php if ($q !== ''): ?>
      <a href="liste-patients.php" class="btn-secondary">Réinitialiser</a>
    <?php endif; ?>
  </form>

  <div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-teal-700 text-white">
        <tr>
          <th class="p-3 text-left">Nom</th>
          <th class="p-3 text-left">Prénom</th>
          <th class="p-3 text-left hidden md:table-cell">Naissance</th>
          <th class="p-3 text-left hidden md:table-cell">Téléphone</th>
          <th class="p-3 text-right">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($patients as $p): ?>
        <tr class="border-b border-slate-100 hover:bg-slate-50">
          <td class="p-3 font-medium"><?= htmlspecialchars($p['lastname']) ?></td>
          <td class="p-3"><?= htmlspecialchars($p['firstname']) ?></td>
          <td class="p-3 hidden md:table-cell">
            <?= $p['birthdate'] ? date('d/m/Y', strtotime($p['birthdate'])) : '—' ?>
          </td>
          <td class="p-3 hidden md:table-cell"><?= htmlspecialchars($p['phone'] ?? '') ?></td>
          <td class="p-3 text-right whitespace-nowrap">
            <a href="profil-patient.php?id=<?= $p['id'] ?>"
               class="text-teal-700 hover:underline">Voir</a>
            <a href="../process/supprimer-patient.php?id=<?= $p['id'] ?>"
               onclick="return confirm('Supprimer ce patient ET ses rendez-vous ?')"
               class="text-red-600 hover:underline ml-3">Supprimer</a>
          </td>
        </tr>
        <?php endforeach; ?>

        <?php if (empty($patients)): ?>
        <tr>
          <td colspan="5" class="p-6 text-center text-slate-500">
            Aucun patient trouvé.
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <?php if ($nbPages > 1): ?>
  <div class="flex flex-wrap items-center justify-center gap-2 mt-6">
    <?php if ($page > 1): ?>
      <a href="liste-patients.php?q=<?= urlencode($q) ?>&page=<?= $page - 1 ?>"
         class="btn-secondary">← Précédent</a>
    <?php endif; ?>

    <span class="text-sm text-slate-500">Page <?= $page ?> / <?= $nbPages ?></span>

    <?php if ($page < $nbPages): ?>
      <a href="liste-patients.php?q=<?= urlencode($q) ?>&page=<?= $page + 1 ?>"
         class="btn-secondary">Suivant →</a>
    <?php endif; ?>
  </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>