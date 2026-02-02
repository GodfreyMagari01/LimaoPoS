<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Inventory Overview</h1>
        <div>
            <a class="btn btn-outline-primary me-2" href="<?= base_url('?route=inventory/receive') ?>">Receive Stock</a>
            <a class="btn btn-outline-secondary" href="<?= base_url('?route=inventory/adjust') ?>">Adjust Stock</a>
        </div>
    </div>
    <form class="mb-3" method="get">
        <input type="hidden" name="route" value="inventory/overview">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Store</label>
                <select name="store_id" class="form-select">
                    <option value="">All Stores</option>
                    <?php foreach ($stores as $store): ?>
                        <option value="<?= $store['id'] ?>" <?= $storeId == $store['id'] ? 'selected' : '' ?>><?= htmlspecialchars($store['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary" type="submit">Filter</button>
            </div>
        </div>
    </form>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                <tr>
                    <th>Store</th>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Average Cost</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['store_name']) ?></td>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td><?= number_format($item['quantity'], 2) ?></td>
                        <td>$<?= number_format($item['avg_cost'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($items)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">No inventory records yet.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
