<div class="container">
    <h1 class="mb-4">Adjust Stock</h1>
    <div class="card">
        <div class="card-body">
            <form method="post">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Store</label>
                        <select name="store_id" class="form-select" required>
                            <?php foreach ($stores as $store): ?>
                                <option value="<?= $store['id'] ?>"><?= htmlspecialchars($store['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Item</label>
                        <select name="item_id" class="form-select" required>
                            <?php foreach ($items as $item): ?>
                                <option value="<?= $item['id'] ?>"><?= htmlspecialchars($item['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Direction</label>
                        <select name="direction" class="form-select">
                            <option value="decrease">Decrease</option>
                            <option value="increase">Increase</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Quantity</label>
                        <input type="number" step="0.01" name="quantity" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Reason</label>
                        <input type="text" name="reason" class="form-control" placeholder="e.g. Damaged">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Reference</label>
                        <input type="text" name="reference" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Unit Cost (optional)</label>
                        <input type="number" step="0.01" name="unit_cost" class="form-control">
                    </div>
                </div>
                <div class="mt-4">
                    <button class="btn btn-primary" type="submit">Save</button>
                    <a class="btn btn-link" href="<?= base_url('?route=inventory/overview') ?>">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
