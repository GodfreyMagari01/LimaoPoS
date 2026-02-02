<div class="container">
    <h1 class="mb-4">Provider Dashboard</h1>
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card text-bg-primary">
                <div class="card-body">
                    <h6 class="card-subtitle text-uppercase text-white-50">Companies</h6>
                    <p class="display-6 mb-0"><?= (int)$stats['companies'] ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-success">
                <div class="card-body">
                    <h6 class="card-subtitle text-uppercase text-white-50">Stores</h6>
                    <p class="display-6 mb-0"><?= (int)$stats['stores'] ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-info">
                <div class="card-body">
                    <h6 class="card-subtitle text-uppercase text-white-50">Items</h6>
                    <p class="display-6 mb-0"><?= (int)$stats['items'] ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-dark">
                <div class="card-body">
                    <h6 class="card-subtitle text-uppercase text-white-50">Sales</h6>
                    <p class="display-6 mb-0"><?= (int)$stats['sales'] ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span>Recent Companies</span>
            <a class="btn btn-sm btn-primary" href="<?= base_url('?route=provider/company-create') ?>">New Company</a>
        </div>
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Industry</th>
                    <th>Contact Email</th>
                    <th>Created</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($recentCompanies as $company): ?>
                    <tr>
                        <td><?= htmlspecialchars($company['name']) ?></td>
                        <td><?= htmlspecialchars($company['industry']) ?></td>
                        <td><?= htmlspecialchars($company['contact_email']) ?></td>
                        <td><?= htmlspecialchars(date('Y-m-d', strtotime($company['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($recentCompanies)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-3">No companies yet.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
