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

require_once __DIR__ . '/../includes/entete.php';
?>
<h1 class="h3 mb-4">Ajouter une pharmacie</h1>
<?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
<?php if ($erreur): ?><div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>
<div class="card">
    <div class="card-body">
        <form method="post" class="row g-3">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(jetonCsrf()) ?>">
            <div class="col-md-6">
                <label class="form-label" for="nom">Nom</label>
                <input class="form-control" id="nom" name="nom" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="telephone">Téléphone</label>
                <input class="form-control" id="telephone" name="telephone">
            </div>
            <div class="col-12">
                <label class="form-label" for="adresse">Adresse</label>
                <input class="form-control" id="adresse" name="adresse" required>
            </div>
            <div class="col-md-8">
                <label class="form-label" for="proprietaire_id">Propriétaire</label>
                <select class="form-select" id="proprietaire_id" name="proprietaire_id" required>
                    <option value="">Sélectionner</option>
                    <?php foreach ($proprietaires as $proprietaire): ?>
                        <option value="<?= (int) $proprietaire['id'] ?>">
                            <?= htmlspecialchars($proprietaire['prenom'] . ' ' . $proprietaire['nom'] . ' (' . $proprietaire['login'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12">
                <button class="btn btn-success" type="submit">Ajouter</button>
                <a class="btn btn-outline-secondary" href="tableau_bord.php">Retour</a>
            </div>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/pied.php'; ?>