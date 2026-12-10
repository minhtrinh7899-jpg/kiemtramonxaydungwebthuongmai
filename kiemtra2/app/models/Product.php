<?php
namespace App\Models;

use PDO;

class Product
{
    public function __construct(private PDO $db)
    {
    }

    public function getAll(): array
    {
        $sql = 'SELECT id, name, price, quantity FROM products ORDER BY id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, price, quantity FROM products WHERE id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $product = $stmt->fetch();

        return $product ?: null;
    }
}
