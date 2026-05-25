# Site Yönetim ERP

Apartman / site yönetimi için Laravel + Filament tabanlı ERP (geliştirme aşamasında).

## Şu an çalışan

- Laravel 13 + Filament 4 admin paneli
- SQLite ile hızlı yerel kurulum
- Giriş: **admin@siteyonetim.test** / **Admin123!**

## Hemen çalıştırma (bu PC)

```powershell
cd "C:\Users\ABRA\.cursor\projects\new proje site yönetimi"
php artisan serve
```

Tarayıcı:

- Ana sayfa: http://127.0.0.1:8000
- **Admin panel:** http://127.0.0.1:8000/admin

PHP 8.3 yoksa: `INSTALL_PHP.md` dosyasına bakın.

## Ofis bilgisayarında kurulum

```bash
git clone https://github.com/bulutselte3-bot/site-yonetim-erp.git
cd site-yonetim-erp
copy .env.example .env
php composer.phar install
php artisan key:generate
New-Item database\database.sqlite -ItemType File -Force
php artisan migrate --seed
php artisan serve
```

## Gereksinimler

- PHP 8.3+
- Composer 2.x
- MySQL 8.x (üretim) veya SQLite (yerel test)

## Henüz yapılmadı (plan)

- Daire / cari hesap / defter (ledger)
- Aidat, ısınma, ek gider modülleri
- Ödeme ve ekstre
- PDF raporlar
- Tam seed verisi (24 daire vb.)
