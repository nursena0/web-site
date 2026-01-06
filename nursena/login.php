<?php 
session_start();
include 'db.php';
$mesaj = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = $conn->real_escape_string($_POST['email']);
    $pass = $_POST['password'];
    
    $sql = "SELECT * FROM kullanicilar WHERE email='$email' AND password='$pass'";
    $res = $conn->query($sql);
    
    if($res->num_rows > 0){
        $row = $res->fetch_assoc();
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['rol'] = $row['rol'];
        header("Location: index.php");
        exit();
    } else {
        $mesaj = "Hatalı mail veya şifre homie.";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <title>Giriş Yap</title>
    <style>
        body { background:#1a1a1a; color:white; font-family:sans-serif; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
        .box { background:#252525; padding:40px; border-radius:10px; width:300px; text-align:center; border:1px solid #333; box-shadow:0 0 15px rgba(0,0,0,0.5); }
        input { width:100%; padding:10px; margin:10px 0; background:#333; border:1px solid #555; color:white; box-sizing:border-box; border-radius:4px; }
        button { width:100%; padding:10px; background:#ffd700; border:none; font-weight:bold; cursor:pointer; border-radius:4px; margin-top:10px; }
        a { color:#ffd700; text-decoration:none; }
    </style>
</head>
<body>
    <div class="box">
        <h2 style="color:#ffd700;">Giriş Yap</h2>
        <?php if($mesaj) echo "<p style='color:red;'>$mesaj</p>"; ?>
        <form method="post">
            <input type="email" name="email" placeholder="Email Adresi" required>
            <input type="password" name="password" placeholder="Şifre" required>
            <button type="submit">Dükkana Gir</button>
        </form>
        <p style="font-size:12px; margin-top:20px;">
            Hesabın yok mu? <a href="kayit.php">Kayıt Ol</a>
        </p>
        <p style="font-size:12px;"><a href="index.php" style="color:#777;">← Ana Sayfa</a></p>
    </div>
</body>
</html>