<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login-Mini WMS</title>
</head>
<style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        display: flex;
        justify-content: center;
        align-items: center;
        margin:0;
        min-height: 100vh;
    }
    .login-card {
        background-color: #fff;
        padding: 20px;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
    h2 {
        margin: 0 0 9px;
        text-align: center;
        color: #333;
    }
    .subtitle {
        text-align: center;
        color: #666;
        margin-bottom: 20px;
    }
    .form-group {
        margin-bottom: 15px;
    }
    label {
        display: block;
        margin-bottom: 5px;
        color: #333;
        font-size: 14px;
        font-weight: 600;
    }
    input{
        
        width: 100%;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 14px;    
    }
    input:focus {
        border-color: #007bff;
        outline: none;
    }
    button {
        width: 100%;
        padding: 10px;
        background-color: #007bff;
        color: #fff;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
    }
    button:hover {
        background-color: #0056b3;
    }
    .alert {
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 4px;
        font-size: 14px;
    }
    .error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    .success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }


</style>
<body>
    <div class="login-card">
        <h2>Login Mini WMS JFXS</h2>
        <p class="subtitle">Please enter your credentials to login into the system</p>
        <!-- Login form content goes here -->

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert error">
                <?php echo session()->getFlashdata('error'); ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert success">
                <?php echo session()->getFlashdata('success'); ?>
            </div>
        <?php endif; ?>
        <form action="<?php echo site_url('login') ?>" method="post">
            <?php echo csrf_field() ?>

            <div class="form-group">
                <label for="username">Username</label>
                <input
                type="text"
                name="username"
                id="username"
                value="<?php echo esc(old('username')??'') ?>"
                placeholder="Enter your username"
                required autocomplete="username" autofocus>

            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input 
                type="password" 
                name="password" 
                id="password" 
                required autocomplete="current-password" 
                placeholder="Enter your password">
            </div>

            <button type="submit">Login</button>
    </div>
</body>
</html>