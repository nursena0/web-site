<?php 
include 'header.php'; 

// Sipariş Verme İşlemi
if (isset($_POST['siparis_ver'])) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
    
    $uid = $_SESSION['user_id'];
    $urun_ad = $_POST['urun_ad'];
    $fiyat = $_POST['fiyat'];
    $adres = $conn->real_escape_string($_POST['adres']);
    
    $sql = "INSERT INTO siparisler (user_id, urun_ad, fiyat, adres) VALUES ('$uid', '$urun_ad', '$fiyat', '$adres')";
    if($conn->query($sql)){
        echo "<div class='alert'>✅ Sipariş alındı kral! Adrese doğru yola çıkacak.</div>";
    }
}
?>

<h2 style="color:#ffd700; text-align:center; border-bottom:2px solid #333; padding-bottom:10px;">🔥 Günün Taze Çıkanları</h2>

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
    <?php
    $result = $conn->query("SELECT * FROM urunler ORDER BY id DESC");
    if($result->num_rows > 0):
        while($row = $result->fetch_assoc()):
    ?>
    <div class="card">
        <div style="height:200px; overflow:hidden; border-radius:5px; margin-bottom:15px; border:1px solid #444;">
            <?php if($row['resim']): ?>
                <img src="<?php echo $row['resim']; ?>" style="width:100%; height:100%; object-fit:cover;">
            <?php else: ?>
                <div style="display:flex; align-items:center; justify-content:center; height:100%; color:#555;">Resim Yok</div>
            <?php endif; ?>
        </div>
        
        <h3><?php echo $row['ad']; ?></h3>
        <p style="color:#aaa; font-size:14px;"><?php echo $row['aciklama']; ?></p>
        <div class="price"><?php echo $row['fiyat']; ?> ₺</div>
        
        <?php if(isset($_SESSION['user_id'])): ?>
            <form method="post" style="margin-top:15px; border-top:1px solid #333; padding-top:10px;">
                <input type="hidden" name="urun_ad" value="<?php echo $row['ad']; ?>">
                <input type="hidden" name="fiyat" value="<?php echo $row['fiyat']; ?>">
                
                <label style="font-size:12px; color:#888;">Teslimat Adresi:</label>
                <textarea name="adres" rows="2" placeholder="Sokak, No, Daire..." required></textarea>
                
                <button type="submit" name="siparis_ver">🛵 Siparişi Geç</button>
            </form>
        <?php else: ?>
            <a href="login.php"><button style="background:#444; color:#aaa;">Sipariş için Giriş Yap</button></a>
        <?php endif; ?>
    </div>
    <?php 
        endwhile; 
    else:
        echo "<p>Vitrinde mal kalmadı kral.</p>";
    endif;
    ?>
</div>

<?php include 'footer.php'; ?>