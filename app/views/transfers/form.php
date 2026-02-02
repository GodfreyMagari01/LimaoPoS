<div class="container">
    <h1 class="mb-4">Create Transfer</h1>
    <div class="card">
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Source Store</label>
                        <select name="source_store_id" class="form-select" required>
                            <?php foreach ($stores as $store): ?>
                                <option value="<?= $store['id'] ?>"><?= htmlspecialchars($store['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Destination Store</label>
                        <select name="dest_store_id" class="form-select" required>
                            <?php foreach ($stores as $store): ?>
                                <option value="<?= $store['id'] ?>"><?= htmlspecialchars($store['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Notes</label>
                        <input type="text" name="notes" class="form-control">
                    </div>
                </div>
                <hr>
                <h5>Items</h5>
                <?php for ($i = 0; $i < 5; $i++): ?>
                    <div class="row g-2 align-items-end mb-2">
                        <div class="col-md-5">
                            <label class="form-label">Item</label>
                            <select name="items[<?= $i ?>][item_id]" class="form-select">
                                <option value="">Select item</option>
                                <?php foreach ($items as $item): ?>
                                    <option value="<?= $item['id'] ?>"><?= htmlspecialchars($item['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Quantity</label>
                            <input type="number" step="0.01" name="items[<?= $i ?>][quantity]" class="form-control">
                        </div>
                    </div>
                <?php endfor; ?>
                <div class="mt-4">
                    <button class="btn btn-primary" type="submit">Save Transfer</button>
                    <a class="btn btn-link" href="<?= base_url('?route=transfers/index') ?>">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
