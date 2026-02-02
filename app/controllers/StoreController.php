<?php
class StoreController extends Controller
{
    private StoreModel $stores;

    public function __construct()
    {
        require_role(['company-admin', 'manager']);
        $this->stores = new StoreModel();
    }

    public function index(): void
    {
        $companyId = current_user()['company_id'];
        $stores = $this->stores->byCompany($companyId);
        $this->render('stores/index', compact('stores'));
    }

    public function create(): void
    {
        $companyId = current_user()['company_id'];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'company_id' => $companyId,
                'name' => trim($_POST['name'] ?? ''),
                'code' => trim($_POST['code'] ?? ''),
                'location' => trim($_POST['location'] ?? ''),
            ];
            $this->stores->create($data);
            redirect('stores/index');
        }

        $this->render('stores/form');
    }

    public function edit(): void
    {
        $companyId = current_user()['company_id'];
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) {
            redirect('stores/index');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'code' => trim($_POST['code'] ?? ''),
                'location' => trim($_POST['location'] ?? ''),
                'status' => trim($_POST['status'] ?? 'active'),
            ];
            $this->stores->update($companyId, $id, $data);
            redirect('stores/index');
        }

        $store = $this->stores->find($companyId, $id);
        $this->render('stores/form', compact('store'));
    }
}
