# PHP Kurulumu (Windows)

Bu proje **PHP 8.3+** gerektirir. Eski XAMPP (PHP 7.4) yeterli değildir.

## Hızlı kurulum (önerilen)

### Seçenek A — Winget (bu PC'de kullanıldı)

```powershell
winget install PHP.PHP.8.3 -e --accept-package-agreements --accept-source-agreements
```

Kurulumdan sonra **yeni bir PowerShell** açın ve `php -v` yazın (8.3.x görünmeli).

### Seçenek B — Laragon (ofis için en kolay)

1. https://laragon.org/download adresinden Laragon indirin
2. Kurulumda **PHP 8.3** seçin
3. Laragon'u başlatın → **Start All**
4. Proje klasörünü `C:\laragon\www\site-yonetim-erp` altına kopyalayın veya `git clone`

## Composer

Proje klasöründe `composer.phar` varsa:

```powershell
php composer.phar install
```

Yoksa: https://getcomposer.org/download — veya Laragon ile birlikte gelir.

## php.ini (winget PHP için)

Winget PHP kullanıyorsanız `php.ini-development` dosyasını `php.ini` olarak kopyalayın ve şu eklentileri açın:

- openssl, curl, mbstring, pdo_sqlite, sqlite3, fileinfo, zip, intl

## Kontrol

```powershell
php -v          # PHP 8.3.x
php -m | findstr openssl
php composer.phar --version
```

## Projeyi çalıştırma

```powershell
cd "C:\...\site-yonetim-erp"
copy .env.example .env
php artisan key:generate
# SQLite (hızlı test) — .env içinde DB_CONNECTION=sqlite
New-Item database\database.sqlite -ItemType File -Force
php artisan migrate --seed
php artisan serve
```

Tarayıcı: http://127.0.0.1:8000/admin

## Git (push)

Sistemde `git` yoksa Winget ile kurun veya projedeki `.tools` altına portable MinGit ekleyin:

```powershell
winget install Git.Git -e --accept-package-agreements
git remote add origin https://github.com/bulutselte3-bot/site-yonetim-erp.git
git push -u origin main
```
