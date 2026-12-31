<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
exiger_admin();
maj_retards($pdo);


$retards = $pdo->query(
    "SELECT e.*, u.nom, u.prenom, u.email, l.titre,
            DATEDIFF(CURDATE(), e.date_retour_prevue) AS jours
     FROM emprunts e
     JOIN utilisateurs u ON u.id = e.utilisateur_id
     JOIN livres l ON l.id = e.livre_id
     WHERE e.statut = 'en_retard'
     ORDER BY jours DESC"
)->fetchAll();

$titre = 'التأخيرات';
require '../includes/header.php';
?>
<section class="card">
    <h2>الإعارات المتأخرة (<?= count($retards) ?>)</h2>
    <div class="table-wrap">
    <table>
        <thead><tr><th>الطالب</th><th>البريد</th><th>الكتاب</th><th>كان يجب إرجاعه</th><th>أيام التأخير</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($retards as $r): ?>
            <tr class="retard">
                <td><?= e($r['prenom'] . ' ' . $r['nom']) ?></td>
                <td><?= e($r['email']) ?></td>
                <td><?= e($r['titre']) ?></td>
                <td><?= e($r['date_retour_prevue']) ?></td>
                <td><?= (int) $r['jours'] ?></td>
                <td>
                    <form method="POST" action="retour.php" data-confirm="تأكيد إرجاع الكتاب؟">
                        <?= csrf_champ() ?>
                        <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                        <input type="hidden" name="retour_vers" value="retards">
                        <button class="btn btn--petit">تسجيل الإرجاع</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$retards): ?><tr><td colspan="6">لا توجد تأخيرات.</td></tr><?php endif; ?>
        </tbody>
    </table>
    </div>
</section>
<?php require '../includes/footer.php'; ?>
