<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/securite.php';
demanderRole('proprietaire');
require_once __DIR__ . '/../config/connexion_pdo.php';

$ownerId = (int) $_SESSION['utilisateur']['id'];
$pharmacies = $pdo->prepare('SELECT id, nom, adresse FROM pharmacies WHERE proprietaire_id = :id ORDER BY nom');
$pharmacies->execute(['id' => $ownerId]);
$liste = $pharmacies->fetchAll();

$gardeActuelle = $pdo->prepare(
    'SELECT p.nom, g.date_debut, g.date_fin
     FROM gardes g JOIN pharmacies p ON p.id = g.pharmacie_id
     WHERE p.proprietaire_id = :id
       AND g.date_debut <= CURRENT_DATE AND g.date_fin >= CURRENT_DATE
     ORDER BY g.date_debut DESC LIMIT 1'
);
$gardeActuelle->execute(['id' => $ownerId]);
$garde = $gardeActuelle->fetch();

require_once __DIR__ . '/../includes/entete.php';
?>
<h1 class="h3 mb-4">Espace propriétaire</h1>
<div class="row g-3 mb-4">
    <?php foreach ($liste as $pharmacie): ?>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5"><?= htmlspecialchars($pharmacie['nom']) ?></h2>
                    <p class="mb-0"><?= htmlspecialchars($pharmacie['adresse']) ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<div class="card mb-4">
    <div class="card-body">
        <h2 class="h5">Pharmacie de garde</h2>
        <?php if ($garde): ?>
            <p class="mb-0"><strong><?= htmlspecialchars($garde['nom']) ?></strong> du <?= htmlspecialchars($garde['date_debut']) ?> au <?= htmlspecialchars($garde['date_fin']) ?></p>
        <?php else: ?>
            <p class="text-muted mb-0">Aucune de vos pharmacies n'est de garde actuellement.</p>
        <?php endif; ?>
    </div>
</div>
<div class="d-flex flex-wrap gap-2">
    <a class="btn btn-success" href="ajouter_pharmacie.php">Ajouter un médicament acheté</a>
    <a class="btn btn-primary" href="stock.php">Consulter mon stock</a>
    <a class="btn btn-outline-secondary" href="../exports_CSV/export_stock.php">Exporter le stock</a>
</div>
<?php require_once __DIR__ . '/../includes/pied.php'; ?>