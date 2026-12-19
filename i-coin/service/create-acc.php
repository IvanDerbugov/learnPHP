<?
$path = $_SERVER['DOCUMENT_ROOT'] . '/learn-php/error-config.php';
if (file_exists($path)) {
    require_once $path;
} else
    echo 'error-config.php НЕ НАЙДЕН!' . "<br/>";

require_once $_SERVER['DOCUMENT_ROOT'] . '/learn-php/i-coin/service/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/learn-php/i-coin/service/Accounts.php';

session_start();

$addAcc = Accounts::register($pdo, $_POST);

if ($addAcc['ok'] === true) {
    session_regenerate_id(true);
    $_SESSION['id'] = $addAcc['id'];
    $_SESSION['owner'] = $addAcc['owner'];
    $_SESSION['message'] = $addAcc['message'];
    echo json_encode(['ok' => true]);
} else {
    echo json_encode(['ok' => false, 'message' => $addAcc['message']]);
}