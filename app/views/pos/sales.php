<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Sales</h1>
        <a class="btn btn-primary" href="<?= base_url('?route=pos/sale-create') ?>">New Sale</a>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                <tr>
                    <th>Code</th>
                    <th>Store</th>
                    <th>Total</th>
                    <th>Cash</th>
                    <th>Card</th>
                    <th>Mobile</th>
                    <th>Date</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($sales as $sale): ?>
                    <tr>
                        <td><?= htmlspecialchars($sale['code']) ?></td>
                        <td><?= htmlspecialchars($sale['store_name']) ?></td>
                        <td>$<?= number_format($sale['total_amount'], 2) ?></td>
                        <td>$<?= number_format($sale['payment_cash'], 2) ?></td>
                        <td>$<?= number_format($sale['payment_card'], 2) ?></td>
                        <td>$<?= number_format($sale['payment_mobile'], 2) ?></td>
                        <td><?= htmlspecialchars(date('Y-m-d H:i', strtotime($sale['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($sales)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No sales recorded yet.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
