<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// حماية من XSS عند العرض
function e($texte)
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}


function exiger_admin()
{
    if (($_SESSION['role'] ?? '') !== 'admin') {
        header('Location: ../auth/login.php');
        exit;
    }
}

function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_champ()
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valide()
{
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && is_string($_POST['csrf'])
        && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

function verifier_csrf()
{
    if (!csrf_valide()) {
        http_response_code(403);
        exit('طلب غير صالح، أعيدي تحميل الصفحة.');
    }
}


function flash($message, $type = 'success')
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function rediriger($page)
{
    header('Location: ' . $page);
    exit;
}


function maj_retards(PDO $pdo)
{
    $pdo->exec(
        "UPDATE emprunts SET statut = 'en_retard'
         WHERE statut = 'en_cours'
           AND date_retour_effective IS NULL
           AND date_retour_prevue < CURDATE()"
    );
}
