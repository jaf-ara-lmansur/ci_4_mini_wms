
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

    .data-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .data-table th,
    .data-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
    }

    .data-table th {
        background: #f8fafc;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .btn {
        display: inline-block;
        padding: 8px 12px;
        border: none;
        border-radius: 5px;
        color: white;
        text-decoration: none;
        cursor: pointer;
        font-size: 13px;
    }

    .btn-primary { background: #16a34a; }
    .btn-warning { background: #7c3aed; }
    .btn-danger { background: #dc2626; }

    .badge {
        padding: 5px 9px;
        border-radius: 5px;
        font-size: 12px;
    }

    .badge-danger {
        background: #fee2e2;
        color: #991b1b;
    }

    .badge-success {
        background: #dcfce7;
        color: #166534;
    }

    .row-low {
        background: #fff1f2;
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
        <h3><?= esc($title ?? 'Master Barang') ?></h3>

        <a href="<?= site_url('items/create') ?>" class="btn btn-primary">
            + Tambah Barang
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>SKU</th>
                    <th>Nama Barang</th>
                    <th>Min Stock</th>
                    <th>Current Stock</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($items)): ?>

                    <?php foreach ($items as $index => $item): ?>

                        <?php
                        $minStock = (int) ($item['min_stock'] ?? 0);
                        $currentStock = (int) ($item['current_stock'] ?? 0);
                        $isLowStock = $currentStock < $minStock;
                        ?>

                        <tr class="<?= $isLowStock ? 'row-low' : '' ?>">
                            <td><?= $index + 1 ?></td>

                            <td>
                                <strong><?= esc($item['sku']) ?></strong>
                            </td>

                            <td><?= esc($item['item_name']) ?></td>

                            <td><?= $minStock ?></td>

                            <td><?= $currentStock ?></td>

                            <td>
                                <?php if ($isLowStock): ?>
                                    <span class="badge badge-danger">
                                        Stok Rendah
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-success">
                                        Stok Aman
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <a href="<?= site_url('items/edit/' . $item['id']) ?>"
                                   class="btn btn-warning">
                                    Edit
                                </a>

                                <form action="<?= site_url('items/delete/' . $item['id']) ?>"
                                      method="post"
                                      style="display:inline;">

                                    <?= csrf_field() ?>

                                    <button type="submit"
                                            class="btn btn-danger"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus item ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7">Tidak ada data barang.</td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?= $this->endSection() ?>
