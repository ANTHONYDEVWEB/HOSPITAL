<?php
require __DIR__ . '/../utils/db.connect.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: ../public/liste-patients.php');
    exit;
}

// La clé étrangère ON DELETE CASCADE supprime aussi ses rendez-vous
$stmt = $pdo->prepare("DELETE FROM patients WHERE id = ?");
$stmt->execute([$id]);

header('Location: ../public/liste-patients.php?supprime=1');
exit;
