<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
exiger_admin();

$recherche = trim($_GET['q'] ?? '');
$sql = 'SELECT l.*, c.nom AS categorie FROM livres l JOIN categories c ON c.id = l.categorie_id';
$params = [];
if ($recherche !== '') {
    $sql .= ' WHERE l.titre LIKE ? OR l.auteur LIKE ? OR l.isbn LIKE ?';
    $params = array_fill(0, 3, "%$recherche%");
}
$stmt = $pdo->prepare($sql . ' ORDER BY l.date_ajout DESC, l.id DESC');
$stmt->execute($params);
$livres = $stmt->fetchAll();

$titre = 'الكتب';
require '../includes/header.php';
?>
<section class="card">
    <div class="entete">
        <h2>قائمة الكتب (<?= count($livres) ?>)</h2>
        <a class="btn" href="livre_form.php">+ إضافة كتاب</a>
    </div>
    <form method="GET" class="recherche">
        <input type="search" name="q" placeholder="العنوان أو المؤلف أو ISBN" value="<?= e($recherche) ?>">
        <button class="btn">بحث</button>
    </form>
    <div id="message" class="alert" role="status" hidden></div>
    <div class="table-wrap">
    <table>
        <thead><tr><th>الغلاف</th><th>العنوان</th><th>المؤلف</th><th>الصنف</th><th>المتاح / الكل</th><th>إجراءات</th></tr></thead>
        <tbody>
        <?php foreach ($livres as $l): ?>
            <tr id="livre-<?= (int) $l['id'] ?>">
                <td>
                    <?php if ($l['couverture']): ?>
                        <img class="couverture" src="../assets/uploads/<?= e($l['couverture']) ?>" alt="غلاف <?= e($l['titre']) ?>">
                    <?php else: ?>
                        <span class="couverture couverture--vide">بدون</span>
                    <?php endif; ?>
                </td>
                <td><?= e($l['titre']) ?></td>
                <td><?= e($l['auteur']) ?></td>
                <td><?= e($l['categorie']) ?></td>
                <td><?= (int) $l['nb_disponibles'] ?> / <?= (int) $l['nb_exemplaires'] ?></td>
                <td class="actions">
                    <a class="btn btn--petit" href="livre_form.php?id=<?= (int) $l['id'] ?>">تعديل</a>
                    <button type="button" class="btn btn--petit btn--danger btn-supprimer"
                            data-id="<?= (int) $l['id'] ?>"
                            data-titre="<?= e($l['titre']) ?>"
                            data-csrf="<?= e(csrf_token()) ?>">حذف</button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</section>
<?php require '../includes/footer.php'; ?>
