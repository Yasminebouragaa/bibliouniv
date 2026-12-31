<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
exiger_admin();
maj_retards($pdo);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="emprunts_' . date('Y-m-d') . '.csv"');

$sortie = fopen('php://output', 'w');
fwrite($sortie, "\xEF\xBB\xBF"); 

function ligne_csv($sortie, $valeurs)
{
    
    $valeurs = array_map(function ($v) {
        return preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'" . $v : $v;
    }, $valeurs);
    fputcsv($sortie, $valeurs, ';', '"', '');
}

ligne_csv($sortie, ['Matricule', 'Nom', 'Prenom', 'Livre', "Date emprunt", 'Retour prevu', 'Retour effectif', 'Statut']);

$stmt = $pdo->query(
    'SELECT u.matricule, u.nom, u.prenom, l.titre, e.date_emprunt,
            e.date_retour_prevue, e.date_retour_effective, e.statut
     FROM emprunts e
     JOIN utilisateurs u ON u.id = e.utilisateur_id
     JOIN livres l ON l.id = e.livre_id
     ORDER BY e.date_emprunt DESC'
);
foreach ($stmt as $row) {
    ligne_csv($sortie, array_values($row));
}
fclose($sortie);
