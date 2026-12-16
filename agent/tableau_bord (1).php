<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/securite.php';
demanderRole('agent');
require_once __DIR__ . '/../config/connexion_pdo.php';

$utilisateurId = (int) $_SESSION['utilisateur']['id'];
$requete = $pdo->prepare(
    'SELECT p.id, p.nom, p.adresse
     FROM agents a JOIN pharmacies p ON p.id = a.pharmacie_id
     WHERE a.utilisateur_id = :id'
);
$requete->execute(['id' => $utilisateurId]);
$pharmacie = $requete->fetch();

$garde = null;
if ($pharmacie) {
    $requeteGarde = $pdo->prepare(
        'SELECT date_debut, date_fin
         FROM gardes
         WHERE pharmacie_id = :id
           AND date_debut <= CURRENT_DATE AND date_fin >= CURRENT_DATE
         ORDER BY date_debut DESC LIMIT 1'
    );
    $requeteGarde->execute(['id' => (int) $pharmacie['id']]);
    $garde = $requeteGarde->fetch();
}

$titrePage = 'Espace agent — Pharmacies de garde';
require_once __DIR__ . '/../includes/entete.php';
?>
<h1 class="h3 fw-bold mb-1">Espace agent</h1>
<p class="text-muted mb-4">Votre pharmacie, son stock et la garde en cours.</p>
<?php if (!$pharmacie): ?>
    <div class="alert alert-warning" role="alert"><i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i>Aucune pharmacie ne vous est encore assignée.</div>
<?php else: ?>
    <div class="card carte-pharmacie mb-4"><div class="card-body p-4 d-flex align-items-center gap-3">
        <span class="icone-pharmacie" aria-hidden="true"><i class="bi bi-shop"></i></span>
        <div>
            <h2 class="h5 fw-bold mb-1"><?= htmlspecialchars($pharmacie['nom']) ?></h2>
            <p class="text-muted mb-0"><i class="bi bi-geo-alt me-1" aria-hidden="true"></i><?= htmlspecialchars($pharmacie['adresse']) ?></p>
        </div>
    </div></div>
    <?php if ($garde): ?>
        <div class="alert alert-success" role="alert"><span class="badge badge-garde me-2">De garde</span>Cette pharmacie est de garde du <?= htmlspecialchars((new DateTimeImmutable($garde['date_debut']))->format('d/m/Y')) ?> au <?= htmlspecialchars((new DateTimeImmutable($garde['date_fin']))->format('d/m/Y')) ?>.</div>
    <?php endif; ?>
    <a class="btn btn-primary" href="stock.php"><i class="bi bi-boxes me-1" aria-hidden="true"></i>Consulter le stock</a>
<?php endif; ?>
<?php 
require_once __DIR__ . '/../includes/pied.php';
 ?>