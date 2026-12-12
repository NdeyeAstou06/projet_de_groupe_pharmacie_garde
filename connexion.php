<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/securite.php';
require_once __DIR__ . '/config/connexion_pdo.php';

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    protegerCsrf();
    $login = trim($_POST['login'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';
    $requete = $pdo->prepare('SELECT id, nom, prenom, login, mot_de_passe, role FROM utilisateurs WHERE login = :login');
    $requete->execute(['login' => $login]);
    $utilisateur = $requete->fetch();
    if ($utilisateur && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['utilisateur'] = [
            'id' => (int) $utilisateur['id'],
            'nom' => $utilisateur['nom'],
            'prenom' => $utilisateur['prenom'],
            'login' => $utilisateur['login'],
            'role' => $utilisateur['role'],
        ];
        header('Location: ' . $utilisateur['role'] . '/tableau_bord.php');
        exit;
    }
    $erreur = 'Identifiants incorrects.';
}
require_once __DIR__ . '/includes/entete.php';
?>
<div class="row justify-content-center">
    <div class="col-sm-10 col-md-6 col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 mb-3">Connexion</h1>
                <?php if ($erreur): ?><div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>
                <form method="post">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars(jetonCsrf()) ?>">
                    <div class="mb-3">
                        <label class="form-label" for="login">Login</label>
                        <input class="form-control" id="login" name="login" required autocomplete="username">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="mot_de_passe">Mot de passe</label>
                        <input class="form-control" id="mot_de_passe" name="mot_de_passe" type="password" required autocomplete="current-password">
                    </div>
                    <button class="btn btn-success w-100" type="submit">Se connecter</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/pied.php'; ?>