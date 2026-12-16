<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/securite.php';
demanderRole('proprietaire');
require_once __DIR__ . '/../config/connexion_pdo.php';

$categorieId = filter_input(INPUT_GET, 'categorie_id', FILTER_VALIDATE_INT);
$ownerId = (int) $_SESSION['utilisateur']['id'];
$categories = $pdo->prepare(
    'SELECT DISTINCT c.id, c.libelle
     FROM categories c
     JOIN medicaments m ON m.categorie_id = c.id
     JOIN stocks s ON s.medicament_id = m.id
     JOIN pharmacies p ON p.id = s.pharmacie_id
     WHERE p.proprietaire_id = :id
     ORDER BY c.libelle'
);
$categories->execute(['id' => $ownerId]);
$listeCategories = $categories->fetchAll();

$sql = 'SELECT p.nom AS pharmacie, c.libelle AS categorie, m.libelle AS medicament, m.prix, s.quantite
        FROM stocks s
        JOIN pharmacies p ON p.id = s.pharmacie_id
        JOIN medicaments m ON m.id = s.medicament_id
        JOIN categories c ON c.id = m.categorie_id
        WHERE p.proprietaire_id = :id';
$parametres = ['id' => $ownerId];
if ($categorieId) {
    $sql .= ' AND c.id = :categorie';
    $parametres['categorie'] = $categorieId;
}
$sql .= ' ORDER BY p.nom, c.libelle, m.libelle';
$stock = $pdo->prepare($sql);
$stock->execute($parametres);
$lignes = $stock->fetchAll();

$titrePage = 'Mon stock — Espace propriétaire';
require_once __DIR__ . '/../includes/entete.php';
?>
<h1 class="h3 fw-bold mb-1">Stock de mes pharmacies</h1>
<p class="text-muted mb-4"><?= count($lignes) ?> médicament<?= count($lignes) > 1 ? 's' : '' ?> en stock.</p>
<form class="row g-2 mb-3" method="get">
    <div class="col-sm-8 col-md-5">
        <label class="visually-hidden" for="filtre-categorie">Filtrer par catégorie</label>
        <select class="form-select" id="filtre-categorie" name="categorie_id">
            <option value="">Toutes les catégories</option>
            <?php foreach ($listeCategories as $categorie): ?>
                <option value="<?= (int) $categorie['id'] ?>" <?= $categorieId === (int) $categorie['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($categorie['libelle']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-success" type="submit"><i class="bi bi-funnel me-1" aria-hidden="true"></i>Filtrer</button></div>
</form>
<div class="table-responsive">
<table class="table table-striped align-middle">
    <thead><tr><th scope="col">Pharmacie</th><th scope="col">Catégorie</th><th scope="col">Médicament</th><th scope="col">Prix</th><th scope="col">Quantité</th></tr></thead>
    <tbody>
    <?php foreach ($lignes as $ligne): ?>
        <tr>
            <td><?= htmlspecialchars($ligne['pharmacie']) ?></td>
            <td><span class="badge text-bg-light border"><?= htmlspecialchars($ligne['categorie']) ?></span></td>
            <td class="fw-semibold"><?= htmlspecialchars($ligne['medicament']) ?></td>
            <td><?= number_format((float) $ligne['prix'], 0, ',', ' ') ?> FCFA</td>
            <td><span class="badge <?= (int) $ligne['quantite'] > 0 ? 'bg-success' : 'bg-danger' ?>"><?= (int) $ligne['quantite'] ?></span></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$lignes): ?>
        <tr><td colspan="5" class="text-center text-muted py-4"><i class="bi bi-boxes me-1" aria-hidden="true"></i>Aucun médicament en stock pour ce filtre.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
<?php require_once __DIR__ . '/../includes/pied.php'; ?>