<?php
require_once __DIR__ . '/config.php';


function uploader_couverture($fichier)
{
    if (!$fichier || $fichier['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (in_array($fichier['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
        || $fichier['size'] > TAILLE_MAX_COUVERTURE) {
        throw new RuntimeException('حجم الصورة يجب ألا يتجاوز 2 ميغا.');
    }
    if ($fichier['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('فشل رفع الصورة.');
    }

    // نفحص محتوى الملف الحقيقي وليس امتداده فقط
    $type = (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']);
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
    if (!isset($extensions[$type]) || !getimagesize($fichier['tmp_name'])) {
        throw new RuntimeException('الصيغ المقبولة: JPG أو PNG فقط.');
    }

    // اسم عشوائي حتى لا يُكتب فوق ملف آخر
    $nom = bin2hex(random_bytes(16)) . '.' . $extensions[$type];
    if (!move_uploaded_file($fichier['tmp_name'], DOSSIER_UPLOADS . $nom)) {
        throw new RuntimeException('تعذر حفظ الصورة (تحققي من صلاحيات مجلد uploads).');
    }
    return $nom;
}

function supprimer_couverture($nom)
{
    if ($nom && is_file(DOSSIER_UPLOADS . basename($nom))) {
        unlink(DOSSIER_UPLOADS . basename($nom));
    }
}
