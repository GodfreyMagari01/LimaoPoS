<?php
class ItemModel extends Model
{
    public function countAll(): int
    {
        $result = $this->db->query('SELECT COUNT(*) as count FROM items');
        return (int)$result->fetch_assoc()['count'];
    }

    public function countByCompany(int $companyId): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) as count FROM items WHERE company_id = ?');
        $stmt->bind_param('i', $companyId);
        $stmt->execute();
        $count = (int)$stmt->get_result()->fetch_assoc()['count'];
        $stmt->close();
        return $count;
    }

    public function byCompany(int $companyId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM items WHERE company_id = ? ORDER BY name');
        $stmt->bind_param('i', $companyId);
        $stmt->execute();
        $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $items;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO items (company_id, name, sku, barcode, description, default_price) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('issssd', $data['company_id'], $data['name'], $data['sku'], $data['barcode'], $data['description'], $data['default_price']);
        $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();
        return $id;
    }

    public function update(int $companyId, int $id, array $data): void
    {
        $stmt = $this->db->prepare('UPDATE items SET name = ?, sku = ?, barcode = ?, description = ?, default_price = ?, status = ? WHERE id = ? AND company_id = ?');
        $stmt->bind_param('ssssdsii', $data['name'], $data['sku'], $data['barcode'], $data['description'], $data['default_price'], $data['status'], $id, $companyId);
        $stmt->execute();
        $stmt->close();
    }

    public function find(int $companyId, int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM items WHERE id = ? AND company_id = ?');
        $stmt->bind_param('ii', $id, $companyId);
        $stmt->execute();
        $item = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $item ?: null;
    }
}
