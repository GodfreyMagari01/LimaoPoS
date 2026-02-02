<div class="container">
    <?php if (($mode ?? 'open') === 'close'): ?>
        <h1 class="mb-4">Close Session</h1>
        <div class="card">
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Session</label>
                        <select name="session_id" class="form-select" required>
                            <?php foreach ($sessions as $session): ?>
                                <option value="<?= $session['id'] ?>"><?= htmlspecialchars($session['code'] . ' (' . $session['store_name'] . ')') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Closing Cash</label>
                        <input type="number" step="0.01" name="closing_cash" class="form-control" required>
                    </div>
                    <button class="btn btn-primary" type="submit">Close Session</button>
                    <a class="btn btn-link" href="<?= base_url('?route=pos/sessions') ?>">Cancel</a>
                </form>
            </div>
        </div>
    <?php else: ?>
        <h1 class="mb-4">Open Session</h1>
        <div class="card">
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Store</label>
                        <select name="store_id" class="form-select" required>
                            <?php foreach ($stores as $store): ?>
                                <option value="<?= $store['id'] ?>"><?= htmlspecialchars($store['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Opening Cash</label>
                        <input type="number" step="0.01" name="opening_cash" class="form-control" required>
                    </div>
                    <button class="btn btn-primary" type="submit">Open Session</button>
                    <a class="btn btn-link" href="<?= base_url('?route=pos/sessions') ?>">Cancel</a>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>
