# Developer & API Documentation Notes

Dokumen ini berisi panduan teknis mengenai struktur aplikasi, pengelolaan Role & Permission (Spatie), serta dokumentasi API menggunakan Scribe. File ini dirancang sebagai tempat mencatat informasi penting agar bisa dibaca di kemudian hari.

---

## 1. Tentang Aplikasi (Overview)
Aplikasi ini adalah sistem manajemen kehadiran (*Employee Attendance System*) yang dibangun dengan **Laravel**. 
Aplikasi ini mendukung:
* Autentikasi berbasis session untuk Web dan **Laravel Sanctum (Token-based)** untuk API Mobile.
* Pembatasan wilayah check-in (*Geofencing*) berdasarkan koordinat GPS kantor (WFO) serta fleksibilitas untuk WFH dan WFA.
* Manajemen Karyawan, Kontrak Kerja (WFO, WFH, WFA), Peran (*Roles*), dan Pengaturan Radius Kantor.

---

## 2. Pengelolaan Role & Permission (Spatie)
Aplikasi ini menggunakan package `spatie/laravel-permission`. Seluruh definisi peran dan hak akses dikonfigurasi melalui seeder.

### Peran yang Tersedia (Roles)
1. **employee**: Hak akses terbatas untuk mencatat absensi pribadi dan melihat log pribadi.
2. **manager**: Mengelola data karyawan dan mengawasi absensi tim.
3. **admin**: Memiliki semua akses manajemen kecuali beberapa konfigurasi sensitif super-admin.
4. **super-admin**: Hak akses penuh tanpa batas.

