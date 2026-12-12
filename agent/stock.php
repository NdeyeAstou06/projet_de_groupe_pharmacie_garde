<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/securite.php';
demanderRole('agent');
require_once __DIR__ . '/../config/connexion_pdo.php';

$utilisateurId = (int) $_SESSION['utilisateur']['id'];
$agent = $pdo->prepare(
    'SELECT p.id, p.nom FROM agents a JOIN pharmacies p ON p.id = a.pharmacie_id WHERE a.utilisateur_id = :id'
);
$agent->execute(['id' => $utilisateurId]);
$pharmacie = $agent->fetch();
$categorieId = filter_input(INPUT_GET, 'categorie_id', FILTER_VALIDATE_INT);
$categories = [];
$lignes = [];

if ($pharmacie) {
    $categoriesReq = $pdo->prepare(
        'SELECT DISTINCT c.id, c.libelle
         FROM categories c
         JOIN medicaments m ON m.categorie_id = c.id
         JOIN stocks s ON s.medicament_id = m.id
         WHERE s.pharmacie_id = :id ORDER BY c.libelle'
    );
    $categoriesReq->execute(['id' => (int) $pharmacie['id']]);
    $categories = $categoriesReq->fetchAll();

    $sql = 'SELECT c.libelle AS categorie, m.libelle AS medicament, m.prix, s.quantite
            FROM stocks s
            JOIN medicaments m ON m.id = s.medicament_id
            JOIN categories c ON c.id = m.categorie_id
            WHERE s.pharmacie_id = :id';
    $parametres = ['id' => (int) $pharmacie['id']];
    if ($categorieId) {
        $sql .= ' AND c.id = :categorie';
        $parametres['categorie'] = $categorieId;
    }
    $sql .= ' ORDER BY c.libelle, m.libelle';
    $stock = $pdo->prepare($sql);
    $stock->execute($parametres);
    $lignes = $stock->fetchAll();
}

require_once __DIR__ . '/../includes/entete.php';
?>
<h1 class="h3 mb-4">Stock<?= $pharmacie ? ' - ' . htmlspecialchars($pharmacie['nom']) : '' ?></h1>
<?php if (!$pharmacie): ?>
    <div class="alert alert-warning">Aucune pharmacie ne vous est assignée.</div>
<?php else: ?>
    <form class="row g-2 mb-3" method="get">
        <div class="col-sm-8 col-md-5">
            <select class="form-select" name="categorie_id">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $categorie): ?>
                    <option value="<?= (int) $categorie['id'] ?>" <?= $categorieId === (int) $categorie['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($categorie['libelle']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-success" type="submit">Filtrer</button></div>
    </form>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead><tr><th>Catégorie</th><th>Médicament</th><th>Prix</th><th>Quantité</th></tr></thead>
            <tbody>
            <?php foreach ($lignes as $ligne): ?>
                <tr>
                    <td><?= htmlspecialchars($ligne['categorie']) ?></td>
                    <td><?= htmlspecialchars($ligne['medicament']) ?></td>
                    <td><?= number_format((float) $ligne['prix'], 0, ',', ' ') ?> FCFA</td>
                    <td><span class="badge <?= (int) $ligne['quantite'] > 0 ? 'bg-success' : 'bg-danger' ?>"><?= (int) $ligne['quantite'] ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php require_once __DIR__ . '/../includes/pied.php'; ?>