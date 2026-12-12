<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/securite.php';
demanderRole('administrateur');
require_once __DIR__ . '/../config/connexion_pdo.php';

$requete = $pdo->query(
    'SELECT p.id, p.nom, p.adresse, p.telephone,
            u.nom AS proprietaire_nom, u.prenom AS proprietaire_prenom
     FROM pharmacies p JOIN utilisateurs u ON u.id = p.proprietaire_id
     ORDER BY p.nom'
);

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="pharmacies.csv"');
$sortie = fopen('php://output', 'w');
fputs($sortie, "\xEF\xBB\xBF");
fputcsv($sortie, ['id', 'nom', 'adresse', 'telephone', 'proprietaire'], ';');
foreach ($requete->fetchAll() as $ligne) {
    fputcsv($sortie, [
        $ligne['id'],
        $ligne['nom'],
        $ligne['adresse'],
        $ligne['telephone'],
        trim($ligne['proprietaire_prenom'] . ' ' . $ligne['proprietaire_nom']),
    ], ';');
}
fclose($sortie);