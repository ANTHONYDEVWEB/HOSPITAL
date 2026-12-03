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
    <!-- Tom Select : liste deroulante avec recherche -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2/dist/css/tom-select.css">
  <style>
    /* accorde Tom Select au style du site */
    .ts-wrapper .ts-control {
      border: 1px solid #e2e8f0;
      border-radius: 0.5rem;
      padding: 0.5rem 0.75rem;
      min-height: 46px;
      box-shadow: none;
    }
    .ts-wrapper.focus .ts-control {
      border-color: #0f766e;
      box-shadow: 0 0 0 3px rgba(15, 118, 110, .15);
    }
    .ts-dropdown {
      border-radius: 0.5rem;
      border-color: #e2e8f0;
      margin-top: 4px;
    }
    .ts-dropdown .option.active,
    .ts-dropdown .option:hover {
      background: #f0fdfa;
      color: #0f766e;
    }
  </style>
  <style>
    /* Menu responsive*/

    .nav-desktop { display: none; }        /* cache en mobile */
    #menu-btn    { display: inline-flex; } /* burger visible en mobile */

    @media (min-width: 768px) {
      .nav-desktop { display: flex; }      /* menu visible en desktop/tablette */
      #menu-btn    { display: none; }      /* burger cache */
    }

    #menu-btn {
      align-items: center;
      justify-content: center;
      width: 44px;
      height: 44px;
      padding: 0;
      border: 0;
      border-radius: 12px;
      background: #0f766e;              
      color: #ffffff;
      cursor: pointer;
    }
    #menu-btn:hover { background: #115e59; }

    #menu-mobile { border-top: 1px solid #f1f5f9; background: #ffffff; }
    #menu-mobile.hidden { display: none; } /* ferme par defaut */
    #menu-mobile a {
      display: block;
      padding: 12px;
      border-radius: 8px;
      font-weight: 500;
      color: #334155;
    }
    #menu-mobile a:hover { background: #f8fafc; color: #0f766e; }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

  <header class="bg-white border-b border-slate-100 sticky top-0 z-20">
    <div class="max-w-5xl mx-auto px-4 h-16 flex items-center justify-between gap-4">

      <a href="index.php" class="flex items-center gap-2 font-bold text-lg text-teal-800">
        <span class="w-8 h-8 rounded-lg bg-teal-700 text-white grid place-items-center text-base">+</span>
        Hospital
      </a>

      <nav class="nav-desktop items-center gap-1">
        <a href="index.php" class="nav-link">Accueil</a>
        <a href="liste-patients.php" class="nav-link">Patients</a>
        <a href="liste-rendezvous.php" class="nav-link">Rendez-vous</a>
      </nav>

      <button id="menu-btn" type="button"
              aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="menu-mobile">
        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
          <path d="M4 7h16M4 12h16M4 17h16"/>
        </svg>
      </button>
    </div>

    <nav id="menu-mobile" class="hidden">
      <div class="max-w-5xl mx-auto px-2 py-2 flex flex-col">
        <a href="index.php">Accueil</a>
        <a href="liste-patients.php">Patients</a>
        <a href="liste-rendezvous.php">Rendez-vous</a>
      </div>
    </nav>
  </header>

  <main class="flex-1">