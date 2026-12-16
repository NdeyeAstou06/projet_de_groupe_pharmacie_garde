<?php
$script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
$dossierScript = dirname($script);
$racineProjet = in_array(basename($dossierScript), ['admin', 'proprietaire', 'agent'], true)
    ? dirname($dossierScript)
    : $dossierScript;
$cheminBase = ($racineProjet === '/' || $racineProjet === '.' || $racineProjet === '') ? '/' : rtrim($racineProjet, '/') . '/';
$role = $_SESSION['utilisateur']['role'] ?? null;
$dossierRole = $role === 'administrateur' ? 'admin' : $role;
$pageActuelle = basename($_SERVER['SCRIPT_NAME'] ?? '');
$titrePage = $titrePage ?? 'Pharmacies de garde - Diamniadio';
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Trouvez la pharmacie de garde de la semaine à Diamniadio : adresse, téléphone et propriétaire, sans créer de compte.">
    <meta name="theme-color" content="#06392a">
    <title><?= htmlspecialchars($titrePage) ?></title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%230b8a5f'/%3E%3Cpath d='M26 12h12v14h14v12H38v14H26V38H12V26h14z' fill='white'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= $cheminBase ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-principale navbar-expand-lg navbar-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= $cheminBase ?>index.php">
            <span class="marque-logo" aria-hidden="true"><i class="bi bi-plus-lg"></i></span>
            Pharmacies de Diamniadio
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navigation" aria-controls="navigation" aria-expanded="false" aria-label="Ouvrir le menu de navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navigation">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link<?= $pageActuelle === 'index.php' ? ' active' : '' ?>"<?= $pageActuelle === 'index.php' ? ' aria-current="page"' : '' ?> href="<?= $cheminBase ?>index.php"><i class="bi bi-house-door me-1" aria-hidden="true"></i>Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $cheminBase ?>index.php#liste-pharmacies"><i class="bi bi-shop me-1" aria-hidden="true"></i>Pharmacies</a></li>
                <?php if ($role): ?>
                    <li class="nav-item"><a class="nav-link<?= $pageActuelle === 'tableau_bord.php' ? ' active' : '' ?>"<?= $pageActuelle === 'tableau_bord.php' ? ' aria-current="page"' : '' ?> href="<?= $cheminBase ?><?= $dossierRole ?>/tableau_bord.php"><i class="bi bi-speedometer2 me-1" aria-hidden="true"></i>Mon espace</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $cheminBase ?>deconnexion.php"><i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i>Déconnexion</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link<?= $pageActuelle === 'connexion.php' ? ' active' : '' ?>"<?= $pageActuelle === 'connexion.php' ? ' aria-current="page"' : '' ?> href="<?= $cheminBase ?>connexion.php"><i class="bi bi-person-circle me-1" aria-hidden="true"></i>Connexion</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container my-4 my-md-5">
