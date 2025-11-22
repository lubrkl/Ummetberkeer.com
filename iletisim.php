<?php 
include 'header.php'; 

// Form gönderildi mi kontrol et
$mesajDurumu = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $isim = htmlspecialchars($_POST['isim']);
    $email = htmlspecialchars($_POST['email']);
    $mesaj = htmlspecialchars($_POST['mesaj']);

    // Burada normalde mail() fonksiyonu çalışır.
    // Şimdilik simülasyon yapıyoruz:
    $mesajDurumu = '<div class="alert alert-success">✅ Mesajınız sisteme kaydedildi! En kısa sürede dönüş yapacağım.</div>';
}
?>

<div class="container">
    <h1 class="gradient-text">İletişim</h1>
    <p style="color: #aaa; margin-bottom: 40px;">Projeleriniz veya sorularınız için bana ulaşın.</p>

    <?php echo $mesajDurumu; ?>

    <div class="contact-wrapper">
        
        <div class="contact-info">
            <h3 style="color: #fff; margin-top: 0;">Bağlantı Bilgileri</h3>
            <p style="color: #888; font-size: 0.9rem;">Manisa, Türkiye</p>
            <hr style="border-color: #333;">
            
            <p><i class="fas fa-envelope" style="color: #4da6ff; width: 20px;"></i> iletisim@ummetberkeer.com</p>
            <p><i class="fab fa-instagram" style="color: #e1306c; width: 20px;"></i> @ummetberkeer</p>
            <p><i class="fab fa-github" style="color: #fff; width: 20px;"></i> lubrkl</p>
            
            <div style="margin-top: 30px; padding: 15px; background: #000; border-radius: 5px; font-family: monospace; font-size: 0.8rem; color: #00ff00;">
                > System status: Online<br>
                > Open for work: Yes<br>
                > Coffee level: %80
            </div>
        </div>

        <div class="contact-form">
            <form method="POST" action="">
                <div class="form-group">
                    <label>Adınız Soyadınız</label>
                    <input type="text" name="isim" class="form-control" placeholder="Örn: Ahmet Yılmaz" required>
                </div>

                <div class="form-group">
                    <label>E-posta Adresiniz</label>
                    <input type="email" name="email" class="form-control" placeholder="mail@ornek.com" required>
                </div>

                <div class="form-group">
                    <label>Mesajınız</label>
                    <textarea name="mesaj" class="form-control" placeholder="Proje fikrinizden bahsedin..." required></textarea>
                </div>

                <button type="submit" class="btn btn-glow" style="width: 100%; cursor: pointer;">
                    <i class="fas fa-paper-plane"></i> Mesajı Gönder
                </button>
            </form>
        </div>

    </div>
</div>

<?php include 'footer.php'; ?>