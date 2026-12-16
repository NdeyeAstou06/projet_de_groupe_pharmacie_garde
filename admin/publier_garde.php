<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/securite.php';
demanderRole('administrateur');
require_once __DIR__ . '/../config/connexion_pdo.php';

$message = '';
$erreur = '';
$pharmacies = $pdo->query('SELECT id, nom FROM pharmacies ORDER BY nom')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    protegerCsrf();
    $pharmacieId = filter_input(INPUT_POST, 'pharmacie_id', FILTER_VALIDATE_INT);
    $dateDebut = trim($_POST['date_debut'] ?? '');
    $dateFin = trim($_POST['date_fin'] ?? '');
    if (!$pharmacieId || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateDebut) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFin)) {
        $erreur = 'Veuillez sélectionner une pharmacie et des dates valides.';
    } elseif ($dateFin < $dateDebut) {
        $erreur = 'La date de fin doit être postérieure ou égale à la date de début.';
    } else {
        try {
            $requete = $pdo->prepare(
                'INSERT INTO gardes (pharmacie_id, date_debut, date_fin) VALUES (:pharmacie, :debut, :fin)'
            );
            $requete->execute(['pharmacie' => $pharmacieId, 'debut' => $dateDebut, 'fin' => $dateFin]);
            $message = 'La garde a été publiée.';
        } catch (PDOException $exception) {
            $erreur = 'Cette pharmacie est déjà publiée pour cette date de début.';
        }
    }
}

$titrePage = 'Publier une garde — Administration';
require_once __DIR__ . '/../includes/entete.php';
?>
<h1 class="h3 fw-bold mb-1">Publier une pharmacie de garde</h1>
<p class="text-muted mb-4">Choisissez la pharmacie de garde et la période de la semaine.</p>
<?php if ($message): ?><div class="alert alert-success" role="alert"><i class="bi bi-check-circle me-1" aria-hidden="true"></i><?= htmlspecialchars($message) ?></div><?php endif; ?>
<?php if ($erreur): ?><div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i><?= htmlspecialchars($erreur) ?></div><?php endif; ?>
<div class="card">
    <div class="card-body p-4">
        <form method="post" class="row g-3">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(jetonCsrf()) ?>">
            <div class="col-md-6">
                <label class="form-label" for="pharmacie_id">Pharmacie</label>
                <select class="form-select" id="pharmacie_id" name="pharmacie_id" required>
                    <option value="">Sélectionner</option>
                    <?php foreach ($pharmacies as $pharmacie): ?>
                        <option value="<?= (int) $pharmacie['id'] ?>"<?= (int) ($_POST['pharmacie_id'] ?? 0) === (int) $pharmacie['id'] ? ' selected' : '' ?>><?= htmlspecialchars($pharmacie['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="date_debut">Début</label>
                <input class="form-control" id="date_debut" name="date_debut" type="date" required value="<?= htmlspecialchars($_POST['date_debut'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="date_fin">Fin</label>
                <input class="form-control" id="date_fin" name="date_fin" type="date" required value="<?= htmlspecialchars($_POST['date_fin'] ?? '') ?>">
            </div>
            <div class="col-12 d-flex flex-wrap gap-2">
                <button class="btn btn-success" type="submit"><i class="bi bi-calendar2-week me-1" aria-hidden="true"></i>Publier</button>
                <a class="btn btn-outline-secondary" href="tableau_bord.php"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Retour</a>
            </div>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/pied.php'; ?>