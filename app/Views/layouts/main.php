
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Mini WMS') ?></title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #263238;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #172554;
            color: white;
            padding: 24px 16px;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            margin: 0 0 8px 10px;
        }

        .brand-subtitle {
            color: #cbd5e1;
            font-size: 12px;
            margin: 0 0 30px 10px;
        }

        .user-profile {
            padding: 12px;
            background: #1e3a8a;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .user-profile small {
            display: block;
            color: #cbd5e1;
            margin-top: 5px;
        }

        .menu-label {
            color: #94a3b8;
            font-size: 11px;
            margin: 20px 10px 10px;
            text-transform: uppercase;
        }

        .menu a {
            display: block;
            color: #e2e8f0;
            text-decoration: none;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #2563eb;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .logout-button {
            background: #dc2626;
            color: white;
            border: 0;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 18px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        .card h3 {
            margin-top: 0;
            font-size: 15px;
            color: #64748b;
        }

        .card p {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 0;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .main-content {
                margin-left: 200px;
                padding: 18px;
            }
        }

        @media (max-width: 520px) {
            .sidebar {
                width: 165px;
                padding: 15px 8px;
            }

            .main-content {
                margin-left: 165px;
                padding: 14px;
            }

            .brand {
                font-size: 18px;
            }
        }
    </style>
</head>

<body>

<?php $role = session()->get('role'); ?>

<aside class="sidebar">

    <div class="brand">Mini WMS</div>
    <div class="brand-subtitle">Warehouse Management System</div>

    <div class="user-profile">
        <strong><?= esc(session()->get('username')) ?></strong>
        <small><?= esc(ucwords(str_replace('_', ' ', $role))) ?></small>
    </div>

    <nav class="menu">

        <div class="menu-label">Menu Utama</div>

        <a href="<?= site_url('dashboard') ?>">Dashboard</a>

        <a href="<?= site_url('inbound') ?>">Inbound</a>

        <?php if (in_array($role, ['super_admin', 'spv'], true)) : ?>
            <a href="<?= site_url('items') ?>">Items</a>
        <?php endif; ?>

        <?php if ($role === 'super_admin') : ?>

            <div class="menu-label">Administrasi</div>
            <a href="<?= site_url('users/super-admin') ?>">Kelola Super Admin</a>
            <a href="<?= site_url('users/spv') ?>">Kelola SPV</a>
            <a href="<?= site_url('users/checker') ?>">Kelola Checker</a>

        <?php elseif ($role === 'spv') : ?>

            <div class="menu-label">Administrasi</div>
            <a href="<?= site_url('users/checker') ?>">Kelola Checker</a>

        <?php endif; ?>

    </nav>

</aside>

<main class="main-content">

    <header class="topbar">
        <div>
            <h2><?= esc($title ?? 'Dashboard') ?></h2>
        </div>

        <form action="<?= site_url('logout') ?>" method="post">
            <?= csrf_field() ?>
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </header>

    <?= $this->renderSection('content') ?>

</main>

</body>
</html>
