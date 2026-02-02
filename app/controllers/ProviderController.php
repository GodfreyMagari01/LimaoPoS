<?php
class ProviderController extends Controller
{
    private CompanyModel $companies;
    private StoreModel $stores;
    private ItemModel $items;
    private PosModel $pos;

    public function __construct()
    {
        require_role(['provider']);
        $this->companies = new CompanyModel();
        $this->stores = new StoreModel();
        $this->items = new ItemModel();
        $this->pos = new PosModel();
    }

    public function dashboard(): void
    {
        $stats = [
            'companies' => $this->companies->countAll(),
            'stores' => $this->stores->countAll(),
            'items' => $this->items->countAll(),
            'sales' => $this->pos->countSales(),
        ];

        $recentCompanies = $this->companies->recent(5);
        $this->render('provider/dashboard', compact('stats', 'recentCompanies'));
    }

    public function companies(): void
    {
        $companies = $this->companies->all();
        $this->render('provider/companies', compact('companies'));
    }

    public function createCompany(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'industry' => trim($_POST['industry'] ?? ''),
                'contact_email' => trim($_POST['contact_email'] ?? ''),
                'contact_phone' => trim($_POST['contact_phone'] ?? ''),
                'max_stores' => (int)($_POST['max_stores'] ?? 1),
            ];

            $this->companies->create($data);
            redirect('provider/companies');
        }

        $this->render('provider/company_form');
    }

    public function editCompany(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) {
            redirect('provider/companies');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'industry' => trim($_POST['industry'] ?? ''),
                'contact_email' => trim($_POST['contact_email'] ?? ''),
                'contact_phone' => trim($_POST['contact_phone'] ?? ''),
                'max_stores' => (int)($_POST['max_stores'] ?? 1),
                'status' => trim($_POST['status'] ?? 'active'),
            ];
            $this->companies->update($id, $data);
            redirect('provider/companies');
        }

        $company = $this->companies->find($id);
        $this->render('provider/company_form', compact('company'));
    }
}
