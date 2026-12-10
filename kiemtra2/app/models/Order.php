<?php
namespace App\Models;

use PDO;

class Order
{
    public function __construct(private PDO $db)
    {
    }

    public function create(string $customerName, float $totalAmount): int
    {
        $sql = 'INSERT INTO orders (customer_name, total_amount)
                VALUES (:customer_name, :total_amount)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'customer_name' => $customerName,
            'total_amount' => $totalAmount,
        ]);

        return (int) $this->db->lastInsertId();
    }
}
