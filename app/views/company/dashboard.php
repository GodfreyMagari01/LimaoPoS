<div class="container">
    <h1 class="mb-4">Company Dashboard</h1>
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase">Stores</h6>
                    <p class="display-6 mb-0"><?= (int)$stats['stores'] ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase">Items</h6>
                    <p class="display-6 mb-0"><?= (int)$stats['items'] ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase">Stock Value</h6>
                    <p class="display-6 mb-0">$<?= number_format($stats['stock_value'], 2) ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase">Sales Today</h6>
                    <p class="display-6 mb-0">$<?= number_format($stats['sales_today'], 2) ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">Recent Sales</div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                        <tr>
                            <th>Code</th>
                            <th>Total</th>
                            <th>Date</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($recentSales as $sale): ?>
                            <tr>
                                <td><?= htmlspecialchars($sale['code']) ?></td>
                                <td>$<?= number_format($sale['total_amount'], 2) ?></td>
                                <td><?= htmlspecialchars(date('Y-m-d H:i', strtotime($sale['created_at']))) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($recentSales)): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">No sales yet.</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">Low Stock Items</div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                        <tr>
                            <th>Item</th>
                            <th>Quantity</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($lowStock as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['name']) ?></td>
                                <td><?= number_format($item['total_quantity'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($lowStock)): ?>
                            <tr>
                                <td colspan="2" class="text-center text-muted py-3">No items below the threshold.</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
