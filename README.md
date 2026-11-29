# Not Sistemi: Güvenli PHP/MySQL Web Uygulaması

Kendi yazdığım, ders notu tutan küçük bir web uygulaması. Amaç: uygulamayı baştan **güvenli** yazmak, her güvenlik kararının hangi saldırıya karşı alındığını anlamak ve savunmaları kendi laboratuvarımda doğrulamak.

## Laboratuvar ortamı

| Makine | Rol | Yazılım |
|---|---|---|
| Ubuntu Server 26.04 LTS (`hedef`) | Hedef sunucu | Apache, PHP, MySQL 8.4, OpenSSH |
| Kali Linux | Test / saldırgan makine | Firefox, curl |

İki sanal makine VirtualBox NAT Ağı (`labnet`, 10.0.2.0/24) üzerinde, dış dünyadan izole çalışır. Testlerin tamamı kendi makinelerimde yapıldı.

## Özellikler

- Kayıt ol / giriş yap / çıkış yap
- Giriş yapan kullanıcı kendi ders notlarını ekler, listeler, derse göre arar

## Güvenlik kararları

| Tehdit | Önlem | Dosya |
|---|---|---|
| SQL injection | Tüm sorgular prepared statement (`?` ile parametre bağlama), arama kutusundaki `LIKE` dahil | `login.php`, `register.php`, `notlar.php` |
| Parola sızıntısı | Parolalar `password_hash` ile (bcrypt) saklanır, düz metin tutulmaz. Doğrulama `password_verify` ile | `register.php`, `login.php` |
| XSS | Ekrana basılan tüm kullanıcı verisi `htmlspecialchars` ile kaçışlanır | tüm sayfalar |
| Kullanıcı adı tahmini | Giriş hatası hep aynı mesaj: "Kullanici adi veya parola hatali." | `login.php` |
| Session fixation | Girişte `session_regenerate_id(true)`, `session.use_strict_mode=1` | `login.php`, `oturum.php` |
| Çerez çalınması / taşınması | Oturum çerezinde `HttpOnly` ve `SameSite=Strict` | `oturum.php` |
| CSRF | Oturuma bağlı rastgele token, POST'ta `hash_equals` ile doğrulanır, eşleşmezse 403 | `oturum.php`, `notlar.php` |
| Yetkisiz erişim (IDOR) | Her sorguda `WHERE user_id = ?`; `user_id` formdan değil oturumdan alınır | `notlar.php` |
| Geçersiz girdi | Sunucu tarafı doğrulama: ders adı boş olamaz, not 0-100 arası tam sayı | `notlar.php` |
| Veritabanı yetkisi | Uygulama ayrı bir MySQL kullanıcısıyla bağlanır, yalnızca `SELECT, INSERT, UPDATE` yetkisi vardır | `schema.sql` |
| Sır sızıntısı | Gerçek
cat > README.md <<'EOF'
# Not Sistemi: Güvenli PHP/MySQL Web Uygulaması

Kendi yazdığım, ders notu tutan küçük bir web uygulaması. Amaç: uygulamayı baştan **güvenli** yazmak, her güvenlik kararının hangi saldırıya karşı alındığını anlamak ve savunmaları kendi laboratuvarımda doğrulamak.

## Laboratuvar ortamı

| Makine | Rol | Yazılım |
|---|---|---|
| Ubuntu Server 26.04 LTS (`hedef`) | Hedef sunucu | Apache, PHP, MySQL 8.4, OpenSSH |
| Kali Linux | Test / saldırgan makine | Firefox, curl |

İki sanal makine VirtualBox NAT Ağı (`labnet`, 10.0.2.0/24) üzerinde, dış dünyadan izole çalışır. Testlerin tamamı kendi makinelerimde yapıldı.

## Özellikler

- Kayıt ol / giriş yap / çıkış yap
- Giriş yapan kullanıcı kendi ders notlarını ekler, listeler, derse göre arar

## Güvenlik kararları

