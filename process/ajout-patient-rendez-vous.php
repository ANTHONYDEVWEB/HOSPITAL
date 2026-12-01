<?php
require __DIR__ . '/../utils/db.connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../public/ajout-patient-rendez-vous.php');
    exit;
}

$lastname  = trim($_POST['lastname'] ?? '');
$firstname = trim($_POST['firstname'] ?? '');
$birthdate = $_POST['birthdate'] ?? '';
$phone     = trim($_POST['phone'] ?? '');
$mail      = trim($_POST['mail'] ?? '');
$datehour  = str_replace('T', ' ', $_POST['datehour'] ?? '');

if ($lastname === '' || $firstname === '' || $datehour === '') {
    header('Location: ../public/ajout-patient-rendez-vous.php?erreur=champs');
    exit;
}

// Transaction : soit les deux INSERT passent, soit aucun (pas de patient orphelin)
try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "INSERT INTO patients (lastname, firstname, birthdate, phone, mail)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->execute([
        $lastname,
        $firstname,
        $birthdate ?: null,
        $phone ?: null,
        $mail ?: null,
    ]);

    $patient_id = (int) $pdo->lastInsertId();

    $stmt = $pdo->prepare(
        "INSERT INTO appointments (datehour, patient_id) VALUES (?, ?)"
    );
    $stmt->execute([$datehour, $patient_id]);

    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    header('Location: ../public/ajout-patient-rendez-vous.php?erreur=echec');
    exit;
}

header('Location: ../public/liste-patients.php?ok=1');
exit;
