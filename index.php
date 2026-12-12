<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/securite.php';
require_once __DIR__ . '/config/connexion_pdo.php';

$aujourdHui = (new DateTimeImmutable())->format('Y-m-d');
$requeteGarde = $pdo->prepare(
    'SELECT g.date_debut, g.date_fin, p.nom, p.adresse, p.telephone,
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

require_once __DIR__ . '/includes/entete.php';
?>
<section class="hero-garde p-4 p-md-5 mb-4 rounded text-white">
    <p class="text-uppercase fw-semibold mb-2">Pharmacie de garde cette semaine</p>
    <?php if ($garde): ?>
        <h1 class="display-6"><?= htmlspecialchars($garde['nom']) ?></h1>
        <p class="mb-1"><strong>Adresse :</strong> <?= htmlspecialchars($garde['adresse']) ?></p>
        <p class="mb-1"><strong>Téléphone :</strong> <?= htmlspecialchars($garde['telephone'] ?: 'Non renseigné') ?></p>
        <p class="mb-0"><strong>Propriétaire :</strong> <?= htmlspecialchars($garde['proprietaire_prenom'] . ' ' . $garde['proprietaire_nom']) ?></p>
    <?php else: ?>
        <h1 class="h3">Aucune pharmacie de garde publiée pour cette semaine</h1>
    <?php endif; ?>
</section>

<section>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3">
        <h2 class="h4 mb-3 mb-md-0">Liste des pharmacies</h2>
        <form class="d-flex" method="get" action="index.php">
            <input class="form-control me-2" type="search" name="q" value="<?= htmlspecialchars($recherche) ?>" placeholder="Nom ou adresse">
            <button class="btn btn-success" type="submit">Rechercher</button>
        </form>
    </div>
    <div class="row g-3">
        <?php foreach ($pharmacies as $pharmacie): ?>
            <div class="col-md-6 col-lg-4">
                <article class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h3 class="h5 card-title"><?= htmlspecialchars($pharmacie['nom']) ?></h3>
                        <p class="card-text mb-1"><?= htmlspecialchars($pharmacie['adresse']) ?></p>
                        <p class="card-text mb-1"><?= htmlspecialchars($pharmacie['telephone'] ?: 'Téléphone non renseigné') ?></p>
                        <p class="card-text small text-muted">
                            Propriétaire : <?= htmlspecialchars($pharmacie['proprietaire_prenom'] . ' ' . $pharmacie['proprietaire_nom']) ?>
                        </p>
                        <a class="stretched-link" href="info.php?id=<?= (int) $pharmacie['id'] ?>" aria-label="Voir <?= htmlspecialchars($pharmacie['nom']) ?>"></a>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
        <?php if (!$pharmacies): ?>
            <div class="col-12"><div class="alert alert-info">Aucune pharmacie ne correspond à votre recherche.</div></div>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/pied.php'; ?>