<?
$path = $_SERVER['DOCUMENT_ROOT'] . '/learn-php/error-config.php';
if (file_exists($path)) {
    require_once $path;
} else {
    echo 'error-config.php НЕ НАЙДЕН!' . "<br/>";
}

require_once $_SERVER['DOCUMENT_ROOT'] . '/learn-php/i-coin/service/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/learn-php/i-coin/service/Accounts.php';
session_start();

$result = Accounts::setDisplayBalance($pdo, $_POST, $_SESSION['id']);
if ($result['ok']) {
    echo json_encode(['ok' => true, 'message' => $result['message']]);
} else {
    echo json_encode(['ok' => false, 'message' => $result['message']]);
}
