<?php
class TransferModel extends Model
{
    public function byCompany(int $companyId): array
    {
        $stmt = $this->db->prepare('SELECT t.*, s1.name as source_store, s2.name as dest_store FROM transfers t JOIN stores s1 ON s1.id = t.source_store_id JOIN stores s2 ON s2.id = t.dest_store_id WHERE t.company_id = ? ORDER BY t.created_at DESC');
        $stmt->bind_param('i', $companyId);
        $stmt->execute();
        $transfers = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $transfers;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO transfers (company_id, source_store_id, dest_store_id, code, status, notes, created_by) VALUES (?, ?, ?, ?, "draft", ?, ?)');
        $stmt->bind_param('iiissi', $data['company_id'], $data['source_store_id'], $data['dest_store_id'], $data['code'], $data['notes'], $data['created_by']);
        $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();
        return $id;
    }

    public function addItem(int $transferId, array $item): void
    {
        $stmt = $this->db->prepare('INSERT INTO transfer_items (transfer_id, item_id, quantity) VALUES (?, ?, ?)');
        $stmt->bind_param('iid', $transferId, $item['item_id'], $item['quantity']);
        $stmt->execute();
        $stmt->close();
    }

    public function items(int $transferId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM transfer_items WHERE transfer_id = ?');
        $stmt->bind_param('i', $transferId);
        $stmt->execute();
        $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $items;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM transfers WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $transfer = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $transfer ?: null;
    }

    public function updateStatus(int $id, string $status, array $data = []): void
    {
        $fields = ['status = ?'];
        $params = [$status];
        $types = 's';

        if ($status === 'sent') {
            $fields[] = 'sent_at = NOW()';
            $fields[] = 'sent_by = ?';
            $params[] = $data['user_id'];
            $types .= 'i';
        }

        if ($status === 'received') {
            $fields[] = 'received_at = NOW()';
            $fields[] = 'received_by = ?';
            $params[] = $data['user_id'];
            $types .= 'i';
        }

        $params[] = $id;
        $types .= 'i';

        $sql = 'UPDATE transfers SET ' . implode(', ', $fields) . ' WHERE id = ?';
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $stmt->close();
    }
}
