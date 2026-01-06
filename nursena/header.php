<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'db.php';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ghetto Patisserie</title>
    <style>
        body { background-color: #1a1a1a; color: #f0f0f0; font-family: 'Segoe UI', sans-serif; margin: 0; padding-bottom: 50px; }
        
        /* Navbar - Gold & Dark */
        nav { background: #2b2b2b; padding: 15px 20px; border-bottom: 3px solid #ffd700; display: flex; justify-content: space-between; align-items: center; }
        nav .brand { font-size: 24px; font-weight: bold; color: #ffd700; text-decoration: none; text-shadow: 0 0 5px #ffd700; }
        nav a { color: #ccc; text-decoration: none; margin-left: 20px; font-weight: 500; transition:0.3s; }
        nav a:hover { color: #fff; text-shadow: 0 0 5px #fff; }

        .container { max-width: 1000px; margin: 30px auto; padding: 20px; }
        .card { background: #252525; padding: 20px; border-radius: 10px; margin-bottom: 20px; border: 1px solid #333; box-shadow: 0 4px 6px rgba(0,0,0,0.5); }
        
        input, textarea, button, select { width: 100%; padding: 12px; margin-top: 5px; border-radius: 5px; border: 1px solid #444; background: #333; color: white; box-sizing: border-box; }
        button { background: #ffd700; color: #000; font-weight: bold; border: none; cursor: pointer; transition: 0.3s; margin-top:10px; }
        button:hover { background: #ffea00; box-shadow: 0 0 10px #ffd700; }
        
        .price { font-size: 1.5em; color: #ffd700; font-weight: bold; margin: 10px 0; }
        .alert { padding: 15px; background: #2e7d32; color: white; margin-bottom: 15px; border-radius: 5px; text-align: center; font-weight:bold; }
        .error { background: #c62828; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; color:#ddd; }
        th, td { padding: 10px; border-bottom: 1px solid #444; text-align: left; }
        th { color: #ffd700; }
    </style>
</head>
<body>

<nav>
    <a href="index.php" class="brand">🍰 Ghetto Patisserie</a>
    <div>
        <?php if(isset($_SESSION['user_id'])): ?>
            <?php if($_SESSION['rol'] == 'admin'): ?>
                <a href="admin.php" style="color:#ff5252;">👨‍🍳 Fırın (Admin)</a>
            <?php endif; ?>
            <a href="profil.php">👤 <?php echo $_SESSION['username']; ?></a>
            <a href="cikis.php" style="color:#ff8a80;">Çıkış</a>
        <?php else: ?>
            <a href="login.php">Giriş Yap</a>
            <a href="kayit.php">Kayıt Ol</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container">