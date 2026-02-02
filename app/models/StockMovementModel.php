<?php
class StockMovementModel extends Model
{
    public function log(array $data): void
    {
        $stmt = $this->db->prepare('INSERT INTO stock_movements (company_id, store_id, item_id, movement_type, quantity, unit_cost, reason, reference, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param(
            'iiisddssi',
            $data['company_id'],
            $data['store_id'],
            $data['item_id'],
            $data['movement_type'],
            $data['quantity'],
            $data['unit_cost'],
            $data['reason'],
            $data['reference'],
            $data['user_id']
        );
        $stmt->execute();
        $stmt->close();
    }
}
