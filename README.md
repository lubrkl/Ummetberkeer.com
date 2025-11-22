👨‍💻 Ümmet Berke - Kişisel Portfolyo Web Sitesi
Bu proje, herhangi bir CMS (WordPress vb.) veya hazır site kurucu kullanılmadan, saf PHP, HTML5, CSS3 ve JavaScript kullanılarak sıfırdan geliştirilmiştir. Modern web standartlarına uygun, modüler, güvenli ve yaşayan (dinamik) bir yapıya sahiptir.

🔗 Canlı Demo: https://ummetberkeer.com

🚀 Proje Özellikleri
1. Modüler PHP Mimarisi
DRY (Don't Repeat Yourself) prensibine uygun yapı.

header.php ve footer.php dosyaları ile merkezi yönetim.

Sayfalar arası hızlı geçiş ve temiz kod yapısı.

2. GitHub API Entegrasyonu (Otomasyon)
projeler.php sayfası statik değildir.

JavaScript fetch API kullanılarak GitHub hesabımdaki repoları anlık olarak çeker.

GitHub'a yeni proje yüklediğimde site otomatik olarak güncellenir.

3. Modern UI/UX Tasarım
Hero Bölümü: JavaScript tabanlı "Typewriter" (Yazı yazma) efekti.

Infinite Tech Slider: Kullandığım teknolojilerin (C#, SQL, Docker vb.) sonsuz döngüde kayan animasyonu.

Timeline (Zaman Çizelgesi): Kariyer ve eğitim geçmişini gösteren dikey akış.

Neon & Dark Mode: Yazılımcı kültürüne uygun karanlık tema ve neon parlamalar (Glow effects).

Scroll-to-Top Rocket: Sayfa aşağı inince beliren, JavaScript destekli animasyonlu "Yukarı Çık" roketi.

4. Sunucu Güvenliği (.htaccess)
Proje güvenliği sunucu seviyesinde Apache yapılandırması ile sağlanmıştır:

🔒 HTTPS Zorunluluğu: HTTP istekleri otomatik olarak güvenli bağlantıya yönlendirilir.

🚫 Dizin Listeleme Kapalı: Klasör içeriklerinin (Options -Indexes) dışarıdan görüntülenmesi engellendi.

🛡️ Security Headers: XSS koruması, Clickjacking önleme ve MIME-type sniffing engellemeleri eklendi.

⛔ Dosya Koruması: .git, .env, .htaccess gibi kritik dosyalara erişim yasaklandı.

🛠️ Kullanılan Teknolojiler
Backend: PHP 8.x

Frontend: HTML5, CSS3 (Flexbox & Grid), JavaScript (ES6+)

Sunucu: Apache / Nginx (Plesk Panel Yönetimi)

API: GitHub REST API

Kütüphaneler: FontAwesome (İkonlar için)

📂 Dosya Yapısı
Plaintext

httpdocs/
├── index.php          # Ana Sayfa (Hero, Slider, Yazı Efekti)
├── projeler.php       # Projeler (GitHub API entegrasyonu)
├── hakkimda.php       # Hakkımda (Timeline ve Yetenekler)
├── iletisim.php       # İletişim Formu (Frontend Validasyonlu)
├── header.php         # Üst Menü ve Meta Etiketleri (Include)
├── footer.php         # Alt Bilgi, Scriptler ve Roket Butonu (Include)
├── style.css          # Tüm stil ve animasyon kodları
└── .htaccess          # Sunucu güvenlik yapılandırması

📧 İletişim
Bir proje fikriniz mi var veya sadece merhaba mı demek istiyorsunuz?

Web: ummetberkeer.com

GitHub: @lubrkl

© 2025 Ümmet Berke. Tüm hakları kodlarda saklıdır.
