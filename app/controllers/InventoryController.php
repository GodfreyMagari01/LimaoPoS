<?php
class InventoryController extends Controller
{
    private InventoryModel $inventory;
    private ItemModel $items;
    private StoreModel $stores;
    private StockService $stockService;

    public function __construct()
    {
        require_role(['company-admin', 'manager', 'stock-clerk']);
        $this->inventory = new InventoryModel();
        $this->items = new ItemModel();
        $this->stores = new StoreModel();
        $this->stockService = new StockService();
    }

    public function overview(): void
    {
        $companyId = current_user()['company_id'];
        $storeId = isset($_GET['store_id']) ? (int)$_GET['store_id'] : null;
        $stores = $this->stores->byCompany($companyId);
        $items = $this->inventory->inventoryByCompany($companyId, $storeId);

        $this->render('inventory/overview', compact('stores', 'items', 'storeId'));
    }

    public function receive(): void
    {
        $user = current_user();
        $companyId = $user['company_id'];
        $stores = $this->stores->byCompany($companyId);
        $items = $this->items->byCompany($companyId);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'company_id' => $companyId,
                'store_id' => (int)($_POST['store_id'] ?? 0),
                'item_id' => (int)($_POST['item_id'] ?? 0),
                'quantity' => (float)($_POST['quantity'] ?? 0),
                'unit_cost' => (float)($_POST['unit_cost'] ?? 0),
                'reference' => trim($_POST['reference'] ?? ''),
                'user_id' => $user['id'],
            ];

            $this->stockService->receiveStock($data);
            redirect('inventory/overview');
        }

        $this->render('inventory/receive_form', compact('stores', 'items'));
    }

    public function adjust(): void
    {
        $user = current_user();
        $companyId = $user['company_id'];
        $stores = $this->stores->byCompany($companyId);
        $items = $this->items->byCompany($companyId);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'company_id' => $companyId,
                'store_id' => (int)($_POST['store_id'] ?? 0),
                'item_id' => (int)($_POST['item_id'] ?? 0),
                'quantity' => (float)($_POST['quantity'] ?? 0),
                'reason' => trim($_POST['reason'] ?? ''),
                'reference' => trim($_POST['reference'] ?? ''),
                'direction' => trim($_POST['direction'] ?? 'decrease'),
                'unit_cost' => isset($_POST['unit_cost']) ? (float)$_POST['unit_cost'] : null,
                'user_id' => $user['id'],
            ];

            $this->stockService->adjustStock($data);
            redirect('inventory/overview');
        }

        $this->render('inventory/adjust_form', compact('stores', 'items'));
    }
}
