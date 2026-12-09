<?php
// Tạo kết nối PDO đến CSDL shop_db
class Database
{
    private const HOST = 'localhost';
    private const NAME = 'shop_db';
    private const USER = 'root';
    private const PASS = ''; // XAMPP mặc định không có mật khẩu

    public static function connect(): PDO
    {
        $dsn = 'mysql:host=' . self::HOST . ';dbname=' . self::NAME . ';charset=utf8mb4';

        return new PDO($dsn, self::USER, self::PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // lỗi SQL sẽ ném exception
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // trả về mảng kết hợp
        ]);
    }
}
