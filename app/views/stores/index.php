<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Stores</h1>
        <a class="btn btn-primary" href="<?= base_url('?route=stores/create') ?>">Add Store</a>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($stores as $store): ?>
                    <tr>
                        <td><?= htmlspecialchars($store['name']) ?></td>
                        <td><?= htmlspecialchars($store['code']) ?></td>
                        <td><?= htmlspecialchars($store['location']) ?></td>
                        <td><span class="badge bg-<?= ($store['status'] ?? 'active') === 'active' ? 'success' : 'secondary' ?>"><?= htmlspecialchars($store['status'] ?? 'active') ?></span></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-secondary" href="<?= base_url('?route=stores/edit&id=' . $store['id']) ?>">Edit</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($stores)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No stores added yet.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
