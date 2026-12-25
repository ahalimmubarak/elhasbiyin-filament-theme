# El-Hasbiyin Filament Theme (`elhasbiyin/filament-theme`)

Paket desain sistem resmi **Filament v5** untuk seluruh panel admin di lingkungan **Institut Islam El-Hasbiyin Muaro Jambi** (`info`, `pmb`, `siakad`, `ppid`, `lppm`, dll.).

## Fitur Termasuk
- Warna utama brand **El-Hasbiyin (`#0b5e3f`, hover `#084730`)** dengan teks tombol putih kontras tinggi.
- Penyeragaman 100% ikon bawaan Filament menggunakan **Bootstrap Icons (`bi-*`)**.
- Halaman Login **Split-Screen full `100vh`** dengan foto gedung kampus, overlay gradien `#0b5e3f`, logo tunggal di desktop, dan link mobile.
- Logo otomatis menjadi putih kontras tinggi di **Dark Mode**.
- Sidebar desktop dapat diciutkan (`sidebarCollapsibleOnDesktop`), fitur **Edit Profil & Ganti Password** (`profile()`), dan tombol **Lihat Situs** di samping kiri akun.

---

## Cara Memakai di Proyek Lain (mis. `pmb.elhasbiyin.ac.id`)

### 1. Tambahkan di `composer.json` proyek PMB
Jika paket ini sudah di-push ke repo GitHub terpisah (mis. `ahalimmubarak/elhasbiyin-filament-theme`), tambahkan di `composer.json`:
```json
"repositories": [
    {
        "type": "vcs",
        "url": "https://github.com/ahalimmubarak/elhasbiyin-filament-theme.git"
    }
],
"require": {
    "elhasbiyin/filament-theme": "dev-main"
}
```
*(Atau untuk lokal Laragon, gunakan `"type": "path", "url": "../elhasbiyin-info/backend/packages/elhasbiyin-filament-theme"`.)*

Lalu jalankan:
```bash
composer update elhasbiyin/filament-theme
php artisan vendor:publish --tag=elhasbiyin-theme-assets
php artisan icons:cache
```

### 2. Daftarkan Plugin di `AdminPanelProvider.php`
```php
use Elhasbiyin\FilamentTheme\ElhasbiyinThemePlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        ->default()
        ->id('admin')
        ->path('portal-pmb')
        ->plugin(
            ElhasbiyinThemePlugin::make()
                ->brandName('PMB El-Hasbiyin')
                ->loginSubheading('Masuk ke panel pengelolaan Penerimaan Mahasiswa Baru.')
                ->heroBadge('Penerimaan Mahasiswa Baru')
                ->heroTitle('Sistem PMB Institut Islam El-Hasbiyin')
                ->heroDescription('Kelola pendaftaran calon mahasiswa baru, verifikasi berkas, jadwal seleksi, dan pengumuman kelulusan.')
                ->siteUrl('https://pmb.elhasbiyin.ac.id', 'Lihat Situs PMB')
                ->footerLinks([
                    'El-Hasbiyin' => 'https://elhasbiyin.ac.id/',
                    'Portal PMB' => 'https://pmb.elhasbiyin.ac.id/',
                    'Arsip Berita' => 'https://info.elhasbiyin.ac.id/',
                ])
        )
        // ... discoverResources, discoverPages, middleware, dll.
}
```
