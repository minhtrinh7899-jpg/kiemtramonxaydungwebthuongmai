<?php
namespace App\Core;

use PDO;
use PDOException;

class Database
{
    public static function connect(): PDO
    {
        $config = require __DIR__ . '/../config/database.php';
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            $config['host'],
            $config['database'],
            $config['charset']
        );

        try {
            return new PDO($dsn, $config['username'], $config['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $exception) {
            // Không hiển thị thông tin nhạy cảm của kết nối ra trình duyệt.
            throw new PDOException('Không thể kết nối CSDL. Hãy kiểm tra MySQL và app/config/database.php.');
        }
    }
}
