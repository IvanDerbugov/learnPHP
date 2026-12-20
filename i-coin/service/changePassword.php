<?
$path = $_SERVER['DOCUMENT_ROOT'] . '/learn-php/error-config.php';
if (file_exists($path)) {
    require_once $path;
} else
    echo 'error-config.php НЕ НАЙДЕН!' . "<br/>";

require_once $_SERVER['DOCUMENT_ROOT'] . '/learn-php/i-coin/service/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/learn-php/i-coin/service/Accounts.php';

session_start();
if (!isset($_SESSION['id'])) {
    echo json_encode(['ok' => false, 'message' => 'нужно войти чтобы сменить пароль']);
    exit;
}

$resultChangePassword = Accounts::changePassword($pdo, $_POST);

if ($resultChangePassword['ok'] === true) {
    echo json_encode(['ok' => true, 'message' => $resultChangePassword['message']]);
} else {
    echo json_encode(['ok' => false, 'message' => $resultChangePassword['message']]);
}