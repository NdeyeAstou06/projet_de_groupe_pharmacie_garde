<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/securite.php';
demanderRole('proprietaire');
require_once __DIR__ . '/../config/connexion_pdo.php';

$ownerId = (int) $_SESSION['utilisateur']['id'];
$pharmacies = $pdo->prepare('SELECT id, nom, adresse FROM pharmacies WHERE proprietaire_id = :id ORDER BY nom');
$pharmacies->execute(['id' => $ownerId]);
$liste = $pharmacies->fetchAll();

$agentsRequete = $pdo->prepare(
    'SELECT p.nom AS pharmacie, u.nom AS agent_nom, u.prenom AS agent_prenom, u.login AS agent_login
     FROM agents a
     JOIN utilisateurs u ON u.id = a.utilisateur_id
     JOIN pharmacies p ON p.id = a.pharmacie_id
     WHERE p.proprietaire_id = :id
     ORDER BY p.nom, u.nom, u.prenom'
);
$agentsRequete->execute(['id' => $ownerId]);
$agents = $agentsRequete->fetchAll();

$gardeActuelle = $pdo->prepare(
    'SELECT p.nom, g.date_debut, g.date_fin
     FROM gardes g JOIN pharmacies p ON p.id = g.pharmacie_id
     WHERE p.proprietaire_id = :id
       AND g.date_debut <= CURRENT_DATE AND g.date_fin >= CURRENT_DATE
     ORDER BY g.date_debut DESC LIMIT 1'
);
$gardeActuelle->execute(['id' => $ownerId]);
$garde = $gardeActuelle->fetch();

$titrePage = 'Espace propriétaire — Pharmacies de garde';
require_once __DIR__ . '/../includes/entete.php';
?>
<h1 class="h3 fw-bold mb-1">Espace propriétaire</h1>
<p class="text-muted mb-4">Vos pharmacies, leur stock et la garde en cours.</p>
<div class="row g-3 mb-4">
    <?php foreach ($liste as $pharmacie): ?>
        <div class="col-md-6">
            <div class="card carte-pharmacie h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="icone-pharmacie" aria-hidden="true"><i class="bi bi-shop"></i></span>
                    <div>
                        <h2 class="h5 fw-bold mb-1"><?= htmlspecialchars($pharmacie['nom']) ?></h2>
                        <p class="text-muted mb-0"><i class="bi bi-geo-alt me-1" aria-hidden="true"></i><?= htmlspecialchars($pharmacie['adresse']) ?></p>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if (!$liste): ?>
        <div class="col-12"><div class="etat-vide text-center p-4"><i class="bi bi-shop" aria-hidden="true"></i><p class="fw-semibold mt-2 mb-0">Aucune pharmacie ne vous est encore rattachée.</p></div></div>
    <?php endif; ?>
</div>
<section id="agents" class="card mb-4">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h5 fw-bold mb-0"><i class="bi bi-people me-2 text-success" aria-hidden="true"></i>Agents de mes pharmacies</h2>
            <a class="btn btn-success btn-sm" href="ajouter_agent.php"><i class="bi bi-person-plus me-1" aria-hidden="true"></i>Ajouter un agent</a>
        </div>
        <?php if ($agents): ?>
            <div class="table-responsive shadow-none">
                <table class="table table-striped align-middle">
                    <thead><tr><th scope="col">Pharmacie</th><th scope="col">Agent</th><th scope="col">Login</th></tr></thead>
                    <tbody>
                    <?php foreach ($agents as $agent): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($agent['pharmacie']) ?></td>
                            <td><?= htmlspecialchars($agent['agent_prenom'] . ' ' . $agent['agent_nom']) ?></td>
                            <td><code><?= htmlspecialchars($agent['agent_login']) ?></code></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted mb-0"><i class="bi bi-people me-1" aria-hidden="true"></i>Aucun agent enregistré pour le moment dans vos pharmacies.</p>
        <?php endif; ?>
    </div>
</section>
<div class="card mb-4">
    <div class="card-body p-4">
        <h2 class="h5 fw-bold"><i class="bi bi-calendar2-week me-2 text-success" aria-hidden="true"></i>Pharmacie de garde</h2>
        <?php if ($garde): ?>
            <p class="mb-0"><span class="badge badge-garde me-2">Votre pharmacie</span><strong><?= htmlspecialchars($garde['nom']) ?></strong> du <?= htmlspecialchars((new DateTimeImmutable($garde['date_debut']))->format('d/m/Y')) ?> au <?= htmlspecialchars((new DateTimeImmutable($garde['date_fin']))->format('d/m/Y')) ?></p>
        <?php else: ?>
            <p class="text-muted mb-0"><i class="bi bi-info-circle me-1" aria-hidden="true"></i>Aucune de vos pharmacies n'est de garde actuellement.</p>
        <?php endif; ?>
    </div>
</div>
<div class="d-flex flex-wrap gap-2">
    <a class="btn btn-success" href="ajouter_pharmacie.php"><i class="bi bi-capsule-pill me-1" aria-hidden="true"></i>Ajouter un médicament acheté</a>
    <a class="btn btn-primary" href="stock.php"><i class="bi bi-boxes me-1" aria-hidden="true"></i>Consulter mon stock</a>
    <a class="btn btn-outline-secondary" href="../exports_CSV/export_stock.php"><i class="bi bi-download me-1" aria-hidden="true"></i>Exporter le stock</a>
</div>
<?php require_once __DIR__ . '/../includes/pied.php'; ?>