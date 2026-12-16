<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/securite.php';
demanderRole('administrateur');
require_once __DIR__ . '/../config/connexion_pdo.php';

$message = '';
$erreur = '';
$proprietaires = $pdo->query(
    "SELECT id, nom, prenom, login FROM utilisateurs WHERE role = 'proprietaire' ORDER BY nom, prenom"
)->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    protegerCsrf();
    $nom = trim($_POST['nom'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $proprietaireId = filter_input(INPUT_POST, 'proprietaire_id', FILTER_VALIDATE_INT);
    if ($nom === '' || $adresse === '' || !$proprietaireId) {
        $erreur = 'Tous les champs obligatoires doivent être renseignés.';
    } else {
        try {
            $requete = $pdo->prepare(
                'INSERT INTO pharmacies (nom, adresse, telephone, proprietaire_id) VALUES (:nom, :adresse, :telephone, :proprietaire)'
            );
            $requete->execute([
                'nom' => $nom,
                'adresse' => $adresse,
                'telephone' => $telephone ?: null,
                'proprietaire' => $proprietaireId,
            ]);
            $message = 'Pharmacie ajoutée avec succès.';
        } catch (PDOException $exception) {
            $erreur = 'Impossible d’ajouter cette pharmacie.';
        }
    }
}

$titrePage = 'Ajouter une pharmacie — Administration';
require_once __DIR__ . '/../includes/entete.php';
?>
<h1 class="h3 fw-bold mb-1">Ajouter une pharmacie</h1>
<p class="text-muted mb-4">Enregistrez une nouvelle pharmacie de la commune et son propriétaire.</p>
<?php if ($message): ?><div class="alert alert-success" role="alert"><i class="bi bi-check-circle me-1" aria-hidden="true"></i><?= htmlspecialchars($message) ?></div><?php endif; ?>
<?php if ($erreur): ?><div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i><?= htmlspecialchars($erreur) ?></div><?php endif; ?>
<div class="card">
    <div class="card-body p-4">
        <form method="post" class="row g-3">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(jetonCsrf()) ?>">
            <div class="col-md-6">
                <label class="form-label" for="nom">Nom</label>
                <input class="form-control" id="nom" name="nom" required value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="telephone">Téléphone</label>
                <input class="form-control" id="telephone" name="telephone" type="tel" value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>">
            </div>
            <div class="col-12">
                <label class="form-label" for="adresse">Adresse</label>
                <input class="form-control" id="adresse" name="adresse" required value="<?= htmlspecialchars($_POST['adresse'] ?? '') ?>">
            </div>
            <div class="col-md-8">
                <label class="form-label" for="proprietaire_id">Propriétaire</label>
                <select class="form-select" id="proprietaire_id" name="proprietaire_id" required>
                    <option value="">Sélectionner</option>
                    <?php foreach ($proprietaires as $proprietaire): ?>
                        <option value="<?= (int) $proprietaire['id'] ?>"<?= (int) ($_POST['proprietaire_id'] ?? 0) === (int) $proprietaire['id'] ? ' selected' : '' ?>>
                            <?= htmlspecialchars($proprietaire['prenom'] . ' ' . $proprietaire['nom'] . ' (' . $proprietaire['login'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 d-flex flex-wrap gap-2">
                <button class="btn btn-success" type="submit"><i class="bi bi-plus-circle me-1" aria-hidden="true"></i>Ajouter</button>
                <a class="btn btn-outline-secondary" href="tableau_bord.php"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Retour</a>
            </div>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/pied.php'; ?>