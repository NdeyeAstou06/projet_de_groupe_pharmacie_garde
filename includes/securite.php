<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function utilisateurConnecte(): bool
{
    return isset($_SESSION['utilisateur']);
}

function demanderConnexion(): void
{
    if (!utilisateurConnecte()) {
        $dossier = basename(dirname(str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '')));
        $cible = in_array($dossier, ['admin', 'proprietaire', 'agent', 'exports_CSV'], true)
            ? '../connexion.php'
            : 'connexion.php';
        header('Location: ' . $cible);
        exit;
    }
}

function demanderRole(string|array $roles): void
{
    demanderConnexion();
    $rolesAutorises = is_array($roles) ? $roles : [$roles];
    if (!in_array($_SESSION['utilisateur']['role'] ?? '', $rolesAutorises, true)) {
        http_response_code(403);
        exit('Acces refuse.');
    }
}

function protegerCsrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $jeton = $_POST['csrf'] ?? '';
        if (!hash_equals($_SESSION['csrf'] ?? '', $jeton)) {
            http_response_code(403);
            exit('Jeton de securite invalide.');
        }
    }
}

function jetonCsrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}