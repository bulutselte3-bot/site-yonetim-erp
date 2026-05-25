# Site Yönetim ERP

Laravel 13 + Filament 4 ile apartman / site yönetimi (çift taraflı defter, aidat, ısınma, ek gider, tahsilat, raporlar).

## Çalıştırma

```powershell
cd "C:\Users\ABRA\.cursor\projects\new proje site yönetimi"
php artisan migrate:fresh --seed
php artisan serve
```

- **Panel:** http://127.0.0.1:8000/admin
- PHP **8.3+** gerekir (`INSTALL_PHP.md`)

## Giriş (seed)

| Rol | E-posta | Şifre |
|-----|---------|-------|
| Admin | admin@siteyonetim.test | Admin123! |
| Muhasebe | muhasebe@siteyonetim.test | Muhasebe123! |
| Yönetici | yonetici@siteyonetim.test | Yonetici123! |
| Daire sakini | sakin@siteyonetim.test | Sakin123! |

## Seed verisi

- **33 birim:** A Blok 16 daire + B Blok 16 daire + 1 dükkan (D1)
- **33 sakin** (her birimde birincil malik)
- Aidat, ısınma (33 okuma), ek gider, örnek tahsilatlar, site gideri

## Daire sakini (portal)

- `sakin@siteyonetim.test` → A Blok Daire 3 (Recep Kılıç) ile eşleştirilir
- Cari ekstre ve PDF yalnızca kendi birimine açılır; site geneli raporlar kapalıdır

## Test

```powershell
php artisan test
```

## Depo

https://github.com/bulutselte3-bot/site-yonetim-erp.git
