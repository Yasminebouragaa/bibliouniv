<?php

require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/upload.php';
exiger_admin();

$id = (int) ($_GET['id'] ?? 0);
$livre = [
    'titre' => '', 'auteur' => '', 'editeur' => '', 'annee' => '', 'isbn' => '',
    'resume' => '', 'couverture' => null, 'nb_exemplaires' => 1, 'categorie_id' => '',
];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM livres WHERE id = ?');
    $stmt->execute([$id]);
    $livre = $stmt->fetch();
    if (!$livre) {
        flash('الكتاب غير موجود.', 'error');
        rediriger('livres.php');
    }
}

$erreurs = [];


if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST)) {
    $erreurs[] = 'حجم الصورة كبير جدا (2 ميغا على الأكثر).';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();
    $ancienneCouverture = $livre['couverture'];

    foreach (['titre', 'auteur', 'editeur', 'annee', 'isbn', 'resume', 'nb_exemplaires', 'categorie_id'] as $champ) {
        $livre[$champ] = trim($_POST[$champ] ?? '');
    }

    if ($livre['titre'] === '' || $livre['auteur'] === '') {
        $erreurs[] = 'العنوان والمؤلف إجباريان.';
    }
    if ($livre['annee'] !== '' && (!ctype_digit($livre['annee']) || $livre['annee'] < 1000 || $livre['annee'] > date('Y') + 1)) {
        $erreurs[] = 'سنة النشر غير صحيحة.';
    }
    if (!ctype_digit($livre['nb_exemplaires']) || $livre['nb_exemplaires'] > 1000) {
        $erreurs[] = 'عدد النسخ يجب أن يكون بين 0 و 1000.';
    }
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE id = ?');
    $stmt->execute([(int) $livre['categorie_id']]);
    if (!$stmt->fetchColumn()) {
        $erreurs[] = 'اختاري صنفا.';
    }

    $nouvelle = null;
    if (!$erreurs) {
        try {
            $nouvelle = uploader_couverture($_FILES['couverture'] ?? null);
        } catch (RuntimeException $ex) {
            $erreurs[] = $ex->getMessage();
        }
    }

    if (!$erreurs) {
        try {
            $pdo->beginTransaction();

            
            $empruntes = 0;
            if ($id) {
                $pdo->prepare('SELECT id FROM livres WHERE id = ? FOR UPDATE')->execute([$id]);
                $stmt = $pdo->prepare('SELECT COUNT(*) FROM emprunts WHERE livre_id = ? AND date_retour_effective IS NULL');
                $stmt->execute([$id]);
                $empruntes = (int) $stmt->fetchColumn();
            }
            if ($livre['nb_exemplaires'] < $empruntes) {
                throw new RuntimeException("يوجد $empruntes نسخ معارة حاليا، لا يمكن أن يكون العدد أقل.");
            }

            $valeurs = [
                $livre['titre'],
                $livre['auteur'],
                $livre['editeur'],
                $livre['annee'] === '' ? null : $livre['annee'],
                $livre['isbn'] === '' ? null : $livre['isbn'],
                $livre['resume'],
                $nouvelle ?? $ancienneCouverture,
                $livre['nb_exemplaires'],
                $livre['nb_exemplaires'] - $empruntes, // nb_disponibles
                $livre['categorie_id'],
            ];

            if ($id) {
                $valeurs[] = $id;
                $sql = 'UPDATE livres SET titre=?, auteur=?, editeur=?, annee=?, isbn=?, resume=?,
                        couverture=?, nb_exemplaires=?, nb_disponibles=?, categorie_id=? WHERE id=?';
            } else {
                $sql = 'INSERT INTO livres (titre, auteur, editeur, annee, isbn, resume,
                        couverture, nb_exemplaires, nb_disponibles, categorie_id) VALUES (?,?,?,?,?,?,?,?,?,?)';
            }
            $pdo->prepare($sql)->execute($valeurs);
            $pdo->commit();

            if ($nouvelle) {
                supprimer_couverture($ancienneCouverture);
            }
            flash($id ? 'تم تعديل الكتاب.' : 'تمت إضافة الكتاب.');
            rediriger('livres.php');
        } catch (Exception $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            supprimer_couverture($nouvelle);
            if ($ex instanceof PDOException) {
                if ($ex->getCode() !== '23000') {
                    throw $ex;
                }
                $erreurs[] = 'رقم ISBN مستعمل من قبل.';
            } else {
                $erreurs[] = $ex->getMessage();
            }
        }
    }
    $livre['couverture'] = $ancienneCouverture;
}

$categories = $pdo->query('SELECT id, nom FROM categories ORDER BY nom')->fetchAll();
$titre = $id ? 'تعديل كتاب' : 'إضافة كتاب';
require '../includes/header.php';
?>
<section class="card">
    <h2><?= e($titre) ?></h2>
    <?php foreach ($erreurs as $err): ?>
        <div class="alert alert--error" role="alert"><?= e($err) ?></div>
    <?php endforeach; ?>

   
    <form method="POST" enctype="multipart/form-data">
        <?= csrf_champ() ?>
        <label for="titre">العنوان *</label>
        <input id="titre" name="titre" maxlength="200" required value="<?= e($livre['titre']) ?>">
        <label for="auteur">المؤلف *</label>
        <input id="auteur" name="auteur" maxlength="150" required value="<?= e($livre['auteur']) ?>">
        <label for="editeur">الناشر</label>
        <input id="editeur" name="editeur" maxlength="150" value="<?= e($livre['editeur']) ?>">
        <label for="annee">سنة النشر</label>
        <input id="annee" name="annee" type="number" min="1000" max="<?= date('Y') + 1 ?>" value="<?= e($livre['annee']) ?>">
        <label for="isbn">ISBN</label>
        <input id="isbn" name="isbn" maxlength="20" value="<?= e($livre['isbn']) ?>">
        <label for="categorie_id">الصنف *</label>
        <select id="categorie_id" name="categorie_id" required>
            <option value="">-- اختاري --</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int) $c['id'] ?>" <?= $c['id'] == $livre['categorie_id'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option>
            <?php endforeach; ?>
        </select>
        <label for="nb_exemplaires">عدد النسخ *</label>
        <input id="nb_exemplaires" name="nb_exemplaires" type="number" min="0" max="1000" required value="<?= e($livre['nb_exemplaires']) ?>">
        <label for="resume">الملخص</label>
        <textarea id="resume" name="resume" rows="4"><?= e($livre['resume']) ?></textarea>
        <label for="couverture">صورة الغلاف (JPG/PNG، 2 ميغا)</label>
        <?php if ($livre['couverture']): ?>
            <img class="couverture" src="../assets/uploads/<?= e($livre['couverture']) ?>" alt="الغلاف الحالي">
        <?php endif; ?>
        <input id="couverture" name="couverture" type="file" accept="image/jpeg,image/png">
        <button class="btn">حفظ</button>
        <a class="btn btn--gris" href="livres.php">إلغاء</a>
    </form>
</section>
<?php require '../includes/footer.php'; ?>
