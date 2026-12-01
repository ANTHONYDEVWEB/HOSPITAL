<?php
$title = $title ?? 'Hospital';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title) ?> — Hospital</title>
  <link rel="stylesheet" href="../assets/styles/style.css">
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

  <header class="bg-white border-b border-slate-100 sticky top-0 z-10">
    <div class="max-w-5xl mx-auto px-4 h-16 flex items-center justify-between">
      <a href="index.php" class="flex items-center gap-2 font-bold text-lg text-teal-800">
        <span class="w-8 h-8 rounded-lg bg-teal-700 text-white grid place-items-center text-base">+</span>
        Hospital
      </a>
      <nav class="flex items-center gap-1">
        <a href="index.php" class="nav-link">Accueil</a>
        <a href="liste-patients.php" class="nav-link">Patients</a>
        <a href="liste-rendez-vous.php" class="nav-link">Rendez-vous</a>
      </nav>
    </div>
  </header>

  <main class="flex-1">