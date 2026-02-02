<?php
class AuditLogModel extends Model
{
    public function log(array $data): void
    {
        $stmt = $this->db->prepare('INSERT INTO audit_logs (company_id, user_id, action, entity_type, entity_id, data_snapshot) VALUES (?, ?, ?, ?, ?, ?)');
        $snapshot = json_encode($data['data_snapshot'], JSON_PRETTY_PRINT);
        $stmt->bind_param('iissis', $data['company_id'], $data['user_id'], $data['action'], $data['entity_type'], $data['entity_id'], $snapshot);
        $stmt->execute();
        $stmt->close();
    }
}
