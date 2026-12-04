
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .page-panel {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,.05);
        max-width: 750px;
    }

    .form-header {
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e5e7eb;
    }

    .form-header h3 {
        margin: 0 0 6px;
        color: #1e293b;
    }

    .form-header p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    .form-group {
        margin-bottom: 18px;
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        margin-bottom: 7px;
        font-weight: bold;
        font-size: 14px;
        color: #334155;
    }

    .form-group input {
        width: 100%;
        padding: 11px 12px;
        font-size: 14px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        box-sizing: border-box;
        outline: none;
    }

    .form-group input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,.1);
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
        padding-top: 18px;
        border-top: 1px solid #e5e7eb;
    }

    .btn {
        display: inline-block;
        padding: 10px 17px;
        font-size: 13px;
        text-decoration: none;
        color: white;
        border-radius: 6px;
        border: none;
        cursor: pointer;
    }

    .btn-primary {
        background: #16a34a;
    }

    .btn-primary:hover {
        background: #15803d;
    }

    .btn-secondary {
        background: #64748b;
    }

    .btn-secondary:hover {
        background: #475569;
    }

    .alert-danger {
        background: #fee2e2;
        color: #991b1b;
        padding: 12px 15px;
        border-radius: 6px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .alert-danger ul {
        margin: 0;
        padding-left: 20px;
    }
</style>

<div class="page-panel">

    <div class="form-header">
        <p>Masukkan informasi barang baru ke dalam Master Barang.</p>
    </div>

    <?php $error = session()->getFlashdata('error'); ?>

    <?php if (!empty($error)): ?>
        <div class="alert-danger">
            <?php if (is_array($error)): ?>
                <ul>
                    <?php foreach ($error as $e): ?>
                        <li><?= esc($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <?= esc($error) ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('items/store') ?>" method="post">

        <?= csrf_field() ?>

        <div class="form-group">
            <label for="sku">SKU</label>
            <input
                type="text"
                id="sku"
                name="sku"
                value="<?= esc(old('sku')) ?>"
                placeholder="Masukkan kode SKU"
                required
            >
        </div>

        <div class="form-group">
            <label for="item_name">Nama Barang</label>
            <input
                type="text"
                id="item_name"
                name="item_name"
                value="<?= esc(old('item_name')) ?>"
                placeholder="Masukkan nama barang"
                required
            >
        </div>

        <div class="form-group">
            <label for="category">Kategori</label>
            <input
                type="text"
                id="category"
                name="category"
                value="<?= esc(old('category')) ?>"
                placeholder="Masukkan kategori barang"
                required
            >
        </div>

        <div class="form-group">
            <label for="min_stock">Minimum Stock</label>
            <input
                type="number"
                id="min_stock"
                name="min_stock"
                min="0"
                value="<?= esc(old('min_stock', 0)) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="current_stock">Current Stock</label>
            <input
                type="number"
                id="current_stock"
                name="current_stock"
                min="0"
                value="<?= esc(old('current_stock', 0)) ?>"
                required
            >
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                Simpan Barang
            </button>

            <a href="<?= site_url('items') ?>" class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>

</div>

<?= $this->endSection() ?>
