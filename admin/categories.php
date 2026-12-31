<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
exiger_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();
    $action      = $_POST['action'] ?? '';
    $id          = (int) ($_POST['id'] ?? 0);
    $nom         = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');

    try {
        if ($action === 'supprimer') {
            $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
            $stmt->execute([$id]);
            flash('تم حذف الصنف.');
        } elseif ($nom === '' || mb_strlen($nom) > 100) {
            flash('اسم الصنف إجباري (100 حرف على الأكثر).', 'error');
        } elseif ($action === 'modifier') {
            $stmt = $pdo->prepare('UPDATE categories SET nom = ?, description = ? WHERE id = ?');
            $stmt->execute([$nom, $description, $id]);
            flash('تم تعديل الصنف.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO categories (nom, description) VALUES (?, ?)');
            $stmt->execute([$nom, $description]);
            flash('تمت إضافة الصنف.');
        }
    } catch (PDOException $ex) {
        if ($ex->getCode() !== '23000') {
            throw $ex;
        }
        flash($action === 'supprimer' ? 'لا يمكن حذف صنف يحتوي على كتب.' : 'هذا الصنف موجود من قبل.', 'error');
    }
    rediriger('categories.php');
}

$edition = null;
if (isset($_GET['modifier'])) {
    $stmt = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
    $stmt->execute([(int) $_GET['modifier']]);
    $edition = $stmt->fetch() ?: null;
}

$categories = $pdo->query(
    'SELECT c.*, COUNT(l.id) AS nb_livres
     FROM categories c LEFT JOIN livres l ON l.categorie_id = c.id
     GROUP BY c.id ORDER BY c.nom'
)->fetchAll();

$titre = 'الأصناف';
require '../includes/header.php';
?>
<section class="card">
    <h2><?= $edition ? 'تعديل صنف' : 'إضافة صنف' ?></h2>
    <form method="POST" action="categories.php">
        <?= csrf_champ() ?>
        <input type="hidden" name="action" value="<?= $edition ? 'modifier' : 'ajouter' ?>">
        <input type="hidden" name="id" value="<?= (int) ($edition['id'] ?? 0) ?>">
        <label for="nom">الاسم</label>
        <input id="nom" name="nom" maxlength="100" required value="<?= e($edition['nom'] ?? '') ?>">
        <label for="description">الوصف</label>
        <textarea id="description" name="description" rows="2"><?= e($edition['description'] ?? '') ?></textarea>
        <button class="btn"><?= $edition ? 'حفظ' : 'إضافة' ?></button>
        <?php if ($edition): ?><a class="btn btn--gris" href="categories.php">إلغاء</a><?php endif; ?>
    </form>
</section>

<section class="card">
    <h2>قائمة الأصناف</h2>
    <div class="table-wrap">
    <table>
        <thead><tr><th>الاسم</th><th>الوصف</th><th>عدد الكتب</th><th>إجراءات</th></tr></thead>
        <tbody>
        <?php foreach ($categories as $c): ?>
            <tr>
                <td><?= e($c['nom']) ?></td>
                <td><?= e($c['description']) ?></td>
                <td><?= (int) $c['nb_livres'] ?></td>
                <td class="actions">
                    <a class="btn btn--petit" href="categories.php?modifier=<?= (int) $c['id'] ?>">تعديل</a>
                    <form method="POST" data-confirm="حذف هذا الصنف؟">
                        <?= csrf_champ() ?>
                        <input type="hidden" name="action" value="supprimer">
                        <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                        <button class="btn btn--petit btn--danger">حذف</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</section>
<?php require '../includes/footer.php'; ?>
