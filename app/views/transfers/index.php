<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Transfers</h1>
        <a class="btn btn-primary" href="<?= base_url('?route=transfers/create') ?>">New Transfer</a>
    </div>
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($_SESSION['flash_error']) ?>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                <tr>
                    <th>Code</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($transfers as $transfer): ?>
                    <tr>
                        <td><?= htmlspecialchars($transfer['code']) ?></td>
                        <td><?= htmlspecialchars($transfer['source_store']) ?></td>
                        <td><?= htmlspecialchars($transfer['dest_store']) ?></td>
                        <td><span class="badge bg-<?= $transfer['status'] === 'received' ? 'success' : ($transfer['status'] === 'sent' ? 'warning text-dark' : 'secondary') ?>"><?= htmlspecialchars(ucfirst($transfer['status'])) ?></span></td>
                        <td><?= htmlspecialchars(date('Y-m-d H:i', strtotime($transfer['created_at']))) ?></td>
                        <td class="text-end">
                            <?php if ($transfer['status'] === 'draft'): ?>
                                <a class="btn btn-sm btn-outline-primary" href="<?= base_url('?route=transfers/send&id=' . $transfer['id']) ?>">Send</a>
                            <?php elseif ($transfer['status'] === 'sent'): ?>
                                <a class="btn btn-sm btn-outline-success" href="<?= base_url('?route=transfers/receive&id=' . $transfer['id']) ?>">Receive</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($transfers)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No transfers recorded yet.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
