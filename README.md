# TopkapıVote — Topluluk ve Kampüs Oylama Platformu

TopkapıVote, kullanıcıların anket ve oylama oluşturabildiği, aktif oylamalara katılabildiği, sonuçları yüzdelik grafiklerle anlık takip edebildiği ve yöneticilerin tüm içerikleri denetleyebildiği PHP & MySQL tabanlı bir web uygulamasıdır.

## Canlı Uygulama Adresi
- **Canlı Site (HTTPS):** https://topkapivote.free.nf

## Proje Ekibi
- **Cemalettin Doğukan Alp Türk**
- **Buğra Akgün**
- **Arda Yasin Kayretli**

## Kullanılan Teknolojiler
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Backend:** PHP 8+ (PDO & Prepared Statements)
- **Veritabanı:** MySQL / MariaDB (`users`, `polls`, `poll_options`, `votes`)
- **Güvenlik ve Yayın:** HTTPS (SSL), `password_hash()` / `password_verify()`, XSS koruması (`htmlspecialchars`), Rol Tabanlı Erişim Kontrolü (`member` / `admin`)

## Temel Özellikler
- Kullanıcı kayıt ve oturum yönetimi (`register.php`, `login.php`, `logout.php`)
- Kapak görselli (JPG/PNG/WEBP, maks. 1 MB) ve kapanış tarihli anket oluşturma (`create_poll.php`)
- Anket arama, durum filtreleme ve yüzdelik sonuç çubukları (`index.php`, `poll.php`)
- Veritabanı `UNIQUE (poll_id, user_id)` kısıtı ile mükerrer oy engelleme
- Anket sahiplerine özel durum değiştirme (Aç/Kapat) ve silme paneli (`my_polls.php`)
- Yönetici (Admin) denetim ve kullanıcı listeleme paneli (`admin.php`)

## Kurulum ve Çalıştırma
1. `database.sql` dosyasını MySQL / phpMyAdmin üzerinden içe aktarın.
2. `config.php` dosyasındaki veritabanı bağlantı bilgilerini (`$host`, `$name`, `$user`, `$pass`) kendi ortamınıza göre güncelleyin.
3. Proje dosyalarını web sunucusu kök dizinine (`htdocs` veya `public_html`) yerleştirin.

## Örnek Test Hesapları
- **Admin Hesabı:** `admin@topkapi.local` / Şifre: `password` *(veya canlı test sırasında güncellenen şifre)*
- **Üye Hesabı 1:** `member@topkapi.local` / Şifre: `password`
- **Üye Hesabı 2:** `arda@topkapi.local` / Şifre: `password`