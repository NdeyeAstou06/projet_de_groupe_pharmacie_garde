<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/securite.php';
demanderRole('proprietaire');
require_once __DIR__ . '/../config/connexion_pdo.php';

$ownerId = (int) $_SESSION['utilisateur']['id'];
$pharmacies = $pdo->prepare('SELECT id, nom FROM pharmacies WHERE proprietaire_id = :id ORDER BY nom');
$pharmacies->execute(['id' => $ownerId]);
$listePharmacies = $pharmacies->fetchAll();
$categories = $pdo->query('SELECT id, libelle FROM categories ORDER BY libelle')->fetchAll();
$message = '';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    protegerCsrf();
    $pharmacieId = filter_input(INPUT_POST, 'pharmacie_id', FILTER_VALIDATE_INT);
    $categorieId = filter_input(INPUT_POST, 'categorie_id', FILTER_VALIDATE_INT);
    $libelle = trim($_POST['libelle'] ?? '');
    $prix = filter_input(INPUT_POST, 'prix', FILTER_VALIDATE_FLOAT);
    $quantite = filter_input(INPUT_POST, 'quantite', FILTER_VALIDATE_INT);

    $appartient = false;
    foreach ($listePharmacies as $pharmacie) {
        if ((int) $pharmacie['id'] === $pharmacieId) {
            $appartient = true;
            break;
        }
    }
    if (!$appartient || !$categorieId || $libelle === '' || $prix === false || $prix < 0 || $quantite === false || $quantite < 0) {
        $erreur = 'Veuillez renseigner correctement toutes les informations.';
    } else {
        try {
            $pdo->beginTransaction();
            $requete = $pdo->prepare(
                'SELECT id FROM medicaments WHERE libelle = :libelle AND categorie_id = :categorie'
            );
            $requete->execute(['libelle' => $libelle, 'categorie' => $categorieId]);
            $medicament = $requete->fetch();
            if ($medicament) {
                $medicamentId = (int) $medicament['id'];
                $updatePrix = $pdo->prepare('UPDATE medicaments SET prix = :prix WHERE id = :id');
                $updatePrix->execute(['prix' => $prix, 'id' => $medicamentId]);
            } else {
                $insertion = $pdo->prepare(
                    'INSERT INTO medicaments (libelle, prix, categorie_id) VALUES (:libelle, :prix, :categorie) RETURNING id'
                );
                $insertion->execute(['libelle' => $libelle, 'prix' => $prix, 'categorie' => $categorieId]);
                $medicamentId = (int) $insertion->fetchColumn();
            }
            $stock = $pdo->prepare(
                'INSERT INTO stocks (pharmacie_id, medicament_id, quantite)
                 VALUES (:pharmacie, :medicament, :quantite)
                 ON CONFLICT (pharmacie_id, medicament_id)
                 DO UPDATE SET quantite = stocks.quantite + EXCLUDED.quantite'
            );
            $stock->execute([
                'pharmacie' => $pharmacieId,
                'medicament' => $medicamentId,
                'quantite' => $quantite,
            ]);
            $pdo->commit();
            $message = 'Médicament ajouté et stock mis à jour.';
        } catch (PDOException $exception) {
            $pdo->rollBack();
            $erreur = 'Impossible d’enregistrer le médicament.';
        }
    }
}

$titrePage = 'Ajouter un médicament — Espace propriétaire';
require_once __DIR__ . '/../includes/entete.php';
?>
<h1 class="h3 fw-bold mb-1">Ajouter des médicaments achetés</h1>
<p class="text-muted mb-4">Le médicament sera enregistré et le stock de la pharmacie mis à jour.</p>
<?php if ($message): ?><div class="alert alert-success" role="alert"><i class="bi bi-check-circle me-1" aria-hidden="true"></i><?= htmlspecialchars($message) ?></div><?php endif; ?>
<?php if ($erreur): ?><div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i><?= htmlspecialchars($erreur) ?></div><?php endif; ?>
<div class="card"><div class="card-body p-4">
<form method="post" class="row g-3">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars(jetonCsrf()) ?>">
    <div class="col-md-6">
        <label class="form-label" for="pharmacie_id">Pharmacie</label>
        <select class="form-select" id="pharmacie_id" name="pharmacie_id" required>
            <option value="">Sélectionner</option>
            <?php foreach ($listePharmacies as $pharmacie): ?>
                <option value="<?= (int) $pharmacie['id'] ?>"<?= (int) ($_POST['pharmacie_id'] ?? 0) === (int) $pharmacie['id'] ? ' selected' : '' ?>><?= htmlspecialchars($pharmacie['nom']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="categorie_id">Catégorie</label>
        <select class="form-select" id="categorie_id" name="categorie_id" required>
            <option value="">Sélectionner</option>
            <?php foreach ($categories as $categorie): ?>
                <option value="<?= (int) $categorie['id'] ?>"<?= (int) ($_POST['categorie_id'] ?? 0) === (int) $categorie['id'] ? ' selected' : '' ?>><?= htmlspecialchars($categorie['libelle']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-5">
        <label class="form-label" for="libelle">Nom du médicament</label>
        <input class="form-control" id="libelle" name="libelle" required value="<?= htmlspecialchars($_POST['libelle'] ?? '') ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label" for="prix">Prix (FCFA)</label>
        <input class="form-control" id="prix" name="prix" type="number" min="0" step="0.01" inputmode="decimal" required value="<?= htmlspecialchars($_POST['prix'] ?? '') ?>">
    </div>
    <div class="col-md-4">
        <label class="form-label" for="quantite">Quantité achetée</label>
        <input class="form-control" id="quantite" name="quantite" type="number" min="0" step="1" inputmode="numeric" required value="<?= htmlspecialchars($_POST['quantite'] ?? '') ?>">
    </div>
    <div class="col-12 d-flex flex-wrap gap-2">
        <button class="btn btn-success" type="submit"><i class="bi bi-plus-circle me-1" aria-hidden="true"></i>Ajouter au stock</button>
        <a class="btn btn-outline-secondary" href="tableau_bord.php"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Retour</a>
    </div>
</form>
</div></div>
<?php require_once __DIR__ . '/../includes/pied.php'; ?>