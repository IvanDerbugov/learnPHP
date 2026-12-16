<?
$path = $_SERVER['DOCUMENT_ROOT'] . '/learn-php/error-config.php';
if (file_exists($path)) {
    require_once $path;
} else
    echo 'error-config.php НЕ НАЙДЕН!' . "<br/>";

class Account
{
    private const initialBonus = 10;
    public static function register(PDO $pdo, array $post): array
    {
        $data = self::readForm($post);
        if (!$data['ok']) {
            return $data;
        }

        try {
            $id = self::save($pdo, $data);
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
        $message = "Добро пожаловать, {$data['owner']}, в I-COIN. Желаем успешных торгов, роста капитала просто удачи. <br>
                    Начислили вам приветсвенный бонус {$bonus}$, теперь у вас {$bonus}$. Тип аккаунта: {$data['nameTypeAcc']}, ваш id: $id, ваш баланс $balanceText.";
        return [
            'ok' => true,
            'id' => $id,
            'owner' => $data['owner'],
            'message' => $message
        ];
    }

    private static function save(PDO $pdo, array $data): string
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

        return $pdo->lastInsertId();
    }

    private static function readForm(array $post): array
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

        $owner = trim($post['owner']);
        $email = trim($post['email']);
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
}