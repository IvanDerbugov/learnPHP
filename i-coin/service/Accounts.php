<?
$path = $_SERVER['DOCUMENT_ROOT'] . '/learn-php/error-config.php';
if (file_exists($path)) {
    require_once $path;
} else
    echo 'error-config.php НЕ НАЙДЕН!' . "<br/>";

class Accounts
{
    private const initialBonus = 10;
    public static function register(PDO $pdo, array $post): array
    {
        $data = self::readFormRegistration($post);
        if ($data['ok'] === false) {
            return $data;
        }

        try {
            $id = self::saveNewAcc($pdo, $data);
        } catch (PDOException $error) {
            $message = '';
            if ($error->errorInfo[1] === 1062) {
                $message = 'Такая почта уже зарегана';
            } else {
                $message = 'Не удалось создать счёт';
            }
            return ['ok' => false, 'message' => $message];
        }

        if ($data['displayBalance']) {
            $balanceText = 'виден всем пользователям';
        } else {
            $balanceText = 'не виден никому кроме вас';
        }

        $bonus = self::initialBonus;
        $message = "Добро пожаловать, " . htmlspecialchars($data['owner']) . ", в I-COIN. Желаем успешных торгов, роста капитала просто удачи. <br>
                    Начислили вам приветсвенный бонус {$bonus}$, теперь у вас {$bonus}$. Тип аккаунта: {$data['nameTypeAcc']}, ваш id: $id, ваш баланс $balanceText.";
        return [
            'ok' => true,
            'id' => $id,
            'owner' => $data['owner'],
            'message' => $message
        ];
    }

