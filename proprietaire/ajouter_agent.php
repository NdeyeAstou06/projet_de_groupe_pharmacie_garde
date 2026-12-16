<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/securite.php';
demanderRole('proprietaire');
require_once __DIR__ . '/../config/connexion_pdo.php';

$ownerId = (int) $_SESSION['utilisateur']['id'];
$pharmacies = $pdo->prepare('SELECT id, nom FROM pharmacies WHERE proprietaire_id = :id ORDER BY nom');
$pharmacies->execute(['id' => $ownerId]);
$listePharmacies = $pharmacies->fetchAll();

$message = '';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    protegerCsrf();
    $pharmacieId = filter_input(INPUT_POST, 'pharmacie_id', FILTER_VALIDATE_INT);
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $login = trim($_POST['login'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    $appartient = false;
    foreach ($listePharmacies as $pharmacie) {
        if ((int) $pharmacie['id'] === $pharmacieId) {
            $appartient = true;
            break;
        }
    }

    if (!$appartient || $nom === '' || $prenom === '' || $login === '' || strlen($motDePasse) < 8) {
        $erreur = 'Veuillez renseigner correctement toutes les informations (mot de passe : 8 caractères minimum).';
    } else {
        try {
            $pdo->beginTransaction();
            $creation = $pdo->prepare(
                'INSERT INTO utilisateurs (nom, prenom, login, mot_de_passe, role)
                 VALUES (:nom, :prenom, :login, :mot_de_passe, :role) RETURNING id'
            );
            $creation->execute([
                'nom' => $nom,
                'prenom' => $prenom,
                'login' => $login,
                'mot_de_passe' => password_hash($motDePasse, PASSWORD_DEFAULT),
                'role' => 'agent',
            ]);
            $agentId = (int) $creation->fetchColumn();

            $affectation = $pdo->prepare(
                'INSERT INTO agents (utilisateur_id, pharmacie_id) VALUES (:agent, :pharmacie)'
            );
            $affectation->execute(['agent' => $agentId, 'pharmacie' => $pharmacieId]);

            $pdo->commit();
            $message = 'Agent ajouté à votre pharmacie. Il peut maintenant se connecter avec le login créé.';
        } catch (PDOException $exception) {
            $pdo->rollBack();
            $erreur = 'Impossible d’ajouter cet agent : le login est peut-être déjà utilisé.';
        }
    }
}

$titrePage = 'Ajouter un agent — Espace propriétaire';
require_once __DIR__ . '/../includes/entete.php';
?>
<h1 class="h3 fw-bold mb-1">Ajouter un agent</h1>
<p class="text-muted mb-4">Créez le compte d’un membre de votre équipe et rattachez-le à l’une de vos pharmacies.</p>
<?php if ($message): ?><div class="alert alert-success" role="alert"><i class="bi bi-check-circle me-1" aria-hidden="true"></i><?= htmlspecialchars($message) ?></div><?php endif; ?>
<?php if ($erreur): ?><div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i><?= htmlspecialchars($erreur) ?></div><?php endif; ?>

<?php if (!$listePharmacies): ?>
    <div class="etat-vide text-center p-5">
        <i class="bi bi-shop" aria-hidden="true"></i>
        <p class="fw-semibold mt-3 mb-0">Vous n’avez encore aucune pharmacie : impossible d’ajouter un agent pour le moment.</p>
    </div>
<?php else: ?>
<div class="card">
    <div class="card-body p-4">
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
            <div class="col-md-3">
                <label class="form-label" for="nom">Nom</label>
                <input class="form-control" id="nom" name="nom" required autocomplete="family-name" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="prenom">Prénom</label>
                <input class="form-control" id="prenom" name="prenom" required autocomplete="given-name" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="login">Login de l’agent</label>
                <input class="form-control" id="login" name="login" required autocomplete="username" value="<?= htmlspecialchars($_POST['login'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="mot_de_passe">Mot de passe (8 caractères minimum)</label>
                <input class="form-control" id="mot_de_passe" name="mot_de_passe" type="password" required minlength="8" autocomplete="new-password">
            </div>
            <div class="col-12 d-flex flex-wrap gap-2">
                <button class="btn btn-success" type="submit"><i class="bi bi-person-plus me-1" aria-hidden="true"></i>Ajouter l’agent</button>
                <a class="btn btn-outline-secondary" href="tableau_bord.php"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Retour</a>
                <a class="btn btn-outline-secondary" href="tableau_bord.php#agents"><i class="bi bi-people me-1" aria-hidden="true"></i>Voir mes agents</a>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>
<?php require_once __DIR__ . '/../includes/pied.php'; ?>
