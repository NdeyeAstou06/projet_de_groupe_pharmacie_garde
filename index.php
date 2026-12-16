<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/securite.php';
require_once __DIR__ . '/config/connexion_pdo.php';

$aujourdHui = (new DateTimeImmutable())->format('Y-m-d');
$requeteGarde = $pdo->prepare(
    'SELECT g.date_debut, g.date_fin, g.pharmacie_id AS garde_pharmacie_id, p.nom, p.adresse, p.telephone,
            u.nom AS proprietaire_nom, u.prenom AS proprietaire_prenom
     FROM gardes g
     JOIN pharmacies p ON p.id = g.pharmacie_id
     JOIN utilisateurs u ON u.id = p.proprietaire_id
     WHERE g.date_debut <= :aujourd_hui AND g.date_fin >= :aujourd_hui
     ORDER BY g.date_debut DESC
     LIMIT 1'
);
$requeteGarde->execute(['aujourd_hui' => $aujourdHui]);
$garde = $requeteGarde->fetch();

$recherche = trim($_GET['q'] ?? '');
$parametres = [];
$sql = 'SELECT p.id, p.nom, p.adresse, p.telephone,
               u.nom AS proprietaire_nom, u.prenom AS proprietaire_prenom
        FROM pharmacies p
        JOIN utilisateurs u ON u.id = p.proprietaire_id';
if ($recherche !== '') {
    $sql .= ' WHERE p.nom ILIKE :recherche
              OR p.adresse ILIKE :recherche';
    $parametres['recherche'] = '%' . $recherche . '%';
}
$sql .= ' ORDER BY p.nom';
$requete = $pdo->prepare($sql);
$requete->execute($parametres);
$pharmacies = $requete->fetchAll();

$titrePage = 'Accueil — Pharmacies de garde de Diamniadio';
require_once __DIR__ . '/includes/entete.php';
?>
<section class="hero-garde p-4 p-md-5 mb-4 mb-md-5 text-white">
    <i class="bi bi-plus-lg hero-croix" aria-hidden="true"></i>
    <?php if ($garde): ?>
        <span class="badge badge-garde text-uppercase mb-3"><i class="bi bi-calendar2-week me-1" aria-hidden="true"></i>De garde cette semaine</span>
        <h1 class="display-6 fw-bold mb-3"><?= htmlspecialchars($garde['nom']) ?></h1>
        <p class="mb-1"><i class="bi bi-geo-alt-fill me-2" aria-hidden="true"></i><strong>Adresse :</strong> <?= htmlspecialchars($garde['adresse']) ?></p>
        <p class="mb-1"><i class="bi bi-telephone-fill me-2" aria-hidden="true"></i><strong>Téléphone :</strong> <?= htmlspecialchars($garde['telephone'] ?: 'Non renseigné') ?></p>
        <p class="mb-1"><i class="bi bi-person-fill me-2" aria-hidden="true"></i><strong>Propriétaire :</strong> <?= htmlspecialchars($garde['proprietaire_prenom'] . ' ' . $garde['proprietaire_nom']) ?></p>
        <p class="mb-4"><i class="bi bi-calendar-event me-2" aria-hidden="true"></i><strong>Période :</strong> du <?= htmlspecialchars((new DateTimeImmutable($garde['date_debut']))->format('d/m/Y')) ?> au <?= htmlspecialchars((new DateTimeImmutable($garde['date_fin']))->format('d/m/Y')) ?></p>
        <div class="d-flex flex-wrap gap-2">
            <?php if ($garde['telephone']): ?>
                <a class="btn btn-light btn-garde-secondaire" href="tel:<?= htmlspecialchars(preg_replace('/[^0-9+]/', '', $garde['telephone'])) ?>"><i class="bi bi-telephone-fill me-1" aria-hidden="true"></i>Appeler</a>
            <?php endif; ?>
            <a class="btn btn-outline-light btn-garde-secondaire" href="info.php?id=<?= (int) $garde['garde_pharmacie_id'] ?>"><i class="bi bi-info-circle me-1" aria-hidden="true"></i>Voir la fiche</a>
        </div>
    <?php else: ?>
        <span class="badge badge-garde text-uppercase mb-3"><i class="bi bi-calendar2-week me-1" aria-hidden="true"></i>Pharmacie de garde</span>
        <h1 class="display-6 fw-bold mb-0">Aucune pharmacie de garde publiée pour cette semaine</h1>
    <?php endif; ?>