    private static function readFormRegistration(array $post): array
    {
        if (
            !isset(
            $post['owner'],
            $post['email'],
            $post['password'],
            $post['type']
        )
            || trim($post['owner']) === ''
            || trim($post['email']) === ''
            || $post['password'] === ''
            || $post['type'] === ''
        ) {
            return ['ok' => false, 'message' => 'недостаточно данных'];
        }

        $owner = trim(
            htmlspecialchars(
                $post['owner']
            )
        );
        $email = trim(
            htmlspecialchars(
                $post['email']
            )
        );
        $passwordHash = password_hash($post['password'], PASSWORD_DEFAULT);
        $typeAcc = $post['type'];

        if (isset($post['displayBalance'])) {
            $displayBalance = 1;
        } else {
            $displayBalance = 0;
        }

        if ($typeAcc === 'savings') {
            $isUsualType = 0;
            $nameTypeAcc = 'сберегающий';
        } else if ($typeAcc === 'usual') {
            $isUsualType = 1;
            $nameTypeAcc = 'обычный';
        } else {
            return [
                'ok' => false,
                'message' => 'неизвестный тип аккаунта'
            ];
        }

        return [
            'ok' => true,
            'owner' => $owner,
            'email' => $email,
            'passwordHash' => $passwordHash,
            'isUsualType' => $isUsualType,
            'displayBalance' => $displayBalance,
            'nameTypeAcc' => $nameTypeAcc,
        ];
    }
    private static function saveNewAcc(PDO $pdo, array $data): string
    {
        $sql = 'INSERT INTO accounts (owner, email, password, money, isUsualType, displayBalance)
                VALUES (:owner, :email, :password, :money, :isUsualType, :displayBalance)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'owner' => $data['owner'],
            'email' => $data['email'],
            'password' => $data['passwordHash'],
            'money' => self::initialBonus,
            'isUsualType' => $data['isUsualType'],
            'displayBalance' => $data['displayBalance'],
        ]);

        // TODO а что если в момент кто-то зарегает ещё один акк и последний id будет не наш?
        return $pdo->lastInsertId();
    }


    public static function signIn(PDO $pdo, array $post): array
    {
        $data = self::readFormSignIn($post);

        if ($data['ok'] === false) {
            return $data;
        }

        try {
            $successSingIn = self::checkDataSignIn($pdo, $data);
            return $successSingIn;
        } catch (PDOException $error) {
            return ['ok' => false, 'message' => 'ошибка сервера, попробуйте позже'];
        }
    }

    private static function readFormSignIn(array $post): array
    {
        if (
            !isset(
            $post['email'],
            $post['password']
        )
            || trim($post['email']) === ''
        ) {
            return ['ok' => false, 'message' => 'недостаточно данных'];
        }

        $email = trim($post['email']);
        $password = $post['password'];

        return [
            'ok' => true,
            'email' => $email,
            'password' => $password,
            'message' => 'данных достаточно, идём дальше',
        ];
    }

    private static function checkDataSignIn(PDO $pdo, array $data): array
    {
        $sql =
            'SELECT id, owner, email, password
            FROM accounts
            WHERE email = :email';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['email' => $data['email']]);
        $account = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$account || !password_verify($data['password'], $account['password'])) {
            return [
                'ok' => false,
                'message' => 'Неверная почта или пароль'
            ];
        }

        return [
            'ok' => true,
            'id' => $account['id'],
            'owner' => $account['owner'],
            'message' => 'Вход выполнен'
        ];
    }


    public static function changePassword(PDO $pdo, array $post): array
    {
        $data = self::readFormChangePassword($post);
        if ($data['ok'] === false) {
            return $data;
        }

        try {
            $resust = self::changePasswordInDB($pdo, $data);
            return $resust;
        } catch (PDOException $error) {
            return ['ok' => false, 'message' => $error];
        }
    }

    private static function readFormChangePassword(array $post): array
    {
        if (
            !isset(
            $post['oldPassword'],
            $post['newPassword'],
            $post['checkNewPassword']
        )
            || $post['oldPassword'] === ''
            || $post['newPassword'] === ''
            || $post['checkNewPassword'] === ''
        ) {
            return ['ok' => false, 'message' => 'недостаточно данных'];
        }

        $oldPassword = $post['oldPassword'];
        $newPassword = $post['newPassword'];
        $checkNewPassword = $post['checkNewPassword'];

        if ($newPassword !== $checkNewPassword) {
            return ['ok' => false, 'message' => 'пароли не совпадают'];
        }

        return [
            'ok' => true,
            'oldPassword' => $oldPassword,
            'newPassword' => $newPassword
        ];
    }

    private static function changePasswordInDB(PDO $pdo, array $data): array
    {
        $sql = 'SELECT password
            FROM accounts
            WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $_SESSION['id']]);
        $passwordDB = $stmt->fetchColumn();
        if (!password_verify($data['oldPassword'], $passwordDB)) {
            return ['ok' => false, 'message' => 'неверный старый пароль'];
        }

        $sql = 'UPDATE accounts
            SET password = :newPassword
            WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'newPassword' => password_hash($data['newPassword'], PASSWORD_DEFAULT),
            'id' => $_SESSION['id']
        ]);
        return ['ok' => true, 'message' => 'пароль успешно сменён'];
    }


    public static function getDisplayBalance(PDO $pdo, int $id): bool
    {
        $sql = 'SELECT displayBalance
                FROM accounts
                WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetchColumn();
    }

    // todo зачем типизация в параметрах, нужно ли разделять на отдельные методы небольшие методы
    public static function setDisplayBalance(PDO $pdo, array $post, int $id): array
    {
        if (!isset($post['displayBalance'])) {
            return [
                'ok' => false,
                'message' => 'нету значения $post[\'displayBalance\']'
            ];
        }
        $displayBalance = $post['displayBalance'];
        if ($displayBalance !== '1' && $displayBalance !== '0') {
            return [
                'ok' => false,
                'message' => 'некоректное значение $displayBalance'
            ];
        }

        try {
            $sql = 'UPDATE accounts
                SET displayBalance = :displayBalance
                WHERE id = :id';
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['displayBalance' => $displayBalance, 'id' => $id]);
            return ['ok' => true, 'message' => 'обновлено'];
        } catch (PDOException $error) {
            return ['ok' => false, 'message' => $error];
        }
    }
}