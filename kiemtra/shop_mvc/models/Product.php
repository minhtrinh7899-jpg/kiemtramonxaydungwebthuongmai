<?php
// Model: thao tác với bảng products
class Product
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Lấy sản phẩm kèm tên danh mục (JOIN).
    // Nếu truyền $categoryId thì chỉ lấy sản phẩm thuộc danh mục đó.
    public function getAll(?int $categoryId = null): array
    {
        $sql = 'SELECT p.id, p.name, p.price, p.quantity, p.category_id, c.name AS category_name
                FROM products p
                INNER JOIN categories c ON p.category_id = c.id';
        $params = [];

        if ($categoryId !== null) {
            $sql .= ' WHERE p.category_id = :category_id';
            $params['category_id'] = $categoryId;
        }

        $sql .= ' ORDER BY p.id DESC'; // sản phẩm mới nhất nằm trên cùng

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    // Thêm sản phẩm mới
    public function create(string $name, int $price, int $quantity, int $categoryId): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO products (name, price, quantity, category_id)
             VALUES (:name, :price, :quantity, :category_id)'
        );
        $stmt->execute([
            'name'        => $name,
            'price'       => $price,
            'quantity'    => $quantity,
            'category_id' => $categoryId,
        ]);
    }

    // Xóa sản phẩm, trả về true nếu có dòng bị xóa
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
