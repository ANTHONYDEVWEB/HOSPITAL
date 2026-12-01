<?php
require __DIR__ . '/../utils/db.connect.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: ../public/liste-rendezvous.php');
    exit;
}

$stmt = $pdo->prepare("DELETE FROM appointments WHERE id = ?");
$stmt->execute([$id]);

header('Location: ../public/liste-rendezvous.php?supprime=1');
exit;
