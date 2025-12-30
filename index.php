<?php
session_start();

/*
|----------------------------------------------------
| Jika sudah login, langsung masuk dashboard
|----------------------------------------------------
*/
if (isset($_SESSION['login'])) {
    header("Location: admin/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin | SPK Butik Tarum</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        .login-card h3 {
            font-weight: 600;
            margin-bottom: 10px;
        }

        .login-card p {
            font-size: 14px;
            color: #6c757d;
            margin-bottom: 25px;
        }

        .btn-login {
            background-color: #667eea;
            border: none;
        }

        .btn-login:hover {
            background-color: #5a6fdc;
        }

        .footer-text {
            font-size: 12px;
            color: #999;
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="login-card">
    <h3 class="text-center">Login Admin</h3>
    <p class="text-center">Sistem Pendukung Keputusan<br>Butik Tarum</p>

    <form action="auth/proses_login.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input 
                type="text" 
                name="username" 
                class="form-control" 
                placeholder="Masukkan username"
                required
                autofocus
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input 
                type="password" 
                name="password" 
                class="form-control" 
                placeholder="Masukkan password"
                required
            >
        </div>

        <div class="d-grid mt-4">
            <button type="submit" class="btn btn-login text-white">
                Login
            </button>
        </div>
    </form>

    <div class="footer-text">
        © 2025 | SPK Butik Tarum
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/
