<div class="container">
    <h1 class="mb-4"><?= isset($item) ? 'Edit Item' : 'Create Item' ?></h1>
    <div class="card">
        <div class="card-body">
            <form method="post">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Item Name</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($item['name'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">SKU</label>
                        <input type="text" name="sku" class="form-control" value="<?= htmlspecialchars($item['sku'] ?? '') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Barcode</label>
                        <input type="text" name="barcode" class="form-control" value="<?= htmlspecialchars($item['barcode'] ?? '') ?>">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($item['description'] ?? '') ?></textarea>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Default Price</label>
                        <input type="number" step="0.01" name="default_price" class="form-control" value="<?= htmlspecialchars($item['default_price'] ?? 0) ?>">
                    </div>
                    <?php if (isset($item)): ?>
                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="active" <?= ($item['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= ($item['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="mt-4">
                    <button class="btn btn-primary" type="submit">Save</button>
                    <a class="btn btn-link" href="<?= base_url('?route=items/index') ?>">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
