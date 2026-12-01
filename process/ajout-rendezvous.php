<?php
require __DIR__ . '/../utils/db.connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../public/ajout-rendezvous.php');
    exit;
}

$patient_id = (int) ($_POST['patient_id'] ?? 0);
// datetime-local envoie 2026-12-01T14:30 -> MySQL attend 2026-12-01 14:30
$datehour   = str_replace('T', ' ', $_POST['datehour'] ?? '');

if ($patient_id <= 0 || $datehour === '') {
    header('Location: ../public/ajout-rendezvous.php?erreur=champs');
    exit;
}

// Le patient existe-t-il vraiment ?
$check = $pdo->prepare("SELECT id FROM patients WHERE id = ?");
$check->execute([$patient_id]);
if (!$check->fetch()) {
    header('Location: ../public/ajout-rendezvous.php?erreur=patient');
    exit;
}

$stmt = $pdo->prepare(
    "INSERT INTO appointments (datehour, patient_id) VALUES (?, ?)"
);
$stmt->execute([$datehour, $patient_id]);

header('Location: ../public/liste-rendezvous.php?ok=1');
exit;
