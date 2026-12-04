<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=esc($title??'Inbound Logs') ?></title>
</head>
<style>
    /* table {
        border-collapse: collapse;
        width: 100%;
    }
    th, td {
        padding: 8px;
        text-align: left;
    }
    th {
        background-color: #f2f2f2;
    } */

         body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #1cd019;
        }
        .container {
            max-width: 960px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            padding: 10px 15px;
            margin: 5px 5px 5px 0;
            font-size: 14px;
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
            background-color: #410883;
        }
        .btn-danger {
            background-color: #d91515;
        }
        .row-low {
            background-color: #a2101c;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th{
            padding: 10px 12px;
            text-align: center;
            border: 1px solid #ddd;
            white-space: nowrap;
        } 
        td {
            padding: 10px 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        footer {
            margin-top: 20px;
            padding: 10px;
            background-color: #aba7a7;
            text-align: center;
        }
        .user-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .user-info span {
            font-weight: bold;
        }
        .btn-logout {
            padding: 5px 10px;
            font-size: 12px;
            text-decoration: none;
            color: #fff;
            background-color: #d91515;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }
        .btn-logout:hover {
            background-color: #a2101c;
        }
    </style>
<body>
    
    <div class="container">
        <div class="user-info">
                <span>
                    <?= esc(session()->get('username')) ?>
                    (<?= esc(session()->get('role')) ?>)
                </span>

                <form action="<?= site_url('logout') ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn-logout mb-3">
                        Logout
                    </button>
                </form>
         </div>

        <div class="topbar">
    <h1><?=esc($title??'Inbound Logs') ?></h1>
        </div>
    <?php if (session()->getFlashdata('success')): ?>
        <div style="color: green;"><?=esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div style="color: red;">
            <ul>
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?=esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

   <div> <a href="<?=site_url('/inbound/create') ?>" class="btn btn-primary">Catat Inbound</a>

   <?php if (session()->get('role') !== 'checker' ): ?>
    <a href="<?=site_url('items') ?>" class="btn btn-secondary">Manage Barang</a>
    <?php else: ?>
        <button class="btn btn-secondary" disabled style="opacity: 0.6; cursor: not-allowed;">Manage Barang</button>
    <?php endif; ?>

    </div>

    <table class="table">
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
            <?php if (! empty($logs)): ?>
                <?php foreach ($logs as $i => $log): ?>
            <tr>
         <td><?=esc($log['id']) ?></td>
                <td><?=esc($log['item_id']) ?></td>
                <td><?=esc($log['sku']) ?></td>
                <td><?=esc($log['item_name']) ?></td>
                <td><?=esc($log['quantity']) ?></td>
                <td><?=esc($log['qa_status']) ?></td>
                <td><?=esc($log['notes']) ?></td>
                <td><?= esc($log['created_at']) ?></td>
            </tr>
              <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8">No inbound logs found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
</div>
</body>

</html>
               