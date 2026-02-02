<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>POS Sessions</h1>
        <div>
            <a class="btn btn-outline-primary me-2" href="<?= base_url('?route=pos/session-open') ?>">Open Session</a>
            <a class="btn btn-outline-secondary" href="<?= base_url('?route=pos/session-close') ?>">Close Session</a>
        </div>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                <tr>
                    <th>Code</th>
                    <th>Store</th>
                    <th>Opened By</th>
                    <th>Opened At</th>
                    <th>Status</th>
                    <th>Opening Cash</th>
                    <th>Closing Cash</th>
                    <th>Expected Cash</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($sessions as $session): ?>
                    <tr>
                        <td><?= htmlspecialchars($session['code']) ?></td>
                        <td><?= htmlspecialchars($session['store_name']) ?></td>
                        <td><?= htmlspecialchars($session['user_name']) ?></td>
                        <td><?= htmlspecialchars(date('Y-m-d H:i', strtotime($session['opened_at']))) ?></td>
                        <td><span class="badge bg-<?= $session['status'] === 'open' ? 'success' : 'secondary' ?>"><?= htmlspecialchars($session['status']) ?></span></td>
                        <td>$<?= number_format($session['opening_cash'], 2) ?></td>
                        <td><?= $session['closing_cash'] !== null ? '$' . number_format($session['closing_cash'], 2) : '-' ?></td>
                        <td><?= $session['expected_cash'] !== null ? '$' . number_format($session['expected_cash'], 2) : '-' ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($sessions)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No sessions yet.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
