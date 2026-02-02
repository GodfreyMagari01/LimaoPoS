<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Companies</h1>
        <a class="btn btn-primary" href="<?= base_url('?route=provider/company-create') ?>">Add Company</a>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Industry</th>
                    <th>Stores Limit</th>
                    <th>Status</th>
                    <th>Contact</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($companies as $company): ?>
                    <tr>
                        <td><?= htmlspecialchars($company['name']) ?></td>
                        <td><?= htmlspecialchars($company['industry']) ?></td>
                        <td><?= htmlspecialchars($company['max_stores']) ?></td>
                        <td><span class="badge bg-<?= $company['status'] === 'active' ? 'success' : 'secondary' ?>"><?= htmlspecialchars($company['status']) ?></span></td>
                        <td>
                            <div><?= htmlspecialchars($company['contact_email']) ?></div>
                            <div class="text-muted small"><?= htmlspecialchars($company['contact_phone']) ?></div>
                        </td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-secondary" href="<?= base_url('?route=provider/company-edit&id=' . $company['id']) ?>">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($companies)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No companies registered yet.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
