# El-Hasbiyin Filament Theme (`elhasbiyin/filament-theme`)

Paket desain sistem resmi **Filament v5** untuk seluruh panel admin di lingkungan **Institut Islam El-Hasbiyin Muaro Jambi** (`info`, `pmb`, `siakad`, `ppid`, `lppm`, dll.).

## Fitur Termasuk
- Warna utama brand **El-Hasbiyin (`#0b5e3f`, hover `#084730`)** dengan teks dan ikon tombol putih kontras tinggi.
- Penyeragaman 100% ikon bawaan Filament menggunakan **Bootstrap Icons (`bi-*`)**.
- Halaman Login **Split-Screen full `100vh`** dengan foto gedung kampus, overlay gradien `#0b5e3f` (`72% → 88%`), logo tunggal di desktop, dan link mobile otomatis.
- Logo otomatis menjadi putih kontras tinggi di **Dark Mode**.
- Sidebar desktop dapat diciutkan (`sidebarCollapsibleOnDesktop`), fitur **Edit Profil & Ganti Password** (`profile()`), dan tombol **Lihat Situs** di samping kiri akun.

---

## Instalasi di Proyek Laravel + Filament v5

### 1. Tambahkan di `composer.json`
```json
"repositories": [
    {
        "type": "vcs",
        "url": "https://github.com/ahalimmubarak/elhasbiyin-filament-theme.git"
    }
],
"require": {
    "elhasbiyin/filament-theme": "^1.0"
}
```

### 2. Instal Paket & Publish Aset
```bash
composer update elhasbiyin/filament-theme
php artisan vendor:publish --tag=elhasbiyin-theme-assets --force
php artisan icons:cache
```
Aset tema (logo default, favicon, dan background kampus) akan disalin ke `public/vendor/elhasbiyin-theme/` sehingga tidak bentrok dengan folder `public/images/` milik proyek.

### 3. Daftarkan Plugin di `AdminPanelProvider.php`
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

---

## Daftar Opsi Konfigurasi (`ElhasbiyinThemePlugin`)

| Method | Default | Keterangan |
| :--- | :--- | :--- |
| `brandName(string)` | `'CMS Portal El-Hasbiyin'` | Nama panel admin & title halaman login |
| `logoPath(string\|Closure\|null)` | `'vendor/elhasbiyin-theme/logo-elhasbiyin.png'` | Logo default bersama semua portal (mendukung path relatif `public/`, URL absolut, atau Closure dinamis; fallback otomatis ke `images/logo-info-elhasbiyin.png` jika aset belum dipublish ulang) |
| `faviconPath(string\|Closure\|null)` | `'vendor/elhasbiyin-theme/favicon.png'` | Favicon default seluruh portal (mendukung path relatif `public/`, URL absolut, atau Closure dinamis; fallback otomatis ke `images/favicon.png` jika aset belum dipublish ulang) |
| `loginRouteSlug(string)` | `'masuk'` | Slug URL login (mis. `/portal-pmb/masuk`) |
| `loginHeading(string)` | `'Selamat Datang'` | Judul di atas form login |
| `loginSubheading(string)` | `'Masuk ke panel pengelolaan sistem kampus.'` | Subjudul form login |
| `heroBadge(string)` | `'Institut Islam El-Hasbiyin Muaro Jambi'` | Badge kecil di panel kiri login |
| `heroTitle(string)` | `'Sistem Manajemen Konten Institut Islam El-Hasbiyin'` | Judul besar panel kiri login |
| `heroDescription(string)` | *(deskripsi singkat portal)* | Paragraf deskripsi panel kiri login |
| `loginBackgroundUrl(string\|Closure\|null)` | `asset('vendor/elhasbiyin-theme/campus-bg.jpg')` | URL/path gambar latar panel kiri (mendukung path relatif, URL absolut, atau Closure dinamis dari DB) |
| `siteUrl(string\|Closure\|null, string $label)` | `null` | Tombol **Lihat Situs** di samping kiri menu akun |
| `footerLinks(array)` | `['El-Hasbiyin' => ..., 'Arsip Berita' => ...]` | Daftar link di footer panel kiri & mobile login |
| `profile(bool)` | `true` | Aktifkan menu Edit Profil & Ganti Password |

---

## Cara Merilis & Memperbarui Tema ke Semua Proyek

### 1. Saat ada perubahan di repo `elhasbiyin-filament-theme`
```bash
git add -A
git commit -m "style: perbarui tampilan tema"
git tag v1.0.1   # atau v1.1.0 untuk fitur baru
git push origin main --tags
```

### 2. Memperbarui proyek yang memakai tema (`info`, `pmb`, dll.)
```bash
composer update elhasbiyin/filament-theme
php artisan vendor:publish --tag=elhasbiyin-theme-assets --force
php artisan optimize:clear
php artisan icons:cache
```
Lalu commit `composer.lock` dan push ke `main` agar Coolify otomatis redeploy dengan versi tema terbaru.
