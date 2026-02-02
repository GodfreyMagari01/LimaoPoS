<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Returns</h1>
        <a class="btn btn-primary" href="<?= base_url('?route=pos/return-create') ?>">New Return</a>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                <tr>
                    <th>Code</th>
                    <th>Sale</th>
                    <th>Total Refund</th>
                    <th>Date</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($returns as $return): ?>
                    <tr>
                        <td><?= htmlspecialchars($return['code']) ?></td>
                        <td><?= htmlspecialchars($return['sale_code']) ?></td>
                        <td>$<?= number_format($return['total_refund'], 2) ?></td>
                        <td><?= htmlspecialchars(date('Y-m-d H:i', strtotime($return['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($returns)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">No returns recorded yet.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
