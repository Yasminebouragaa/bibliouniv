<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
exiger_admin();
maj_retards($pdo);

$emprunts = $pdo->query(
    'SELECT e.*, u.nom, u.prenom, l.titre
     FROM emprunts e
     JOIN utilisateurs u ON u.id = e.utilisateur_id
     JOIN livres l ON l.id = e.livre_id
     ORDER BY e.date_retour_effective IS NOT NULL, e.date_retour_prevue'
)->fetchAll();

$statuts = ['en_cours' => 'جارية', 'rendu' => 'مُرجعة', 'en_retard' => 'متأخرة'];

$titre = 'الإعارات';
require '../includes/header.php';
?>
<section class="card">
    <div class="entete">
        <h2>الإعارات</h2>
        <a class="btn" href="export_emprunts.php">تصدير CSV</a>
    </div>
    <div class="table-wrap">
    <table>
        <thead><tr><th>الطالب</th><th>الكتاب</th><th>تاريخ الإعارة</th><th>الإرجاع المنتظر</th><th>الإرجاع الفعلي</th><th>الحالة</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($emprunts as $em): ?>
            <tr class="<?= $em['statut'] === 'en_retard' ? 'retard' : '' ?>">
                <td><?= e($em['prenom'] . ' ' . $em['nom']) ?></td>
                <td><?= e($em['titre']) ?></td>
                <td><?= e($em['date_emprunt']) ?></td>
                <td><?= e($em['date_retour_prevue']) ?></td>
                <td><?= e($em['date_retour_effective'] ?? '—') ?></td>
                <td><span class="badge badge--<?= e($em['statut']) ?>"><?= $statuts[$em['statut']] ?></span></td>
                <td>
                    <?php if (!$em['date_retour_effective']): ?>
                        <form method="POST" action="retour.php" data-confirm="تأكيد إرجاع الكتاب؟">
                            <?= csrf_champ() ?>
                            <input type="hidden" name="id" value="<?= (int) $em['id'] ?>">
                            <button class="btn btn--petit">تسجيل الإرجاع</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</section>
<?php require '../includes/footer.php'; ?>
