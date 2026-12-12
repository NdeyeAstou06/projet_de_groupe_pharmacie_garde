<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/securite.php';
require_once __DIR__ . '/config/connexion_pdo.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}
$requete = $pdo->prepare(
    'SELECT p.*, u.nom AS proprietaire_nom, u.prenom AS proprietaire_prenom
     FROM pharmacies p
     JOIN utilisateurs u ON u.id = p.proprietaire_id
     WHERE p.id = :id'
);
$requete->execute(['id' => $id]);
$pharmacie = $requete->fetch();
require_once __DIR__ . '/includes/entete.php';

if (!$pharmacie): ?>
    <div class="alert alert-warning">Cette pharmacie n'existe pas.</div>
<?php else: ?>
    <article class="card shadow-sm">
        <div class="card-body">
            <h1 class="h3"><?= htmlspecialchars($pharmacie['nom']) ?></h1>
            <p><strong>Adresse :</strong> <?= htmlspecialchars($pharmacie['adresse']) ?></p>
            <p><strong>Téléphone :</strong> <?= htmlspecialchars($pharmacie['telephone'] ?: 'Non renseigné') ?></p>
            <p><strong>Propriétaire :</strong> <?= htmlspecialchars($pharmacie['proprietaire_prenom'] . ' ' . $pharmacie['proprietaire_nom']) ?></p>
        </div>
    </article>
<?php endif;
require_once __DIR__ . '/includes/pied.php';