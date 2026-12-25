<?
$path = $_SERVER['DOCUMENT_ROOT'] . '/learn-php/error-config.php';
if (file_exists($path)) {
    require_once $path;
} else
    echo 'error-config.php НЕ НАЙДЕН!' . "<br/>";

class Money
{
    public function __construct(private PDO $pdo)
    {
    }

    public function sendMoney(int $senderTransferId, int $recipientTransferId, int $sumTransfer) {

    }
}