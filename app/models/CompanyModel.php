<?php
class CompanyModel extends Model
{
    public function all(): array
    {
        $result = $this->db->query('SELECT * FROM companies ORDER BY created_at DESC');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function recent(int $limit): array
    {
        $stmt = $this->db->prepare('SELECT * FROM companies ORDER BY created_at DESC LIMIT ?');
        $stmt->bind_param('i', $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        $companies = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $companies;
    }

    public function countAll(): int
    {
        $result = $this->db->query('SELECT COUNT(*) as count FROM companies');
        return (int)$result->fetch_assoc()['count'];
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO companies (name, industry, contact_email, contact_phone, max_stores) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('ssssi', $data['name'], $data['industry'], $data['contact_email'], $data['contact_phone'], $data['max_stores']);
        $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();
        return $id;
    }

    public function update(int $id, array $data): void
    {
        $stmt = $this->db->prepare('UPDATE companies SET name = ?, industry = ?, contact_email = ?, contact_phone = ?, max_stores = ?, status = ? WHERE id = ?');
        $stmt->bind_param('ssssisi', $data['name'], $data['industry'], $data['contact_email'], $data['contact_phone'], $data['max_stores'], $data['status'], $id);
        $stmt->execute();
        $stmt->close();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM companies WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $company = $result->fetch_assoc();
        $stmt->close();
        return $company ?: null;
    }
}
