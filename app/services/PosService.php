<?php
class PosService
{
    private PosModel $pos;
    private StockService $stock;
    private AuditService $audit;

    public function __construct()
    {
        $this->pos = new PosModel();
        $this->stock = new StockService();
        $this->audit = new AuditService();
    }

    public function createSale(array $saleData, array $items): int
    {
        $items = array_filter($items, fn($item) => !empty($item['item_id']) && $item['quantity'] > 0);
        if (empty($items)) {
            throw new InvalidArgumentException('A sale must contain at least one item.');
        }

        $db = Database::getInstance();
        try {
            $db->beginTransaction();
            $lineItems = [];
            $total = 0;
            foreach ($items as $item) {
                $lineTotal = $item['quantity'] * $item['unit_price'];
                $lineItems[] = $item + ['line_total' => $lineTotal];
                $total += $lineTotal;
            }
            $saleData['total_amount'] = $total;

            $saleId = $this->pos->insertSale($saleData);
            foreach ($lineItems as $line) {
                $this->pos->insertSaleItem($saleId, $line);
                $this->stock->deductForSale($saleData['company_id'], $saleData['store_id'], $line['item_id'], $line['quantity'], $saleId, $saleData['user_id']);
            }

            $this->audit->record([
                'company_id' => $saleData['company_id'],
                'user_id' => $saleData['user_id'],
                'action' => 'pos_sale_create',
                'entity_type' => 'sale',
                'entity_id' => $saleId,
                'data_snapshot' => [
                    'items' => $lineItems,
                    'payments' => [
                        'cash' => $saleData['payment_cash'],
                        'card' => $saleData['payment_card'],
                        'mobile' => $saleData['payment_mobile'],
                    ],
                ],
            ]);

            $db->commit();
            return $saleId;
        } catch (Throwable $e) {
            $db->rollback();
            throw $e;
        }
    }

    public function createReturn(array $returnData, array $items): int
    {
        $items = array_filter($items, fn($item) => !empty($item['item_id']) && $item['quantity'] > 0);
        if (empty($items)) {
            throw new InvalidArgumentException('A return must contain at least one item.');
        }

        $sale = $this->pos->findSale($returnData['sale_id']);
        if (!$sale) {
            throw new RuntimeException('Sale not found for return.');
        }

        $db = Database::getInstance();
        try {
            $db->beginTransaction();
            $lineItems = [];
            $totalRefund = 0;
            foreach ($items as $item) {
                $lineTotal = $item['quantity'] * $item['unit_price'];
                $lineItems[] = $item + ['line_total' => $lineTotal];
                $totalRefund += $lineTotal;
            }

            $payload = [
                'sale_id' => $sale['id'],
                'company_id' => $sale['company_id'],
                'store_id' => $sale['store_id'],
                'session_id' => $sale['session_id'],
                'code' => $returnData['code'],
                'user_id' => $returnData['user_id'],
                'total_refund' => $totalRefund,
            ];
            $returnId = $this->pos->insertReturn($payload);
            foreach ($lineItems as $line) {
                $this->pos->insertReturnItem($returnId, $line);
                $this->stock->returnFromSale($sale['company_id'], $sale['store_id'], $line['item_id'], $line['quantity'], $returnId, $returnData['user_id']);
            }

            $this->audit->record([
                'company_id' => $sale['company_id'],
                'user_id' => $returnData['user_id'],
                'action' => 'pos_return_create',
                'entity_type' => 'return',
                'entity_id' => $returnId,
                'data_snapshot' => [
                    'items' => $lineItems,
                    'total_refund' => $totalRefund,
                ],
            ]);

            $db->commit();
            return $returnId;
        } catch (Throwable $e) {
            $db->rollback();
            throw $e;
        }
    }

    public function closeSession(int $sessionId, array $data): void
    {
        $session = $this->pos->getSession($sessionId);
        if (!$session || $session['status'] !== 'open') {
            throw new RuntimeException('Session cannot be closed.');
        }

        $payments = $this->pos->sessionPayments($sessionId);
        $refunds = $this->pos->sessionReturns($sessionId);
        $expectedCash = (float)($session['opening_cash'] + ($payments['cash'] ?? 0) - $refunds);

        $payload = [
            'closing_cash' => $data['closing_cash'],
            'expected_cash' => $expectedCash,
        ];
        $this->pos->closeSession($sessionId, $payload);

        $this->audit->record([
            'company_id' => $session['company_id'],
            'user_id' => $session['user_id'],
            'action' => 'pos_session_close',
            'entity_type' => 'session',
            'entity_id' => $sessionId,
            'data_snapshot' => [
                'opening_cash' => $session['opening_cash'],
                'closing_cash' => $data['closing_cash'],
                'expected_cash' => $expectedCash,
                'payments' => $payments,
                'refunds' => $refunds,
            ],
        ]);
    }
}
