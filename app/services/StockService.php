<?php
class StockService
{
    private StockMovementModel $movements;
    private AuditService $audit;

    public function __construct()
    {
        $this->movements = new StockMovementModel();
        $this->audit = new AuditService();
    }

    public function receiveStock(array $data): void
    {
        $data['movement_type'] = 'receive';
        $data['reason'] = $data['reason'] ?? 'Stock receipt';
        $this->applyMovement($data, $data['quantity'], $data['unit_cost'], true);
    }

    public function adjustStock(array $data): void
    {
        $direction = $data['direction'] ?? 'decrease';
        $quantity = (float)$data['quantity'];
        $unitCost = $data['unit_cost'] ?? null;
        $movementType = $direction === 'increase' ? 'adjust_in' : 'adjust_out';
        $change = $direction === 'increase' ? $quantity : -$quantity;
        $this->applyMovement(array_merge($data, ['movement_type' => $movementType]), $change, $unitCost, true);
    }

    public function deductForSale(int $companyId, int $storeId, int $itemId, float $quantity, int $saleId, int $userId): void
    {
        $data = [
            'company_id' => $companyId,
            'store_id' => $storeId,
            'item_id' => $itemId,
            'movement_type' => 'sale',
            'reference' => 'Sale #' . $saleId,
            'user_id' => $userId,
            'reason' => 'POS sale',
        ];
        $this->applyMovement($data, -abs($quantity), null, false);
    }

    public function returnFromSale(int $companyId, int $storeId, int $itemId, float $quantity, int $returnId, int $userId): void
    {
        $data = [
            'company_id' => $companyId,
            'store_id' => $storeId,
            'item_id' => $itemId,
            'movement_type' => 'return',
            'reference' => 'Return #' . $returnId,
            'user_id' => $userId,
            'reason' => 'POS return',
        ];
        $this->applyMovement($data, abs($quantity), null, false);
    }

    public function transferOut(int $companyId, int $storeId, int $itemId, float $quantity, int $transferId, int $userId): void
    {
        $data = [
            'company_id' => $companyId,
            'store_id' => $storeId,
            'item_id' => $itemId,
            'movement_type' => 'transfer_out',
            'reference' => 'Transfer #' . $transferId,
            'user_id' => $userId,
            'reason' => 'Transfer to another store',
        ];
        $this->applyMovement($data, -abs($quantity), null, false);
    }

    public function transferIn(int $companyId, int $storeId, int $itemId, float $quantity, int $transferId, int $userId): void
    {
        $data = [
            'company_id' => $companyId,
            'store_id' => $storeId,
            'item_id' => $itemId,
            'movement_type' => 'transfer_in',
            'reference' => 'Transfer #' . $transferId,
            'user_id' => $userId,
            'reason' => 'Transfer from another store',
        ];
        $this->applyMovement($data, abs($quantity), null, false);
    }

    private function applyMovement(array $data, float $quantityChange, ?float $unitCost, bool $wrapTransaction): void
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        try {
            if ($wrapTransaction) {
                $db->beginTransaction();
            }

            $itemStore = $this->fetchItemStore($data['company_id'], $data['store_id'], $data['item_id']);
            $currentQty = (float)($itemStore['quantity'] ?? 0);
            $currentCost = (float)($itemStore['avg_cost'] ?? 0);

            $newQty = $currentQty + $quantityChange;
            if ($newQty < 0) {
                throw new RuntimeException('Stock cannot be negative for item ' . $data['item_id']);
            }

            $avgCost = $currentCost;
            if ($quantityChange > 0 && $unitCost !== null) {
                $avgCost = $currentQty <= 0
                    ? $unitCost
                    : (($currentQty * $currentCost) + ($quantityChange * $unitCost)) / ($currentQty + $quantityChange);
            }

            $this->upsertItemStore($data['company_id'], $data['store_id'], $data['item_id'], $newQty, $avgCost);

            $movement = [
                'company_id' => $data['company_id'],
                'store_id' => $data['store_id'],
                'item_id' => $data['item_id'],
                'movement_type' => $data['movement_type'],
                'quantity' => $quantityChange,
                'unit_cost' => $unitCost ?? $avgCost,
                'reason' => $data['reason'] ?? '',
                'reference' => $data['reference'] ?? '',
                'user_id' => $data['user_id'] ?? null,
            ];
            $this->movements->log($movement);

            $this->audit->record([
                'company_id' => $data['company_id'],
                'user_id' => $data['user_id'] ?? null,
                'action' => 'stock_' . $data['movement_type'],
                'entity_type' => 'item',
                'entity_id' => $data['item_id'],
                'data_snapshot' => [
                    'before_quantity' => $currentQty,
                    'after_quantity' => $newQty,
                    'movement_quantity' => $quantityChange,
                    'store_id' => $data['store_id'],
                    'unit_cost' => $movement['unit_cost'],
                ],
            ]);

            if ($wrapTransaction) {
                $db->commit();
            }
        } catch (Throwable $e) {
            if ($wrapTransaction) {
                $db->rollback();
            }
            throw $e;
        }
    }

    private function fetchItemStore(int $companyId, int $storeId, int $itemId): ?array
    {
        $stmt = Database::getInstance()->getConnection()->prepare('SELECT * FROM item_stores WHERE company_id = ? AND store_id = ? AND item_id = ? FOR UPDATE');
        $stmt->bind_param('iii', $companyId, $storeId, $itemId);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $result ?: null;
    }

    private function upsertItemStore(int $companyId, int $storeId, int $itemId, float $quantity, float $avgCost): void
    {
        $conn = Database::getInstance()->getConnection();
        $stmt = $conn->prepare('INSERT INTO item_stores (company_id, store_id, item_id, quantity, avg_cost) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE quantity = VALUES(quantity), avg_cost = VALUES(avg_cost), updated_at = NOW()');
        $stmt->bind_param('iiidd', $companyId, $storeId, $itemId, $quantity, $avgCost);
        $stmt->execute();
        $stmt->close();
    }
}
