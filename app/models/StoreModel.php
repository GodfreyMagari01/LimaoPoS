<?php
class StoreModel extends Model
{
    public function countAll(): int
    {
        $result = $this->db->query('SELECT COUNT(*) as count FROM stores');
        return (int)$result->fetch_assoc()['count'];
    }

    public function countByCompany(int $companyId): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) as count FROM stores WHERE company_id = ?');
        $stmt->bind_param('i', $companyId);
        $stmt->execute();
        $count = (int)$stmt->get_result()->fetch_assoc()['count'];
        $stmt->close();
        return $count;
    }

    public function byCompany(int $companyId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM stores WHERE company_id = ? ORDER BY name');
        $stmt->bind_param('i', $companyId);
        $stmt->execute();
        $stores = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $stores;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO stores (company_id, name, code, location) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('isss', $data['company_id'], $data['name'], $data['code'], $data['location']);
        $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();
        return $id;
    }

    public function update(int $companyId, int $id, array $data): void
    {
        $stmt = $this->db->prepare('UPDATE stores SET name = ?, code = ?, location = ?, status = ? WHERE id = ? AND company_id = ?');
        $stmt->bind_param('ssssii', $data['name'], $data['code'], $data['location'], $data['status'], $id, $companyId);
        $stmt->execute();
        $stmt->close();
    }

    public function find(int $companyId, int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM stores WHERE id = ? AND company_id = ?');
        $stmt->bind_param('ii', $id, $companyId);
        $stmt->execute();
        $store = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $store ?: null;
    }
}
