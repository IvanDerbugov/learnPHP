<?
$path = $_SERVER['DOCUMENT_ROOT'] . '/learn-php/error-config.php';
if (file_exists($path)) {
    require_once $path;
} else
    echo 'error-config.php НЕ НАЙДЕН!' . "<br/>";

require_once $_SERVER['DOCUMENT_ROOT'] . '/learn-php/i-coin/service/db.php';

session_start();
if (!isset($_SESSION['id'])) {
    echo json_encode(['ok' => false, 'message' => 'нужно войти чтобы сменить пароль']);
    exit;
}

if (
    isset(
    $_POST['oldPassword'],
    $_POST['newPassword'],
    $_POST['checkNewPassword']
)
    && $_POST['oldPassword'] !== ''
    && $_POST['newPassword'] !== ''
    && $_POST['checkNewPassword'] !== ''
) {
    $oldPassword = $_POST['oldPassword'];
    $newPassword = $_POST['newPassword'];
    $checkNewPassword = $_POST['checkNewPassword'];

    if ($newPassword !== $checkNewPassword) {
        echo json_encode(['ok' => false, 'message' => 'пароли не совпадают']);
        exit;
    };

    try {
    $sql = 'SELECT password
            FROM accounts
            WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $_SESSION['id']]);
    $passwordDB = $stmt->fetchColumn();
    if (!password_verify($oldPassword, $passwordDB)) {
        echo json_encode(['ok' => false, 'message' => 'неверный старый пароль']);
        exit;
    };

    $sql = 'UPDATE accounts
            SET password = :newPassword
            WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['newPassword' => password_hash($newPassword, PASSWORD_DEFAULT),
                    'id' => $_SESSION['id']]);
    echo json_encode(['ok' => true]);
    } catch (PDOException $error) {
        echo json_encode(['ok' => false, 'message' => $error]);
    }
} else {
    echo json_encode(['ok' => false, 'message' => 'обязательные поля не заполненны']);
}