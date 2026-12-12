<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/securite.php';
demanderRole(['proprietaire', 'agent']);
require_once __DIR__ . '/../config/connexion_pdo.php';

$parametres = [];
$sql = 'SELECT p.nom AS pharmacie, c.libelle AS categorie, m.libelle AS medicament, m.prix, s.quantite
        FROM stocks s
        JOIN pharmacies p ON p.id = s.pharmacie_id
        JOIN medicaments m ON m.id = s.medicament_id
        JOIN categories c ON c.id = m.categorie_id';

if ($_SESSION['utilisateur']['role'] === 'proprietaire') {
    $sql .= ' WHERE p.proprietaire_id = :utilisateur';
    $parametres['utilisateur'] = (int) $_SESSION['utilisateur']['id'];
} else {
    $sql .= ' JOIN agents a ON a.pharmacie_id = p.id WHERE a.utilisateur_id = :utilisateur';
    $parametres['utilisateur'] = (int) $_SESSION['utilisateur']['id'];
}
$sql .= ' ORDER BY p.nom, c.libelle, m.libelle';
$requete = $pdo->prepare($sql);
$requete->execute($parametres);

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="stock.csv"');
$sortie = fopen('php://output', 'w');
fputs($sortie, "\xEF\xBB\xBF");
fputcsv($sortie, ['pharmacie', 'categorie', 'medicament', 'prix', 'quantite'], ';');
foreach ($requete->fetchAll() as $ligne) {
    fputcsv($sortie, [$ligne['pharmacie'], $ligne['categorie'], $ligne['medicament'], $ligne['prix'], $ligne['quantite']], ';');
}
fclose($sortie);