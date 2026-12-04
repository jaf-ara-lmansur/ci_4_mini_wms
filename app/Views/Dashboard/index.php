
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="card-grid">

    <div class="card">
        <h3>Inbound</h3>
        <p>Transaksi Masuk</p>
        <a href="<?= site_url('inbound') ?>">Lihat Inbound</a>
    </div>

    <?php if (in_array(session()->get('role'), ['super_admin', 'spv'], true)) : ?>
        <div class="card">
            <h3>Items</h3>
            <p>Data Barang</p>
            <a href="<?= site_url('items') ?>">Kelola Items</a>
        </div>
    <?php endif; ?>

    <?php if (in_array(session()->get('role'), ['super_admin', 'spv'], true)) : ?>
        <div class="card">
            <h3>User Management</h3>
            <p>Manajemen Pengguna</p>

            <?php if (session()->get('role') === 'super_admin') : ?>
                <a href="<?= site_url('users/super-admin') ?>">Kelola Pengguna</a>
            <?php else : ?>
                <a href="<?= site_url('users/checker') ?>">Kelola Checker</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>

<?= $this->endSection() ?>
