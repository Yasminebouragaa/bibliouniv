<?php

require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/upload.php';

header('Content-Type: application/json; charset=utf-8');

function repondre($succes, $message, $code = 200)
{
    http_response_code($code);
    echo json_encode(['succes' => $succes, 'message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

if (($_SESSION['role'] ?? '') !== 'admin') {
    repondre(false, 'غير مسموح. سجلي الدخول كمكتبي.', 403);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valide()) {
    repondre(false, 'طلب غير صالح.', 400);
}

$id = (int) ($_POST['id'] ?? 0);

try {
    $stmt = $pdo->prepare('SELECT couverture FROM livres WHERE id = ?');
    $stmt->execute([$id]);
    $livre = $stmt->fetch();
    if (!$livre) {
        repondre(false, 'الكتاب غير موجود.', 404);
    }

    
    $pdo->prepare('DELETE FROM livres WHERE id = ?')->execute([$id]);
    supprimer_couverture($livre['couverture']);
    repondre(true, 'تم حذف الكتاب.');
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        repondre(false, 'لا يمكن حذف كتاب له إعارات (حالية أو في السجل).', 409);
    }
    error_log($e->getMessage());
    repondre(false, 'خطأ في الخادم.', 500);
}
