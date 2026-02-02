<?php
class TransferController extends Controller
{
    private TransferModel $transfers;
    private StoreModel $stores;
    private ItemModel $items;
    private TransferService $transferService;

    public function __construct()
    {
        require_role(['company-admin', 'manager', 'stock-clerk']);
        $this->transfers = new TransferModel();
        $this->stores = new StoreModel();
        $this->items = new ItemModel();
        $this->transferService = new TransferService();
    }

    public function index(): void
    {
        $companyId = current_user()['company_id'];
        $transfers = $this->transfers->byCompany($companyId);
        $this->render('transfers/index', compact('transfers'));
    }

    public function create(): void
    {
        $companyId = current_user()['company_id'];
        $stores = $this->stores->byCompany($companyId);
        $items = $this->items->byCompany($companyId);

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $transferData = [
                'company_id' => $companyId,
                'source_store_id' => (int)($_POST['source_store_id'] ?? 0),
                'dest_store_id' => (int)($_POST['dest_store_id'] ?? 0),
                'notes' => trim($_POST['notes'] ?? ''),
                'created_by' => current_user()['id'],
            ];

            $itemsData = [];
            foreach (($_POST['items'] ?? []) as $item) {
                if (!empty($item['item_id']) && (float)$item['quantity'] > 0) {
                    $itemsData[] = [
                        'item_id' => (int)$item['item_id'],
                        'quantity' => (float)$item['quantity'],
                    ];
                }
            }

            try {
                $this->transferService->createDraft($transferData, $itemsData);
                redirect('transfers/index');
            } catch (Throwable $e) {
                $error = $e->getMessage();
            }
        }

        $this->render('transfers/form', compact('stores', 'items', 'error'));
    }

    public function send(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id) {
            try {
                $this->transferService->send($id, current_user()['id']);
            } catch (Throwable $e) {
                $_SESSION['flash_error'] = $e->getMessage();
            }
        }
        redirect('transfers/index');
    }

    public function receiveTransfer(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id) {
            try {
                $this->transferService->receive($id, current_user()['id']);
            } catch (Throwable $e) {
                $_SESSION['flash_error'] = $e->getMessage();
            }
        }
        redirect('transfers/index');
    }
}
