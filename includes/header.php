<?php

$page = basename($_SERVER['PHP_SELF']);
$estAdmin = ($_SESSION['role'] ?? '') === 'admin';
$liens = $estAdmin ? [
    'dashboard.php'    => 'لوحة التحكم',
    'categories.php'   => 'الأصناف',
    'livres.php'       => 'الكتب',
    'reservations.php' => 'الحجوزات',
    'emprunts.php'     => 'الإعارات',
    'retards.php'      => 'التأخيرات',
    'etudiants.php'    => 'الطلبة',
    'messages.php'     => 'الرسائل',
] : [
    'dashboard.php' => 'لوحتي',
    'emprunts.php'  => 'إعاراتي',
    'profil.php'    => 'ملفي',
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titre) ?> - BiblioUniv</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<header class="topbar">
    <div class="topbar__inner">
        <h1><?= $estAdmin ? 'فضاء المكتبي' : 'فضاء الطالب' ?> - BiblioUniv</h1>
        <nav aria-label="التنقل">
            <?php foreach ($liens as $fichier => $nom): ?>
                <a href="<?= $fichier ?>" class="<?= $page === $fichier ? 'active' : '' ?>"><?= $nom ?></a>
            <?php endforeach; ?>
            <a href="../catalogue.php">الكتالوج</a>
            <a href="../auth/logout.php">تسجيل الخروج</a>
        </nav>
    </div>
</header>
<main class="container">
<?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert alert--<?= e($_SESSION['flash']['type']) ?>" role="status"><?= e($_SESSION['flash']['message']) ?></div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>
