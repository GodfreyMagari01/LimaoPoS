<div class="container">
    <h1 class="mb-4">Create Sale</h1>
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
                        <label class="form-label">Session</label>
                        <select name="session_id" class="form-select" required>
                            <?php foreach ($sessions as $session): ?>
                                <option value="<?= $session['id'] ?>"><?= htmlspecialchars($session['code'] . ' (' . $session['store_name'] . ')') ?></option>
                            <?php endforeach; ?>
                        </select>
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
                        <div class="col-md-3">
                            <label class="form-label">Unit Price</label>
                            <input type="number" step="0.01" name="items[<?= $i ?>][unit_price]" class="form-control">
                        </div>
                    </div>
                <?php endfor; ?>
                <hr>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Cash</label>
                        <input type="number" step="0.01" name="payment_cash" class="form-control" value="0">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Card</label>
                        <input type="number" step="0.01" name="payment_card" class="form-control" value="0">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Mobile</label>
                        <input type="number" step="0.01" name="payment_mobile" class="form-control" value="0">
                    </div>
                </div>
                <div class="mt-4">
                    <button class="btn btn-primary" type="submit">Save Sale</button>
                    <a class="btn btn-link" href="<?= base_url('?route=pos/sales') ?>">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
