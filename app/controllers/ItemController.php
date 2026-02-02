<?php
class ItemController extends Controller
{
    private ItemModel $items;

    public function __construct()
    {
        require_role(['company-admin', 'manager', 'stock-clerk']);
        $this->items = new ItemModel();
    }

    public function index(): void
    {
        $companyId = current_user()['company_id'];
        $items = $this->items->byCompany($companyId);
        $this->render('items/index', compact('items'));
    }

    public function create(): void
    {
        $companyId = current_user()['company_id'];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'company_id' => $companyId,
                'name' => trim($_POST['name'] ?? ''),
                'sku' => trim($_POST['sku'] ?? ''),
                'barcode' => trim($_POST['barcode'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'default_price' => (float)($_POST['default_price'] ?? 0),
            ];
            $this->items->create($data);
            redirect('items/index');
        }

        $this->render('items/form');
    }

    public function edit(): void
    {
        $companyId = current_user()['company_id'];
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) {
            redirect('items/index');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'sku' => trim($_POST['sku'] ?? ''),
                'barcode' => trim($_POST['barcode'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'default_price' => (float)($_POST['default_price'] ?? 0),
                'status' => trim($_POST['status'] ?? 'active'),
            ];
            $this->items->update($companyId, $id, $data);
            redirect('items/index');
        }

        $item = $this->items->find($companyId, $id);
        $this->render('items/form', compact('item'));
    }
}
