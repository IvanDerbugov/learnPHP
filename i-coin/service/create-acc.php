<?
$path = $_SERVER['DOCUMENT_ROOT'] . '/learn-php/error-config.php';
if (file_exists($path)) {
    require_once $path;
} else
    echo 'error-config.php НЕ НАЙДЕН!' . "<br/>";

require_once $_SERVER['DOCUMENT_ROOT'] . '/learn-php/i-coin/service/db.php';

session_start();



    try {
        $sql = 'INSERT INTO accounts (owner, email, password, money, isUsualType, displayBalance)
            VALUES (:owner, :email, :password, :money, :isUsualType, :displayBalance)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'owner' => $owner,
            'email' => $email,
            'password' => $passwordHash,
            'money' => welcomeBonus, //приветственныый бонус
            'isUsualType' => $isUsualType,
            'displayBalance' => $displayBalance
        ]);
        $_SESSION['id'] = $pdo->lastInsertId();
        $_SESSION['owner'] = $owner;
        $id = $id = $pdo->lastInsertId();
        if ($displayBalance) {
            $messageDisplayBalance = 'виден всем пользователям';
        } else $messageDisplayBalance = 'не виден никому кроме вас';
        $_SESSION['message'] = "Добро пожаловать, $owner, в I-COIN. Желаем успешных торгов, роста капитала просто удачи. <br>
                            Начислили вам приветсвенный бонус 10$, теперь у вас 10$. Тип аккаунта: $nameTypeAcc, ваш id: $id, ваш баланс $messageDisplayBalance.";
        echo json_encode([
            'ok' => true,
        ], JSON_UNESCAPED_UNICODE);
    } catch (PDOException $error) {
        //не уникальное значение почты
        if ($error->errorInfo[1] === 1062) {
            $message = 'Такая почта уже зарегана';
        } else {
            $message = 'Не удалось создать счёт';
        }
        echo json_encode([
            'ok' => false,
            'message' => $message
        ]);
    }