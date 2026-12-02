<?php
require __DIR__ . '/../utils/db.connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../public/ajout-patient.php');
    exit;
}

$lastname  = trim($_POST['lastname'] ?? '');
$firstname = trim($_POST['firstname'] ?? '');
$birthdate = $_POST['birthdate'] ?? '';
$phone     = trim($_POST['phone'] ?? '');
$mail      = trim($_POST['mail'] ?? '');

// Champs obligatoires : nom, prénom, date de naissance, email
if ($lastname === '' || $firstname === '' || $birthdate === '' || $mail === '') {
    header('Location: ../public/ajout-patient.php?erreur=champs');
    exit;
}

// L'email doit avoir un format valide (texte@domaine.ext)
if (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../public/ajout-patient.php?erreur=mail');
    exit;
}

$stmt = $pdo->prepare(
    "INSERT INTO patients (lastname, firstname, birthdate, phone, mail)
     VALUES (?, ?, ?, ?, ?)"
);
$stmt->execute([
    $lastname,
    $firstname,
    $birthdate,
    $phone !== '' ? $phone : null,   // téléphone facultatif
    $mail,
]);

header('Location: ../public/liste-patients.php?ok=1');
exit;