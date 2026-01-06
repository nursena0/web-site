<?php 
include 'header.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$uid = $_SESSION['user_id'];
?>

<h2>👤 Profilim: <span style="color:#ffd700"><?php echo $_SESSION['username']; ?></span></h2>

<div class="card">
    <h3>🍽️ Geçmiş Siparişlerin</h3>
    <table>
        <tr>
            <th>Ürün</th>
            <th>Fiyat</th>
            <th>Teslimat Adresi</th>
            <th>Tarih</th>
        </tr>
        <?php
        $res = $conn->query("SELECT * FROM siparisler WHERE user_id = $uid ORDER BY id DESC");
        
        if($res->num_rows > 0) {
            while($row = $res->fetch_assoc()){
                echo "<tr>
                    <td>{$row['urun_ad']}</td>
                    <td style='color:#ffd700'>{$row['fiyat']} ₺</td>
                    <td style='font-size:13px;'>{$row['adres']}</td>
                    <td><small>{$row['tarih']}</small></td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>Henüz siftah yapmadın kral. Vitrine bi göz at.</td></tr>";
        }
        ?>
    </table>
</div>

<?php include 'footer.php'; ?>