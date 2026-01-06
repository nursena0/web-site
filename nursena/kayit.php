<?php 
include 'db.php';
$mesaj = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $user = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $pass = $_POST['password'];
    
    // Mail kontrolü
    $check = $conn->query("SELECT id FROM kullanicilar WHERE email='$email'");
    if($check->num_rows > 0){
        $mesaj = "Bu mail zaten kullanılıyor kral.";
    } else {
        $sql = "INSERT INTO kullanicilar (username, email, password) VALUES ('$user', '$email', '$pass')";
        if($conn->query($sql)){
            echo "<script>alert('Kayıt tamam! Giriş yapabilirsin.'); window.location.href='login.php';</script>";
        } else {
            $mesaj = "Hata oldu: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <title>Kayıt Ol</title>
    <style>
        body { background:#1a1a1a; color:white; font-family:sans-serif; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
        .box { background:#252525; padding:40px; border-radius:10px; width:300px; text-align:center; border:1px solid #333; box-shadow:0 0 15px rgba(0,0,0,0.5); }
        input { width:100%; padding:10px; margin:10px 0; background:#333; border:1px solid #555; color:white; box-sizing:border-box; border-radius:4px; }
        button { width:100%; padding:10px; background:#4caf50; color:white; border:none; font-weight:bold; cursor:pointer; border-radius:4px; margin-top:10px; }
        a { color:#4caf50; text-decoration:none; }
    </style>
</head>
<body>
    <div class="box">
        <h2 style="color:#4caf50;">Kayıt Ol</h2>
        <?php if($mesaj) echo "<p style='color:red;'>$mesaj</p>"; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Adın (Nick)" required>
            <input type="email" name="email" placeholder="Email Adresi" required>
            <input type="password" name="password" placeholder="Şifre" required>
            <button type="submit">Aramıza Katıl</button>
        </form>
        <p style="font-size:12px; margin-top:20px;">
            Zaten üye misin? <a href="login.php">Giriş Yap</a>
        </p>
    </div>
</body>
</html>