</section>

<section id="liste-pharmacies">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
        <div>
            <h2 class="h4 fw-bold mb-1">Liste des pharmacies</h2>
            <p class="text-muted small mb-0"><?= count($pharmacies) ?> pharmacie<?= count($pharmacies) > 1 ? 's' : '' ?> à Diamniadio</p>
        </div>
        <form class="form-recherche" method="get" action="index.php" role="search">
            <label class="visually-hidden" for="recherche">Rechercher une pharmacie par nom ou adresse</label>
            <input class="form-control" id="recherche" type="search" name="q" value="<?= htmlspecialchars($recherche) ?>" placeholder="Nom ou adresse" autocomplete="off">
            <button class="btn btn-success" type="submit"><i class="bi bi-search me-1" aria-hidden="true"></i>Rechercher</button>
        </form>
    </div>
    <div class="row g-3">
        <?php foreach ($pharmacies as $pharmacie): ?>
            <div class="col-md-6 col-lg-4">
                <article class="card carte-pharmacie h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex align-items-start gap-3 mb-3">
                            <span class="icone-pharmacie" aria-hidden="true"><i class="bi bi-shop"></i></span>
                            <div class="flex-grow-1">
                                <h3 class="h5 card-title fw-bold mb-1"><?= htmlspecialchars($pharmacie['nom']) ?></h3>
                                <?php if ($garde && (int) $garde['garde_pharmacie_id'] === (int) $pharmacie['id']): ?>
                                    <span class="badge badge-garde"><i class="bi bi-clock-history me-1" aria-hidden="true"></i>De garde cette semaine</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <p class="card-text mb-1"><i class="bi bi-geo-alt me-2 text-success" aria-hidden="true"></i><?= htmlspecialchars($pharmacie['adresse']) ?></p>
                        <p class="card-text mb-1"><i class="bi bi-telephone me-2 text-success" aria-hidden="true"></i><?= htmlspecialchars($pharmacie['telephone'] ?: 'Téléphone non renseigné') ?></p>
                        <p class="card-text small text-muted mb-3">
                            <i class="bi bi-person me-1" aria-hidden="true"></i>Propriétaire : <?= htmlspecialchars($pharmacie['proprietaire_prenom'] . ' ' . $pharmacie['proprietaire_nom']) ?>
                        </p>
                        <div class="mt-auto d-flex flex-wrap align-items-center gap-2">
                            <span class="lien-carte">Voir la fiche <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
                            <?php if ($pharmacie['telephone']): ?>
                                <a class="lien-carte btn btn-outline-success btn-sm ms-auto" href="tel:<?= htmlspecialchars(preg_replace('/[^0-9+]/', '', $pharmacie['telephone'])) ?>" aria-label="Appeler <?= htmlspecialchars($pharmacie['nom']) ?>"><i class="bi bi-telephone-fill me-1" aria-hidden="true"></i>Appeler</a>
                            <?php endif; ?>
                        </div>
                        <a class="stretched-link" href="info.php?id=<?= (int) $pharmacie['id'] ?>" aria-label="Voir la fiche de <?= htmlspecialchars($pharmacie['nom']) ?>"></a>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
        <?php if (!$pharmacies): ?>
            <div class="col-12">
                <div class="etat-vide text-center p-5">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <p class="fw-semibold mt-3 mb-1">Aucune pharmacie ne correspond à votre recherche.</p>
                    <?php if ($recherche !== ''): ?>
                        <a class="btn btn-success btn-sm" href="index.php#liste-pharmacies"><i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i>Réinitialiser la recherche</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/pied.php'; ?>