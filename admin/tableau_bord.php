<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/securite.php';
demanderRole('administrateur');
require_once __DIR__ . '/../config/connexion_pdo.php';

$nombrePharmacies = (int) $pdo->query('SELECT COUNT(*) FROM pharmacies')->fetchColumn();
$nombreProprietaires = (int) $pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role = 'proprietaire'")->fetchColumn();
$nombreAgents = (int) $pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role = 'agent'")->fetchColumn();
$gardeActuelle = $pdo->prepare(
    'SELECT p.nom, g.date_debut, g.date_fin
     FROM gardes g JOIN pharmacies p ON p.id = g.pharmacie_id
     WHERE g.date_debut <= CURRENT_DATE AND g.date_fin >= CURRENT_DATE
     ORDER BY g.date_debut DESC LIMIT 1'
);
$gardeActuelle->execute();
$garde = $gardeActuelle->fetch();

require_once __DIR__ . '/../includes/entete.php';
?>
<h1 class="h3 mb-4">Tableau de bord administrateur</h1>
<div class="row g-3 mb-4">
    <div class="col-sm-4"><div class="card text-center p-3"><strong class="fs-3"><?= $nombrePharmacies ?></strong><div>Pharmacies</div></div></div>
    <div class="col-sm-4"><div class="card text-center p-3"><strong class="fs-3"><?= $nombreProprietaires ?></strong><div>Propriétaires</div></div></div>
    <div class="col-sm-4"><div class="card text-center p-3"><strong class="fs-3"><?= $nombreAgents ?></strong><div>Agents</div></div></div>
</div>
<div class="card mb-4">
    <div class="card-body">
        <h2 class="h5">Garde actuelle</h2>
        <?php if ($garde): ?>
            <p class="mb-0"><strong><?= htmlspecialchars($garde['nom']) ?></strong> du <?= htmlspecialchars($garde['date_debut']) ?> au <?= htmlspecialchars($garde['date_fin']) ?></p>
        <?php else: ?>
            <p class="text-muted mb-0">Aucune garde publiée pour aujourd'hui.</p>
        <?php endif; ?>
    </div>
</div>
<div class="d-flex flex-wrap gap-2">
    <a class="btn btn-success" href="ajouter_pharmacie.php">Ajouter une pharmacie</a>
    <a class="btn btn-primary" href="publier_garde.php">Publier une garde</a>
    <a class="btn btn-outline-secondary" href="../exports_CSV/export_pharcie.php">Exporter les pharmacies</a>
    <a class="btn btn-outline-secondary" href="../exports_CSV/export_garde.php">Exporter les gardes</a>
</div>
<?php require_once __DIR__ . '/../includes/pied.php'; ?>