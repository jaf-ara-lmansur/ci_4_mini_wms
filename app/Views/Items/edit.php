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
        .form-group {
            margin-bottom: 15px;
            display: flex;
            flex-direction: column;
        }
        .form-group p {
            margin: 0;
            font-size: 13px;
            color: #6b7280;
        }
        .form-group label {
            margin-bottom: 5px;
            font-weight: bold;
            font-size: 14px;
            font-weight: bold;
        }
         .form-header p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 8px;
            font-size: 14px;
            border: 1px solid #9e1d0c;
            border-radius: 6px;
            box-sizing: border-box;
        }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            font-size: 12px;
            text-decoration: none;
            color: #fff;
            background-color: #007bff;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }
        .btn-primary {
            background-color: #86bd10;
        }
        .btn-secondary {
            background-color: #6c757d;
        }
</style>
    <div class="page-panel">
        <div class="form-header">
            <p>Perbarui informasi barang yang ada di Master Barang.</p>
        </div>

        <?php $error= session()->getFlashdata('error'); ?>
        <?php if(! empty ($error)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($error as $e): ?>
                        <li><?= esc($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('items/update/'.$item['id']) ?>" method="post">
            <?php csrf_field(); ?>

            <div class="form-group">
                <label for="sku">SKU:</label>
                <input type="text" id="sku" name="sku" value="<?= old('sku', $item['sku']) ?>" required>
            </div>

            <div class="form-group">
                <label for="item_name">Nama Barang:</label>
                <input type="text" id="item_name" name="item_name" value="<?= old('item_name', $item['item_name']) ?>" required>
            </div>

            <div class="form-group">
                <label for="category">Kategori:</label>
                <input type="text" id="category" name="category" value="<?= old('category', $item['category']) ?>" required>
            </div>

            <div class="form-group">
                <label for="min_stock">Minimum Stock:</label>
                <input type="number" id="min_stock" name="min_stock" min="0" value="<?= old('min_stock', $item['min_stock']) ?>" required>
            </div>

            <div class="form-group">
                <label for="current_stock">Current Stock:</label>
                <input type="number" id="current_stock" name="current_stock" min="0" value="<?= old('current_stock', $item['current_stock']) ?>" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= site_url('items') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
    <?= $this->endSection() ?>