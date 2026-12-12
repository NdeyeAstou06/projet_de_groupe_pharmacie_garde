<?php
declare(strict_types=1);

$hote = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '5432';
$base = getenv('DB_NAME') ?: 'pharmacies_diamniadio';
$utilisateur = getenv('DB_USER') ?: 'postgres';
$motDePasse = getenv('DB_PASSWORD') ?: '';

try {
    $pdo = new PDO(
        "pgsql:host={$hote};port={$port};dbname={$base}",
        $utilisateur,
        $motDePasse,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    http_response_code(500);
    exit('Impossible de se connecter a la base de donnees PostgreSQL.');
}
