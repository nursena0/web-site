<?php 
include 'header.php'; 

// Güvenlik: Admin değilse at
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    echo "<div class='container'><div class='alert error'>⛔ Hop! Burası sadece ustalara özel.</div></div>";
    include 'footer.php';
    exit();
}

// Ürün Ekleme
if (isset($_POST['urun_ekle'])) {
    $ad = $conn->real_escape_string($_POST['ad']);
    $aciklama = $conn->real_escape_string($_POST['aciklama']);
    $fiyat = $_POST['fiyat'];
    $resim = $conn->real_escape_string($_POST['resim']);
    
    $conn->query("INSERT INTO urunler (ad, aciklama, fiyat, resim) VALUES ('$ad', '$aciklama', '$fiyat', '$resim')");
    echo "<div class='alert'>✅ Yeni pasta tezgaha kondu!</div>";
}
?>

<h2 style="color:#ff5252;">👨‍🍳 Usta Paneli</h2>

<div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
    <div class="card">
        <h3 style="margin-top:0;">🍰 Yeni Pasta Ekle</h3>
        <form method="post">
            <label>Pasta Adı:</label>
            <input type="text" name="ad" required>
            
            <label>İçerik / Açıklama:</label>
            <textarea name="aciklama" required></textarea>
            
            <label>Fiyat (TL):</label>
            <input type="number" step="0.01" name="fiyat" required>
            
            <label>Resim URL:</label>
            <input type="text" name="resim" placeholder="https://..." required>
            
            <button type="submit" name="urun_ekle">Ekle</button>
        </form>
    </div>

    <div class="card">
        <h3 style="margin-top:0;">📦 Gelen Siparişler</h3>
        <table>
            <tr>
                <th>Müşteri</th>
                <th>Ürün</th>
                <th>Adres</th>
            </tr>
            <?php
            $sql = "SELECT s.*, k.username FROM siparisler s JOIN kullanicilar k ON s.user_id = k.id ORDER BY s.id DESC";
            $res = $conn->query($sql);
            
            if($res->num_rows > 0) {
                while($row = $res->fetch_assoc()) {
                    echo "<tr>
                        <td><strong>{$row['username']}</strong></td>
                        <td>{$row['urun_ad']} <br> <small style='color:#ffd700'>{$row['fiyat']} ₺</small></td>
                        <td style='font-size:13px; color:#aaa;'>{$row['adres']}</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='3'>Henüz sipariş yok usta.</td></tr>";
            }
            ?>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>