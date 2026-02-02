<?php
class TransferService
{
    private TransferModel $transfers;
    private NumberingService $numbering;
    private StockService $stock;
    private AuditService $audit;

    public function __construct()
    {
        $this->transfers = new TransferModel();
        $this->numbering = new NumberingService();
        $this->stock = new StockService();
        $this->audit = new AuditService();
    }

    public function createDraft(array $transferData, array $items): int
    {
        if ($transferData['source_store_id'] === $transferData['dest_store_id']) {
            throw new InvalidArgumentException('Source and destination stores must be different.');
        }

        $items = array_filter($items, fn($item) => !empty($item['item_id']) && $item['quantity'] > 0);
        if (empty($items)) {
            throw new InvalidArgumentException('A transfer requires at least one item.');
        }

        $db = Database::getInstance();
        try {
            $db->beginTransaction();
            $transferData['code'] = $this->numbering->nextTransferCode($transferData['company_id']);
            $transferId = $this->transfers->create($transferData);
            foreach ($items as $item) {
                $this->transfers->addItem($transferId, $item);
            }

            $this->audit->record([
                'company_id' => $transferData['company_id'],
                'user_id' => $transferData['created_by'],
                'action' => 'transfer_create',
                'entity_type' => 'transfer',
                'entity_id' => $transferId,
                'data_snapshot' => [
                    'items' => $items,
                    'notes' => $transferData['notes'],
                ],
            ]);

            $db->commit();
            return $transferId;
        } catch (Throwable $e) {
            $db->rollback();
            throw $e;
        }
    }

    public function send(int $transferId, int $userId): void
    {
        $transfer = $this->transfers->find($transferId);
        if (!$transfer || $transfer['status'] !== 'draft') {
            throw new RuntimeException('Transfer cannot be sent.');
        }

        $items = $this->transfers->items($transferId);
        $db = Database::getInstance();
        try {
            $db->beginTransaction();
            foreach ($items as $item) {
                $this->stock->transferOut($transfer['company_id'], $transfer['source_store_id'], (int)$item['item_id'], (float)$item['quantity'], $transferId, $userId);
            }
            $this->transfers->updateStatus($transferId, 'sent', ['user_id' => $userId]);
            $this->audit->record([
                'company_id' => $transfer['company_id'],
                'user_id' => $userId,
                'action' => 'transfer_send',
                'entity_type' => 'transfer',
                'entity_id' => $transferId,
                'data_snapshot' => $items,
            ]);
            $db->commit();
        } catch (Throwable $e) {
            $db->rollback();
            throw $e;
        }
    }

    public function receive(int $transferId, int $userId): void
    {
        $transfer = $this->transfers->find($transferId);
        if (!$transfer || $transfer['status'] !== 'sent') {
            throw new RuntimeException('Transfer cannot be received.');
        }

        $items = $this->transfers->items($transferId);
        $db = Database::getInstance();
        try {
            $db->beginTransaction();
            foreach ($items as $item) {
                $this->stock->transferIn($transfer['company_id'], $transfer['dest_store_id'], (int)$item['item_id'], (float)$item['quantity'], $transferId, $userId);
            }
            $this->transfers->updateStatus($transferId, 'received', ['user_id' => $userId]);
            $this->audit->record([
                'company_id' => $transfer['company_id'],
                'user_id' => $userId,
                'action' => 'transfer_receive',
                'entity_type' => 'transfer',
                'entity_id' => $transferId,
                'data_snapshot' => $items,
            ]);
            $db->commit();
        } catch (Throwable $e) {
            $db->rollback();
            throw $e;
        }
    }
}
