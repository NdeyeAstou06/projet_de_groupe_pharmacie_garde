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

require_once __DIR__ . '/../includes/entete.php';
?>
<h1 class="h3 mb-4">Espace agent</h1>
<?php if (!$pharmacie): ?>
    <div class="alert alert-warning">Aucune pharmacie ne vous est encore assignée.</div>
<?php else: ?>
    <div class="card mb-4"><div class="card-body">
        <h2 class="h5"><?= htmlspecialchars($pharmacie['nom']) ?></h2>
        <p class="mb-0"><?= htmlspecialchars($pharmacie['adresse']) ?></p>
    </div></div>
    <?php if ($garde): ?>
        <div class="alert alert-success">Cette pharmacie est de garde du <?= htmlspecialchars($garde['date_debut']) ?> au <?= htmlspecialchars($garde['date_fin']) ?>.</div>
    <?php endif; ?>
    <a class="btn btn-primary" href="stock.php">Consulter le stock</a>
<?php endif; ?>
<?php 
require_once __DIR__ . '/../includes/pied.php';
 ?>