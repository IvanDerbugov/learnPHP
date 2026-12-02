<?
$path = $_SERVER['DOCUMENT_ROOT'] . '/learn-php/error-config.php';
if (file_exists($path)) {
    require_once $path;
} else
    echo 'error-config.php НЕ НАЙДЕН!' . "<br/>";

class Account
{
    static protected $typeAcc = 'обычный';
    protected static $counter = 0;
    function __construct(public $owner, protected $email, protected $password, protected int $money = 0)
    {
        $this->money += 10; //бонус
    }

    public function printMoney () {
        return $this->money . '$';
    }

    public function Welcome() {
        return "Добро пожаловать, {$this->owner}, в I-COIN желаем успешных торгов, роста капитала просто удачи. <br>
        Начислили вам приветсвенный бонус 10$, теперь у вас {$this->printMoney()}. Номер вашего аккаунта: {$this->id} Тип аккаунта: " . static::$typeAcc;
    }

    public static $bankName = 'i-coin';
    function getDateNow()
    {
        return 'Дата: ' . date('H:i:s Y-m-d');
    }

    public function getBalance (PDO $pdo, int $id) {
        return 
    }

    public function send (PDO $pdo, int $fromId, int $toId, int $sum): array {
        if ($money >= $sumTransfer) {
    try {
        $pdo->beginTransaction();
        $sql = 'UPDATE accounts
                SET money = money - :sumTransfer
                WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['sumTransfer' => $sumTransfer, 'id' => $_SESSION['id']]);

        $sql = 'UPDATE accounts
                SET money = money + :sumTransfer
                WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['sumTransfer' => $sumTransfer, 'id' => $recipientTransferId]);
        $pdo->commit();
        echo json_encode(['ok' => true]);
    } catch (PDOException $error) {
        $pdo->rollBack();
        echo json_encode(['ok' => false, 'message' => $error], JSON_UNESCAPED_UNICODE);
    }
} else {
    echo json_encode(['ok' => false]);
}
    } 

    function getSumFrom($recipient, $sum)
    {
        if ($sum > $recipient->money) {
            echo "На аккауте \"{$recipient->ownerWallet}\" недостаточно средств для получение оттуда" . "<br/>";
            return;
        }
        $recipient->money -= $sum;
        $this->money += $sum;
        $dateNow = $this->getDateNow();
        $bankName = self::$bankName;
        echo "<pre>";
        echo <<<TEXT
        Получено {$sum}\$
        C аккаунта "{$recipient->owner}"
        На аккаунт "{$this->owner}"
        Остаток: {$this->printMoney()}
        $dateNow
        $bankName
        TEXT;
        echo "</pre>";
    }

    function accountBalance()
    {
        echo "на счёте {$this->owner} {$this->printMoney()}" . "<br/>";
    }

}

class SavingsAccount extends Account {
    static protected $typeAcc = 'сберегательный';
    function addPracent ($pracent) {
        $this->money *= 1 + $pracent/100;
        echo "На счёт {$this->owner} добавлено $pracent процент(а), на счету {$this->printMoney()}"  . "<br/>";
    }
}

// $userId_1 = new Account('Derbugov Ivan', 500);
// $userId_1->accountBalance();

// $userId_2 = new Account('Indi Romeo', 600);
// $userId_2->accountBalance();
// $userId_2->sendMoney($userId_1, 50);

// $userId_3 = new SavingsAccount('Petrov Petr', 100);
// $userId_3->addPracent(3);