### Cara Menambahkan Halaman Baru dengan Hak Akses (Langkah-Langkah)
Jika di kemudian hari Anda ingin membuat halaman baru, ikuti langkah berikut:
1. **Daftarkan Permission Baru** di [RoleAndPermissionSeeder.php](file:///e:/Kerja/ahmadilm/portfolio/program/laravel-herd/employee-apps/database/seeders/RoleAndPermissionSeeder.php):
   Tambahkan nama permission (misal: `view-reports`) ke array `$permissions` dan hubungkan ke role terkait (misal: `$adminRole`).
2. **Jalankan Seeder & Reset Cache**:
   ```bash
   php artisan db:seed --class=RoleAndPermissionSeeder
   php artisan permission:cache-reset
   ```
3. **Lindungi Route**:
   Di [routes/web.php](file:///e:/Kerja/ahmadilm/portfolio/program/laravel-herd/employee-apps/routes/web.php) atau [routes/api.php](file:///e:/Kerja/ahmadilm/portfolio/program/laravel-herd/employee-apps/routes/api.php), pasang middleware `permission:nama-permission`:
   ```php
   Route::get('/halaman-baru', [NewController::class, 'index'])
       ->middleware('permission:view-reports');
   ```
4. **Gunakan Direktif Blade**:
   Sembunyikan menu/tombol di tampilan menggunakan `@can`:
   ```blade
   @can('view-reports')
       <a href="/halaman-baru">Menu Baru</a>
   @endcan
   ```
5. **Buat Pengujian (Test)**:
   Buat feature test untuk memvalidasi bahwa akses berhasil bagi user ber-permission dan diblokir (403) bagi yang tidak memiliki permission.

---

## 3. Dokumentasi API (Knuckles Scribe)
Aplikasi menggunakan **Scribe** untuk men-generate dokumentasi API secara otomatis dari route dan komentar controller.

### Akses Dokumentasi
Dokumentasi API disajikan secara dinamis di URL:
* **URL Lokal**: `http://[your-herd-domain].test/docs` (Di-render dari Blade view Scribe).

### Cara Kerja Scribe
Scribe membaca route yang diawali dengan `api/` lalu membaca **blok komentar (PHPDoc)** di atas method controller untuk menghasilkan teks dokumentasi, parameter, dan contoh response JSON.

### Perintah Penting (Commands)
Scribe **tidak** memperbarui dokumentasi secara otomatis saat Anda menulis kode baru. Anda wajib menjalankan perintah berikut di terminal setiap kali mengubah/menambah API:
```bash
php artisan scribe:generate
```

### Format Penulisan Komentar Controller untuk Scribe
Tulis komentar block tepat di atas method controller Anda:
```php
    /**
     * Judul Endpoint Singkat (Contoh: Login Pengguna)
     *
     * Penjelasan lebih detail mengenai kegunaan API ini untuk melakukan
     * autentikasi dan mendapatkan token.
     *
     * @group Authentication           <-- Nama kategori di menu navigasi docs
     * @unauthenticated                <-- Tandakan jika tidak butuh token/bebas diakses
     *
     * @bodyParam email string required Email user. Example: admin@employee.com
     * @bodyParam password string required Password user. Example: password
     */
    public function login(Request $request) { ... }
```

---

## 4. Penggunaan & Pembuatan Livewire (v4)
Aplikasi ini mendukung **Livewire v4** untuk membangun antarmuka web interaktif secara dinamis tanpa page reload.

### Opsi Pembuatan Komponen
Terdapat beberapa format komponen yang didukung:

#### Opsi A: Single-File Component (SFC) - *Default & Direkomendasikan*
Mempunyai ikon `⚡` otomatis di depan nama file, menyatukan class PHP dan view HTML di satu file.
* **Perintah**:
  ```bash
  php artisan make:livewire nama-komponen
  ```
* **Lokasi file**: `resources/views/components/⚡nama-komponen.blade.php`

#### Opsi B: Class-based Component - *Tradisional / Terpisah*
Format yang memisahkan class logic PHP dan template HTML di folder terpisah tanpa ada ikon `⚡`.
* **Perintah**:
  ```bash
  php artisan make:livewire NamaKomponen --class
  ```
* **Lokasi file**:
  * Class PHP: `app/Livewire/NamaKomponen.php`
  * View Blade: `resources/views/livewire/nama-komponen.blade.php`

#### Opsi C: Multi-File Component (MFC)
Memisahkan PHP dan HTML tapi tetap berada dalam folder komponen yang sama di bawah folder components.
* **Perintah**:
  ```bash
  php artisan make:livewire nama-komponen --mfc
  ```
* **Lokasi file**:
  * Class PHP: `resources/views/components/⚡nama-komponen/nama-komponen.php`
  * View Blade: `resources/views/components/⚡nama-komponen/nama-komponen.blade.php`

### Cara Memanggil Komponen Livewire di View Lain
Semua opsi di atas dipanggil menggunakan nama komponen standar tanpa menyertakan ikon `⚡`:
```html
<livewire:nama-komponen />
```

### Catatan Penting untuk Pengembangan:
* **Hindari double-load AlpineJS**: Jangan memuat CDN AlpineJS secara terpisah di file layout (`layouts/app.blade.php` atau `guest.blade.php`) karena Livewire v4 sudah membundel dan mengaktifkan AlpineJS secara default.
* **Integrasi dengan Leaflet Map / DOM Third Party**: Gunakan direktif `wire:ignore` pada elemen pembungkus (seperti div peta Leaflet) agar Livewire tidak merusak rendering JavaScript pihak ketiga saat terjadi pembaruan DOM secara reaktif.
* **Passing $wire ke AlpineJS**: Jika menggunakan AlpineJS `x-data` di dalam component, oper parameter `$wire` ke dalam fungsi agar script eksternal bisa memanggil fungsi Livewire (misal: `x-data="attendancePanel($wire)"`).

---

## 5. Catatan Masa Depan (Developer Log)
*(Gunakan bagian ini untuk mencatat perubahan arsitektur penting, penemuan bug, atau keputusan desain di kemudian hari)*

* **11 Juni 2026**: Mengubah permission endpoint API `/api/v1/attendance/logs` dari `manage-attendance` menjadi `view-attendance` agar karyawan biasa (`employee`) dapat melihat riwayat absensi pribadinya sendiri via API Mobile.
* **11 Juni 2026**: Menginstal Livewire v4 dan merestrukturisasi form check-in/check-out absensi di web agar berjalan reaktif menggunakan format Single-File Component (SFC) `⚡attendance-panel`. Menyederhanakan layout dengan menghapus duplicate CDN AlpineJS v2.8.2.
* **11 Juni 2026**: Menambahkan direktif `@livewireStyles` dan `@livewireScripts` di berkas layout utama (`app.blade.php` dan `guest.blade.php`). Hal ini penting agar Livewire memuat AlpineJS secara global di setiap halaman (termasuk halaman tanpa komponen Livewire), sehingga fitur dark mode dan UI states lainnya tetap berjalan normal di seluruh aplikasi.
