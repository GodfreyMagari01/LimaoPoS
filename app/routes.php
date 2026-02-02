<?php
return [
    'auth/login' => ['AuthController', 'login'],
    'auth/logout' => ['AuthController', 'logout'],

    'provider/dashboard' => ['ProviderController', 'dashboard'],
    'provider/companies' => ['ProviderController', 'companies'],
    'provider/company-create' => ['ProviderController', 'createCompany'],
    'provider/company-edit' => ['ProviderController', 'editCompany'],

    'company/dashboard' => ['CompanyController', 'dashboard'],

    'stores/index' => ['StoreController', 'index'],
    'stores/create' => ['StoreController', 'create'],
    'stores/edit' => ['StoreController', 'edit'],

    'items/index' => ['ItemController', 'index'],
    'items/create' => ['ItemController', 'create'],
    'items/edit' => ['ItemController', 'edit'],

    'inventory/overview' => ['InventoryController', 'overview'],
    'inventory/receive' => ['InventoryController', 'receive'],
    'inventory/adjust' => ['InventoryController', 'adjust'],

    'pos/sessions' => ['PosController', 'sessions'],
    'pos/session-open' => ['PosController', 'openSession'],
    'pos/session-close' => ['PosController', 'closeSession'],
    'pos/sales' => ['PosController', 'sales'],
    'pos/sale-create' => ['PosController', 'createSale'],
    'pos/returns' => ['PosController', 'returns'],
    'pos/return-create' => ['PosController', 'createReturn'],

    'transfers/index' => ['TransferController', 'index'],
    'transfers/create' => ['TransferController', 'create'],
    'transfers/send' => ['TransferController', 'send'],
    'transfers/receive' => ['TransferController', 'receiveTransfer'],
];
