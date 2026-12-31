<?php

require_once '../includes/db.php';
require_once '../includes/functions.php';
exiger_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    rediriger('emprunts.php');
}
verifier_csrf();
$id = (int) ($_POST['id'] ?? 0);

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare('SELECT livre_id FROM emprunts WHERE id = ? AND date_retour_effective IS NULL FOR UPDATE');
    $stmt->execute([$id]);
    $emprunt = $stmt->fetch();

    if ($emprunt) {
        $pdo->prepare("UPDATE emprunts SET date_retour_effective = CURDATE(), statut = 'rendu' WHERE id = ?")
            ->execute([$id]);
        $pdo->prepare('UPDATE livres SET nb_disponibles = nb_disponibles + 1 WHERE id = ?')
            ->execute([$emprunt['livre_id']]);
        flash('تم تسجيل الإرجاع.');
    } else {
        flash('هذه الإعارة أُرجعت من قبل أو غير موجودة.', 'error');
    }

    $pdo->commit();
} catch (PDOException $e) {
    $pdo->rollBack();
    throw $e;
}

rediriger(($_POST['retour_vers'] ?? '') === 'retards' ? 'retards.php' : 'emprunts.php');
