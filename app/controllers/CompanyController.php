<?php
class CompanyController extends Controller
{
    private CompanyModel $companies;
    private StoreModel $stores;
    private ItemModel $items;
    private InventoryModel $inventory;
    private PosModel $pos;

    public function __construct()
    {
        require_role(['company-admin', 'manager', 'cashier', 'stock-clerk']);
        $this->companies = new CompanyModel();
        $this->stores = new StoreModel();
        $this->items = new ItemModel();
        $this->inventory = new InventoryModel();
        $this->pos = new PosModel();
    }

    public function dashboard(): void
    {
        $user = current_user();
        $companyId = $user['company_id'];
        $stats = [
            'stores' => $this->stores->countByCompany($companyId),
            'items' => $this->items->countByCompany($companyId),
            'stock_value' => $this->inventory->stockValueByCompany($companyId),
            'sales_today' => $this->pos->salesTotalByCompany($companyId, new DateTime()),
        ];
        $recentSales = $this->pos->recentSalesByCompany($companyId, 5);
        $lowStock = $this->inventory->lowStockItems($companyId, 5);

        $this->render('company/dashboard', compact('stats', 'recentSales', 'lowStock'));
    }
}
