<?php
// Repository Pattern is used for database access in the Data Access Layer.
class ProductRepository {
    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }

    public function all(string $category = "", string $search = ""): array {
        $sql = "SELECT * FROM products WHERE 1=1";
        $params = [];
        if ($category !== "") { $sql .= " AND category = ?"; $params[] = $category; }
        if ($search !== "") {
            $sql .= " AND (name LIKE ? OR description LIKE ?)";
            $params[] = "%$search%"; $params[] = "%$search%";
        }
        $sql .= " ORDER BY id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO products (name, category, price, image, description, stock)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([
            $data["name"], $data["category"], $data["price"],
            $data["image"], $data["description"], $data["stock"]
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>