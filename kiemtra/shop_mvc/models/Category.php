<?php
// Model: thao tác với bảng categories
class Category
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Danh sách danh mục, dùng cho các dropdown
    public function getAll(): array
    {
        return $this->db->query('SELECT id, name FROM categories ORDER BY id')->fetchAll();
    }

    // Kiểm tra danh mục có tồn tại không
    public function exists(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM categories WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetchColumn() > 0;
    }
}
