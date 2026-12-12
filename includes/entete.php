<?php
$cheminBase = '/';
$role = $_SESSION['utilisateur']['role'] ?? null;
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pharmacies de garde - Diamniadio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= $cheminBase ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= $cheminBase ?>index.php">Pharmacies de Diamniadio</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navigation">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="<?= $cheminBase ?>index.php">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $cheminBase ?>info.php">Pharmacies</a></li>
                <?php if ($role): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= $cheminBase ?><?= $role ?>/tableau_bord.php">Mon espace</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $cheminBase ?>deconnexion.php">Déconnexion</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= $cheminBase ?>connexion.php">Connexion</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container my-4">