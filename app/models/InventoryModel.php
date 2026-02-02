<?php
class InventoryModel extends Model
{
    public function inventoryByCompany(int $companyId, ?int $storeId = null): array
    {
        if ($storeId) {
            $stmt = $this->db->prepare('SELECT i.id as item_id, i.name, s.name as store_name, ist.quantity, ist.avg_cost FROM item_stores ist JOIN items i ON i.id = ist.item_id JOIN stores s ON s.id = ist.store_id WHERE ist.company_id = ? AND ist.store_id = ? ORDER BY i.name');
            $stmt->bind_param('ii', $companyId, $storeId);
        } else {
            $stmt = $this->db->prepare('SELECT i.id as item_id, i.name, s.name as store_name, ist.quantity, ist.avg_cost FROM item_stores ist JOIN items i ON i.id = ist.item_id JOIN stores s ON s.id = ist.store_id WHERE ist.company_id = ? ORDER BY s.name, i.name');
            $stmt->bind_param('i', $companyId);
        }
        $stmt->execute();
        $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $items;
    }

    public function stockValueByCompany(int $companyId): float
    {
        $stmt = $this->db->prepare('SELECT SUM(quantity * avg_cost) as value FROM item_stores WHERE company_id = ?');
        $stmt->bind_param('i', $companyId);
        $stmt->execute();
        $value = (float)($stmt->get_result()->fetch_assoc()['value'] ?? 0);
        $stmt->close();
        return $value;
    }

    public function lowStockItems(int $companyId, int $limit): array
    {
        $stmt = $this->db->prepare('SELECT i.name, SUM(ist.quantity) as total_quantity FROM item_stores ist JOIN items i ON i.id = ist.item_id WHERE ist.company_id = ? GROUP BY ist.item_id HAVING total_quantity < 5 ORDER BY total_quantity ASC LIMIT ?');
        $stmt->bind_param('ii', $companyId, $limit);
        $stmt->execute();
        $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $items;
    }
}
