<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
exiger_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();
    $id     = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    try {
        
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("SELECT * FROM reservations WHERE id = ? AND statut = 'en_attente' FOR UPDATE");
        $stmt->execute([$id]);
        $reservation = $stmt->fetch();
        if (!$reservation) {
            throw new RuntimeException('هذا الحجز عولج من قبل أو غير موجود.');
        }

        if ($action === 'valider') {
            // ننقص نسخة فقط إذا بقيت نسخ متاحة
            $stmt = $pdo->prepare('UPDATE livres SET nb_disponibles = nb_disponibles - 1 WHERE id = ? AND nb_disponibles > 0');
            $stmt->execute([$reservation['livre_id']]);
            if ($stmt->rowCount() === 0) {
                throw new RuntimeException('لا توجد نسخة متاحة من هذا الكتاب.');
            }
            $stmt = $pdo->prepare(
                "INSERT INTO emprunts (utilisateur_id, livre_id, date_emprunt, date_retour_prevue, statut)
                 VALUES (?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL " . DUREE_EMPRUNT . " DAY), 'en_cours')"
            );
            $stmt->execute([$reservation['utilisateur_id'], $reservation['livre_id']]);
            $pdo->prepare("UPDATE reservations SET statut = 'validee' WHERE id = ?")->execute([$id]);
            flash('تم قبول الحجز وتسجيل الإعارة.');
        } elseif ($action === 'refuser') {
            $pdo->prepare("UPDATE reservations SET statut = 'refusee' WHERE id = ?")->execute([$id]);
            flash('تم رفض الحجز.');
        } else {
            throw new RuntimeException('إجراء غير معروف.');
        }

        $pdo->commit();
    } catch (RuntimeException $ex) { 
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($ex instanceof PDOException) {
            throw $ex;
        }
        flash($ex->getMessage(), 'error');
    }
    rediriger('reservations.php');
}

$reservations = $pdo->query(
    "SELECT r.*, u.nom, u.prenom, u.matricule, l.titre, l.nb_disponibles
     FROM reservations r
     JOIN utilisateurs u ON u.id = r.utilisateur_id
     JOIN livres l ON l.id = r.livre_id
     WHERE r.statut = 'en_attente'
     ORDER BY r.date_reservation"
)->fetchAll();

$titre = 'الحجوزات';
require '../includes/header.php';
?>
<section class="card">
    <h2>الحجوزات قيد الانتظار (<?= count($reservations) ?>)</h2>
    <div class="table-wrap">
    <table>
        <thead><tr><th>الطالب</th><th>الرقم</th><th>الكتاب</th><th>المتاح</th><th>تاريخ الحجز</th><th>القرار</th></tr></thead>
        <tbody>
        <?php foreach ($reservations as $r): ?>
            <tr>
                <td><?= e($r['prenom'] . ' ' . $r['nom']) ?></td>
                <td><?= e($r['matricule']) ?></td>
                <td><?= e($r['titre']) ?></td>
                <td><?= (int) $r['nb_disponibles'] ?></td>
                <td><?= e($r['date_reservation']) ?></td>
                <td class="actions">
                    <form method="POST">
                        <?= csrf_champ() ?>
                        <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                        <button class="btn btn--petit" name="action" value="valider">قبول</button>
                        <button class="btn btn--petit btn--danger" name="action" value="refuser">رفض</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$reservations): ?><tr><td colspan="6">لا توجد حجوزات.</td></tr><?php endif; ?>
        </tbody>
    </table>
    </div>
</section>
<?php require '../includes/footer.php'; ?>
