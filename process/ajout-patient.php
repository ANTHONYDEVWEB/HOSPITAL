<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../public/ajout-patient.php');
    exit;
}

$lastname  = htmlspecialchars(trim($_POST['lastname'] ?? ''));
$firstname = htmlspecialchars(trim($_POST['firstname'] ?? ''));
$birthdate = htmlspecialchars($_POST['birthdate'] ?? '');
$phone     = htmlspecialchars(trim($_POST['phone'] ?? ''));
$mail      = htmlspecialchars(trim($_POST['mail'] ?? ''));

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

require __DIR__ . '/../utils/db.connect.php';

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