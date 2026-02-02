<div class="container">
    <h1 class="mb-4"><?= isset($store) ? 'Edit Store' : 'Create Store' ?></h1>
    <div class="card">
        <div class="card-body">
            <form method="post">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Store Name</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($store['name'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Code</label>
                        <input type="text" name="code" class="form-control" value="<?= htmlspecialchars($store['code'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($store['location'] ?? '') ?>">
                    </div>
                    <?php if (isset($store)): ?>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="active" <?= ($store['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= ($store['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="mt-4">
                    <button class="btn btn-primary" type="submit">Save</button>
                    <a class="btn btn-link" href="<?= base_url('?route=stores/index') ?>">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
