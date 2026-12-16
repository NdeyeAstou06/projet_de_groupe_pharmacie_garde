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

$titrePage = 'Administration — Pharmacies de garde de Diamniadio';
require_once __DIR__ . '/../includes/entete.php';
?>
<h1 class="h3 fw-bold mb-1">Tableau de bord administrateur</h1>
<p class="text-muted mb-4">Vue d’ensemble des pharmacies et de la garde en cours.</p>
<div class="row g-3 mb-4">
    <div class="col-sm-4"><div class="card stat-carte text-center p-4 h-100"><span class="icone-stat mx-auto mb-2" aria-hidden="true"><i class="bi bi-shop"></i></span><strong class="fs-3"><?= $nombrePharmacies ?></strong><div class="fw-semibold text-muted">Pharmacies</div></div></div>
    <div class="col-sm-4"><div class="card stat-carte text-center p-4 h-100"><span class="icone-stat mx-auto mb-2" aria-hidden="true"><i class="bi bi-person-badge"></i></span><strong class="fs-3"><?= $nombreProprietaires ?></strong><div class="fw-semibold text-muted">Propriétaires</div></div></div>
    <div class="col-sm-4"><div class="card stat-carte text-center p-4 h-100"><span class="icone-stat mx-auto mb-2" aria-hidden="true"><i class="bi bi-people"></i></span><strong class="fs-3"><?= $nombreAgents ?></strong><div class="fw-semibold text-muted">Agents</div></div></div>
</div>
<div class="card mb-4">
    <div class="card-body p-4">
        <h2 class="h5 fw-bold"><i class="bi bi-calendar2-week me-2 text-success" aria-hidden="true"></i>Garde actuelle</h2>
        <?php if ($garde): ?>
            <p class="mb-0"><span class="badge badge-garde me-2">En cours</span><strong><?= htmlspecialchars($garde['nom']) ?></strong> du <?= htmlspecialchars((new DateTimeImmutable($garde['date_debut']))->format('d/m/Y')) ?> au <?= htmlspecialchars((new DateTimeImmutable($garde['date_fin']))->format('d/m/Y')) ?></p>
        <?php else: ?>
            <p class="text-muted mb-0"><i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>Aucune garde publiée pour aujourd'hui.</p>
        <?php endif; ?>
    </div>
</div>
<div class="d-flex flex-wrap gap-2">
    <a class="btn btn-success" href="ajouter_pharmacie.php"><i class="bi bi-plus-circle me-1" aria-hidden="true"></i>Ajouter une pharmacie</a>
    <a class="btn btn-primary" href="publier_garde.php"><i class="bi bi-calendar2-week me-1" aria-hidden="true"></i>Publier une garde</a>
    <a class="btn btn-outline-secondary" href="../exports_CSV/export_pharcie.php"><i class="bi bi-download me-1" aria-hidden="true"></i>Exporter les pharmacies</a>
    <a class="btn btn-outline-secondary" href="../exports_CSV/export_garde.php"><i class="bi bi-download me-1" aria-hidden="true"></i>Exporter les gardes</a>
</div>
<?php require_once __DIR__ . '/../includes/pied.php'; ?>