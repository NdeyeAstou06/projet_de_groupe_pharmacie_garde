<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/securite.php';
demanderRole('administrateur');
require_once __DIR__ . '/../config/connexion_pdo.php';

$requete = $pdo->query(
    'SELECT g.id, g.date_debut, g.date_fin, p.nom AS pharmacie
     FROM gardes g JOIN pharmacies p ON p.id = g.pharmacie_id
     ORDER BY g.date_debut DESC, g.date_fin DESC'
);

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="gardes.csv"');
$sortie = fopen('php://output', 'w');
fputs($sortie, "\xEF\xBB\xBF");
fputcsv($sortie, ['id', 'pharmacie', 'date_debut', 'date_fin'], ';');
foreach ($requete->fetchAll() as $ligne) {
    fputcsv($sortie, [$ligne['id'], $ligne['pharmacie'], $ligne['date_debut'], $ligne['date_fin']], ';');
}
fclose($sortie);