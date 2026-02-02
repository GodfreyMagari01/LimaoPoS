<?php
class PosController extends Controller
{
    private PosModel $pos;
    private StoreModel $stores;
    private ItemModel $items;
    private NumberingService $numberingService;
    private PosService $posService;

    public function __construct()
    {
        require_role(['company-admin', 'manager', 'cashier']);
        $this->pos = new PosModel();
        $this->stores = new StoreModel();
        $this->items = new ItemModel();
        $this->numberingService = new NumberingService();
        $this->posService = new PosService();
    }

    public function sessions(): void
    {
        $user = current_user();
        $companyId = $user['company_id'];
        $sessions = $this->pos->sessionsByCompany($companyId);
        $stores = $this->stores->byCompany($companyId);

        $this->render('pos/sessions', compact('sessions', 'stores'));
    }

    public function openSession(): void
    {
        $user = current_user();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $companyId = $user['company_id'];
            $data = [
                'company_id' => $companyId,
                'store_id' => (int)($_POST['store_id'] ?? 0),
                'user_id' => $user['id'],
                'opening_cash' => (float)($_POST['opening_cash'] ?? 0),
                'code' => $this->numberingService->nextSessionCode($companyId),
            ];
            $this->pos->openSession($data);
            redirect('pos/sessions');
        }

        $stores = $this->stores->byCompany($user['company_id']);
        $this->render('pos/session_form', compact('stores'));
    }

    public function closeSession(): void
    {
        $user = current_user();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $sessionId = (int)($_POST['session_id'] ?? 0);
            $data = [
                'closing_cash' => (float)($_POST['closing_cash'] ?? 0),
            ];
            $this->posService->closeSession($sessionId, $data);
            redirect('pos/sessions');
        }

        $companyId = $user['company_id'];
        $sessions = $this->pos->openSessionsByCompany($companyId);
        $this->render('pos/session_form', ['sessions' => $sessions, 'mode' => 'close']);
    }

    public function sales(): void
    {
        $user = current_user();
        $companyId = $user['company_id'];
        $sales = $this->pos->salesByCompany($companyId);
        $items = $this->items->byCompany($companyId);
        $this->render('pos/sales', compact('sales'));
    }

    public function createSale(): void
    {
        $user = current_user();
        $companyId = $user['company_id'];
        $stores = $this->stores->byCompany($companyId);
        $items = $this->items->byCompany($companyId);
        $sessions = $this->pos->openSessionsByUser($user['id']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $saleData = [
                'company_id' => $companyId,
                'store_id' => (int)($_POST['store_id'] ?? 0),
                'session_id' => (int)($_POST['session_id'] ?? 0),
                'user_id' => $user['id'],
                'code' => $this->numberingService->nextSaleCode($companyId),
                'payment_cash' => (float)($_POST['payment_cash'] ?? 0),
                'payment_card' => (float)($_POST['payment_card'] ?? 0),
                'payment_mobile' => (float)($_POST['payment_mobile'] ?? 0),
            ];

            $itemsData = [];
            foreach (($_POST['items'] ?? []) as $item) {
                if (!empty($item['item_id']) && (float)$item['quantity'] > 0) {
                    $itemsData[] = [
                        'item_id' => (int)$item['item_id'],
                        'quantity' => (float)$item['quantity'],
                        'unit_price' => (float)$item['unit_price'],
                    ];
                }
            }

            $this->posService->createSale($saleData, $itemsData);
            redirect('pos/sales');
        }

        $this->render('pos/sale_form', compact('stores', 'items', 'sessions'));
    }

    public function returns(): void
    {
        $companyId = current_user()['company_id'];
        $returns = $this->pos->returnsByCompany($companyId);
        $this->render('pos/returns', compact('returns'));
    }

    public function createReturn(): void
    {
        $user = current_user();
        $companyId = $user['company_id'];
        $sales = $this->pos->salesByCompany($companyId);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $returnData = [
                'sale_id' => (int)($_POST['sale_id'] ?? 0),
                'user_id' => $user['id'],
                'code' => $this->numberingService->nextReturnCode($companyId),
            ];

            $itemsData = [];
            foreach (($_POST['items'] ?? []) as $item) {
                if (!empty($item['item_id']) && (float)$item['quantity'] > 0) {
                    $itemsData[] = [
                        'item_id' => (int)$item['item_id'],
                        'quantity' => (float)$item['quantity'],
                        'unit_price' => (float)$item['unit_price'],
                    ];
                }
            }

            $this->posService->createReturn($returnData, $itemsData);
            redirect('pos/returns');
        }

        $this->render('pos/return_form', compact('sales', 'items'));
    }
}
