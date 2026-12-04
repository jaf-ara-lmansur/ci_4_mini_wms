
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .page-panel {
        background: white;
        padding: 22px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,.05);
    }

    .page-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .data-table th,
    .data-table td {
        padding: 12px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
    }

    .data-table th {
        background: #f8fafc;
        white-space: nowrap;
    }

    .btn {
        display: inline-block;
        padding: 9px 13px;
        border-radius: 5px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 13px;
    }

    .btn-primary {
        background: #16a34a;
        color: white;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 15px;
    }

    .alert-danger {
        background: #fee2e2;
        color: #991b1b;
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 15px;
    }
</style>

<div class="page-panel">

    <div class="page-actions">
        <h3><?= esc($title ?? 'Inbound Logs') ?></h3>

        <a href="<?= site_url('inbound/create') ?>"
           class="btn btn-primary">
            + Catat Inbound
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert-danger">
            <ul>
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item ID</th>
                    <th>SKU</th>
                    <th>Item Name</th>
                    <th>Qty</th>
                    <th>QA Status</th>
                    <th>Notes</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($logs)): ?>

                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><?= esc($log['id']) ?></td>
                            <td><?= esc($log['item_id']) ?></td>
                            <td><?= esc($log['sku']) ?></td>
                            <td><?= esc($log['item_name']) ?></td>
                            <td><?= esc($log['quantity']) ?></td>
                            <td><?= esc($log['qa_status']) ?></td>
                            <td><?= esc($log['notes']) ?></td>
                            <td><?= esc($log['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8">No inbound logs found.</td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?= $this->endSection() ?>
