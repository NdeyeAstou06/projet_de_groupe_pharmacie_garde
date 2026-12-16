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

$gardeActuelle = null;
if ($pharmacie) {
    $requeteGarde = $pdo->prepare(
        'SELECT date_debut, date_fin FROM gardes
         WHERE pharmacie_id = :id AND date_debut <= CURRENT_DATE AND date_fin >= CURRENT_DATE
         ORDER BY date_debut DESC LIMIT 1'
    );
    $requeteGarde->execute(['id' => $id]);
    $gardeActuelle = $requeteGarde->fetch() ?: null;
}

$titrePage = $pharmacie ? $pharmacie['nom'] . ' — Pharmacies de garde de Diamniadio' : 'Pharmacie introuvable — Pharmacies de garde';
require_once __DIR__ . '/includes/entete.php';

if (!$pharmacie): ?>
    <div class="etat-vide text-center p-5" role="alert">
        <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
        <p class="fw-semibold mt-3 mb-3">Cette pharmacie n'existe pas.</p>
        <a class="btn btn-success" href="index.php#liste-pharmacies"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Retour aux pharmacies</a>
    </div>
<?php else: ?>
    <p class="mb-3"><a class="lien-carte" href="index.php#liste-pharmacies"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Retour aux pharmacies</a></p>
    <article class="card">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 mb-4">
                <span class="icone-pharmacie icone-stat" aria-hidden="true"><i class="bi bi-shop"></i></span>
                <div>
                    <h1 class="h3 fw-bold mb-1"><?= htmlspecialchars($pharmacie['nom']) ?></h1>
                    <?php if ($gardeActuelle): ?>
                        <span class="badge badge-garde"><i class="bi bi-clock-history me-1" aria-hidden="true"></i>De garde cette semaine (jusqu’au <?= htmlspecialchars((new DateTimeImmutable($gardeActuelle['date_fin']))->format('d/m/Y')) ?>)</span>
                    <?php endif; ?>
                </div>
            </div>
            <ul class="list-unstyled mb-4">
                <li class="mb-2"><i class="bi bi-geo-alt-fill me-2 text-success" aria-hidden="true"></i><strong>Adresse :</strong> <?= htmlspecialchars($pharmacie['adresse']) ?></li>
                <li class="mb-2"><i class="bi bi-telephone-fill me-2 text-success" aria-hidden="true"></i><strong>Téléphone :</strong> <?= htmlspecialchars($pharmacie['telephone'] ?: 'Non renseigné') ?></li>
                <li><i class="bi bi-person-fill me-2 text-success" aria-hidden="true"></i><strong>Propriétaire :</strong> <?= htmlspecialchars($pharmacie['proprietaire_prenom'] . ' ' . $pharmacie['proprietaire_nom']) ?></li>
            </ul>
            <div class="d-flex flex-wrap gap-2">
                <?php if ($pharmacie['telephone']): ?>
                    <a class="btn btn-success" href="tel:<?= htmlspecialchars(preg_replace('/[^0-9+]/', '', $pharmacie['telephone'])) ?>"><i class="bi bi-telephone-fill me-1" aria-hidden="true"></i>Appeler la pharmacie</a>
                <?php endif; ?>
                <a class="btn btn-outline-success" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&amp;query=<?= urlencode($pharmacie['nom'] . ' ' . $pharmacie['adresse'] . ' Diamniadio') ?>"><i class="bi bi-signpost-split me-1" aria-hidden="true"></i>Voir sur la carte</a>
            </div>
        </div>
    </article>
<?php endif;
require_once __DIR__ . '/includes/pied.php';