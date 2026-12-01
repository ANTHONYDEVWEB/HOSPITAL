<?php
require __DIR__ . '/../utils/db.connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../public/liste-patients.php');
    exit;
}

$id        = (int) ($_POST['id'] ?? 0);
$lastname  = trim($_POST['lastname'] ?? '');
$firstname = trim($_POST['firstname'] ?? '');
$birthdate = $_POST['birthdate'] ?? '';
$phone     = trim($_POST['phone'] ?? '');
$mail      = trim($_POST['mail'] ?? '');

if ($id <= 0 || $lastname === '' || $firstname === '') {
    header('Location: ../public/profil-patient.php?id=' . $id . '&erreur=champs');
    exit;
}

$stmt = $pdo->prepare(
    "UPDATE patients
     SET lastname = ?, firstname = ?, birthdate = ?, phone = ?, mail = ?
     WHERE id = ?"
);
$stmt->execute([
    $lastname,
    $firstname,
    $birthdate ?: null,
    $phone ?: null,
    $mail ?: null,
    $id,
]);

header('Location: ../public/profil-patient.php?id=' . $id . '&ok=1');
exit;