| Tehdit | Önlem | Dosya |
|---|---|---|
| SQL injection | Tüm sorgular prepared statement (`?` ile parametre bağlama), arama kutusundaki `LIKE` dahil | `login.php`, `register.php`, `notlar.php` |
| Parola sızıntısı | Parolalar `password_hash` ile (bcrypt) saklanır, düz metin tutulmaz. Doğrulama `password_verify` ile | `register.php`, `login.php` |
| XSS | Ekrana basılan tüm kullanıcı verisi `htmlspecialchars` ile kaçışlanır | tüm sayfalar |
| Kullanıcı adı tahmini | Giriş hatası hep aynı mesaj: "Kullanici adi veya parola hatali." | `login.php` |
| Session fixation | Girişte `session_regenerate_id(true)`, `session.use_strict_mode=1` | `login.php`, `oturum.php` |
| Çerez çalınması / taşınması | Oturum çerezinde `HttpOnly` ve `SameSite=Strict` | `oturum.php` |
| CSRF | Oturuma bağlı rastgele token, POST'ta `hash_equals` ile doğrulanır, eşleşmezse 403 | `oturum.php`, `notlar.php` |
| Yetkisiz erişim (IDOR) | Her sorguda `WHERE user_id = ?`; `user_id` formdan değil oturumdan alınır | `notlar.php` |
| Geçersiz girdi | Sunucu tarafı doğrulama: ders adı boş olamaz, not 0-100 arası tam sayı | `notlar.php` |
| Veritabanı yetkisi | Uygulama ayrı bir MySQL kullanıcısıyla bağlanır, yalnızca `SELECT, INSERT, UPDATE` yetkisi vardır | `schema.sql` |
| Sır sızıntısı | Gerçek `config.php` depoda yok (`.gitignore`), yerine `config.example.php` var | `.gitignore` |

## Doğrulama (kendi laboratuvarımda)

- [x] Veritabanında parola düz metin değil, `$2y$12$...` bcrypt hash'i olarak duruyor
- [x] Oturum çerezi `Set-Cookie: PHPSESSID=...; HttpOnly; SameSite=Strict` ile geliyor (`curl -si` çıktısı)
- [x] Forma gizli `csrf` alanı bozulup gönderilince sunucu "Gecersiz istek." (HTTP 403) döndürüyor, kayıt eklenmiyor
- [x] Oturum açmadan `notlar.php` açılınca giriş sayfasına yönlendiriliyor
- [ ] Araçlarla otomatik tarama (kendi uygulamama karşı, sadece lab içinde)
- [ ] Açıklı karşılaştırma uygulaması (DVWA) ile aynı açık sınıflarının yan yana incelenmesi

## Bilinen sınırlamalar

- Uygulama HTTP üzerinde çalışıyor, bu yüzden çerezde `Secure` bayrağı yok. Gerçek ortamda HTTPS şart.
- Giriş denemelerine hız sınırı (brute force koruması) henüz yok.
- Kayıt/giriş formlarında CSRF token'ı yok (yalnızca not ekleme formunda var).
- Parola politikası zayıf (en az 6 karakter).
- Güvenlik olayları için günlük (log) tutulmuyor.

## Kurulum

1. Apache, PHP, MySQL kur.
2. `schema.sql` ile tabloları oluştur, kısıtlı yetkili bir MySQL kullanıcısı tanımla.
3. `config.example.php` dosyasını `config.php` olarak kopyala, parolayı gir.
4. Dosyaları web kök dizinine koy.

## Öğrendiklerim

- Prepared statement, kullanıcı girdisini sorgudan ayırarak SQL injection'ı engeller.
- Hash şifreleme değildir: geri döndürülemez, parola doğrulaması hash karşılaştırmasıyla yapılır.
- Yetki kontrolü için kimlik bilgisi (user_id) oturumdan alınmalı, istemciden gelen veriye güvenilmemeli.
- CSRF'ye karşı iki katman: token + SameSite çerez.
