# Website Resmi Kelas — PHP Native

website kelas full PHP native (tanpat framework), siap upload ke shared hosting/cPanel.

## Teknologi
- PHP 8.x native, PDO MySQL
- Bootstrap 5 + Font Awesome (via CDN)
- Tanpa Node.js/NPM/Composer/build process apa pun

## Struktur Folder
```
/admin          -> Dashboard & panel admin (login, CRUD, pengaturan)
/assets         -> CSS & JS publik
/config         -> config.php (edit kredensial database & domain di sini)
/includes       -> Fungsi inti (db, security, helper)
/routes         -> Front controller router + controller per halaman
/views          -> Template halaman publik
/uploads        -> Folder upload (foto siswa, album, logo, dst)
/storage/logs   -> Log error aplikasi
database.sql    -> Struktur database untuk diimport
.htaccess       -> URL rewrite + header keamanan
```

## Cara Instalasi di cPanel

1. **Upload File**
   - Extract file zip ini, upload seluruh isinya ke `public_html` (atau subfolder domain Anda) via File Manager / FTP.

2. **Buat Database**
   - Di cPanel, buka **MySQL Databases**, buat database baru dan user, lalu hubungkan user ke database dengan hak akses penuh (ALL PRIVILEGES).

3. **Import Database**
   - Buka **phpMyAdmin**, pilih database yang baru dibuat, lalu import file `database.sql`.

4. **Edit Konfigurasi**
   - Buka `config/config.php`, isi:
     - `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` sesuai data database Anda.
     - `BASE_URL` dengan alamat domain Anda (tanpa tanda `/` di akhir), contoh: `https://kelaskita.sch.id`
     - `APP_SECRET` dengan string acak yang panjang dan unik (untuk keamanan session/CSRF).

5. **Atur Permission Folder Upload**
   - Pastikan folder `/uploads` dan `/storage/logs` dapat ditulis oleh server (biasanya permission `755` sudah cukup di cPanel).

6. **Login Admin**
   - Buka `https://domain-anda.com/admin/login.php`
   - Login pertama kali otomatis membuat akun default:
     - **Username:** `admin`
     - **Password:** `admin123`
   - **Segera ganti password ini** setelah login pertama melalui menu **Profil Admin**.

7. **Website Siap Digunakan**
   - Halaman publik dapat langsung diakses di `https://domain-anda.com/`
   - Semua konten (siswa, struktur, album, tentang, kontak, pengaturan) dapat diatur melalui dashboard admin.

## Catatan Keamanan
- Password admin di-hash otomatis oleh PHP di server Anda sendiri (bukan hash statis), jadi selalu kompatibel dengan versi PHP hosting Anda.
- Upload file divalidasi ketat (ekstensi, MIME asli, isi gambar) dan di-rename acak untuk mencegah shell upload.
- Folder `/uploads` diblokir dari eksekusi PHP melalui `.htaccess` khusus di dalamnya.
- Login dilindungi captcha matematika, rate limiting per-IP, dan penguncian akun sementara setelah 5 kali percobaan gagal.
- Semua form dilindungi CSRF token dan seluruh query database menggunakan PDO prepared statement.

## Sitemap & SEO
- Sitemap otomatis: `/sitemap.xml`
- Robots: `/robots.txt`
- Semua meta tag (title, description, keyword, OG, Twitter Card, GA, GSC, FB Pixel) dapat diatur melalui menu **SEO** di admin.

## Backup Database
- Menu **Backup Database** (khusus superadmin) menghasilkan file `.sql` lengkap tanpa memerlukan akses shell/mysqldump — cocok untuk shared hosting.

## Pengembangan Lebih Lanjut
Kode mengikuti pola MVC sederhana:
- `routes/controllers/*.php` — logika & query data (Controller)
- `views/*.php` — tampilan (View)
- `includes/*.php` — fungsi bersama (Model/Helper)

Untuk menambah halaman publik baru, tambahkan `case` baru di `routes/routes.php`, buat file controller di `routes/controllers/`, dan view di `views/`.
