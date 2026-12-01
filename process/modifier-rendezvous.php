<?php
require __DIR__ . '/../utils/db.connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../public/liste-rendezvous.php');
    exit;
}

$id         = (int) ($_POST['id'] ?? 0);
$patient_id = (int) ($_POST['patient_id'] ?? 0);
$datehour   = str_replace('T', ' ', $_POST['datehour'] ?? '');

if ($id <= 0 || $patient_id <= 0 || $datehour === '') {
    header('Location: ../public/rendezvous.php?id=' . $id . '&erreur=champs');
    exit;
}

$stmt = $pdo->prepare(
    "UPDATE appointments SET datehour = ?, patient_id = ? WHERE id = ?"
);
$stmt->execute([$datehour, $patient_id, $id]);

header('Location: ../public/rendezvous.php?id=' . $id . '&ok=1');
exit;
