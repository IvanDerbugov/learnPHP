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

$signIn = Accounts::signIn($pdo, $_POST);

if ($signIn['ok'] === true) {
    session_regenerate_id(true);
    $_SESSION['id'] = $signIn['id'];
    $_SESSION['owner'] = $signIn['owner'];
    echo json_encode(['ok' => true, 'message' => $signIn['message']]);
} else {
    echo json_encode(['ok' => false, 'message' => $signIn['message']]);
}