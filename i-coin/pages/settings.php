<?
$path = $_SERVER['DOCUMENT_ROOT'] . '/learn-php/error-config.php';
if (file_exists($path)) {
    require_once $path;
} else {
    echo 'error-config.php НЕ НАЙДЕН!' . "<br/>";
}
session_start();

require_once $_SERVER['DOCUMENT_ROOT'] . '/learn-php/i-coin/service/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/learn-php/i-coin/service/methodsMoney/getBalanceFromId.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/learn-php/i-coin/service/Accounts.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/learn-php/i-coin/service/methodsMoney/getUsers.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/learn-php/i-coin/service/methodsMoney/delegatedWhom.php';
if (isset($_SESSION['id'])) {
    $money = getBalance($pdo, (int) $_SESSION['id']);
    $displayBalance = Accounts::getDisplayBalance($pdo, (int) $_SESSION['id']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings</title>
    <link rel="stylesheet" href="/learn-php/i-coin/styles/base.css">
    <link rel="stylesheet" href="/learn-php/i-coin/styles/header.css">
    <link rel="stylesheet" href="/learn-php/i-coin/styles/modal.css">
    <link rel="icon" href="/learn-php/i-coin/img/coin-cash.svg">
</head>

<body>
    <? include $_SERVER['DOCUMENT_ROOT'] . "/learn-php/i-coin/partial/header.php"; ?>
    <main class="container">
        <? if (isset($_SESSION['id'])) { ?>
            <div id="wrapDisplayBalance">
                <input type="checkbox" id="displayBalance" <?= $displayBalance ? 'checked' : '' ?>>
                <label for="displayBalance">Показывать свой баланс всем?</label>
            </div>
            <br>

            <div id="delegate">
                <h2>Имеют доступ к вашим средствам:</h2>
                <? $users = getUsers($pdo);
                $usersDelegate = delegatedWhom($pdo);
                foreach ($users as $user) {
                    if ($_SESSION['id'] == $user['id']) {
                        continue;
                    } ?>
                    <div class="flex" style="justify-content: start">
                        <input name="<?= $user['id'] ?>" id="<?= $user['id'] ?>" <?= in_array($user['id'], $usersDelegate) ? 'checked' : '' ?> type="checkbox">
                        <label for="<?= $user['id'] ?>">
                            <?= htmlspecialchars($user['owner']) . '-' . $user['id'] ?>
                        </label>
                    </div>
                <? } ?>
            </div>
            <br>

            <form id="changePassword">
                <div>
                    <label for="oldPassword">Старый пароль</label>
                    <input type="password" name="oldPassword" id="oldPassword" required>
                </div>
                <div>
                    <label for="newPassword">Новый пароль</label>
                    <input type="password" name="newPassword" id="newPassword" required>
                </div>
                <div>
                    <label for="checkNewPassword">Повторить новый пароль</label>
                    <input type="password" name="checkNewPassword" id="checkNewPassword" required>
                </div>
                <button type="submit" style="background: greenyellow;">Сменить</button>
            </form>
        <? } ?>
    </main>
    <? include $_SERVER['DOCUMENT_ROOT'] . "/learn-php/i-coin/partial/modals-acc.html"; ?>
    <script src="/learn-php/i-coin/scripts/script.js"></script>
    <script src="/learn-php/i-coin/scripts/modal.js"></script>
    <? if (isset($_SESSION['id'])) { ?>
        <script src="/learn-php/i-coin/scripts/settings.js"></script>
    <? } ?>
</body>

</html>