# PANDUAN LENGKAP - LOGIN SYSTEM DENGAN XAMPP

## DAFTAR ISI
1. Persiapan XAMPP
2. Setup Database
3. Setup File PHP
4. Cara Menjalankan
5. Troubleshooting

---

## 1. PERSIAPAN XAMPP

### Langkah 1.1: Start XAMPP
- Buka **XAMPP Control Panel**
- Klik tombol **Start** pada **Apache**
- Klik tombol **Start** pada **MySQL**
- Tunggu hingga keduanya berwarna hijau/running
- Jika ada error port sudah digunakan, stop aplikasi lain yang pakai port 80 atau 3306

### Langkah 1.2: Test XAMPP
- Buka browser
- Ketik: http://localhost
- Jika muncul halaman XAMPP Dashboard = berhasil ✅

---

## 2. SETUP DATABASE

### Langkah 2.1: Buka phpMyAdmin
- Buka browser
- Ketik: http://localhost/phpmyadmin
- Klik tab **SQL** di menu atas

### Langkah 2.2: Buat Database & Tabel
Copy-paste SQL berikut ke kolom SQL, lalu klik **Go**:

```sql
CREATE DATABASE IF NOT EXISTS login_system;
USE login_system;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    is_active TINYINT(1) DEFAULT 1,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Langkah 2.3: Verifikasi
- Klik database **login_system** di sidebar kiri
- Pastikan ada tabel **users**
- Klik tabel users, pastikan ada kolom: id, username, email, password, dll

---

## 3. SETUP FILE PHP

### Langkah 3.1: Buat Folder Project
- Buka: C:\xampp\htdocs\
- Buat folder baru bernama: **login_system**
- Path lengkap: C:\xampp\htdocs\login_system\

### Langkah 3.2: Buat File-File PHP
Buat 5 file berikut di dalam folder login_system:

**PENTING:** Pastikan extensi file .php BUKAN .txt
Cara cek: View > Show > File name extensions (di Windows Explorer)

---

#### FILE 1: config.php
Buat file baru: config.php
Copy code ini:

```php
<?php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'login_system');

$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if($conn === false){
    die("ERROR: Tidak bisa connect ke database. " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>
```

**CATATAN:** 
- DB_PASSWORD kosong karena XAMPP default tidak pakai password
- Jika MySQL Anda pakai password, ganti '' dengan password Anda

---

#### FILE 2: login.php
Copy dari artifact "login.php - Halaman Login" di atas

---

#### FILE 3: register.php
Copy dari artifact "register.php - Halaman Pendaftaran" di atas

---

#### FILE 4: dashboard.php
Copy dari artifact "dashboard.php - Dashboard Setelah Login" di atas

---

#### FILE 5: logout.php
Copy dari artifact "logout.php - Logout Handler" di atas

---

### Langkah 3.3: Verifikasi File
Pastikan struktur folder seperti ini:

```
C:\xampp\htdocs\login_system\
├── config.php
├── login.php
├── register.php
├── dashboard.php
└── logout.php
```

---

## 4. CARA MENJALANKAN

### Langkah 4.1: Daftar User Baru (WAJIB DILAKUKAN PERTAMA KALI)
1. Buka browser
2. Ketik: http://localhost/login_system/register.php
3. Isi form pendaftaran:
   - Username: (bebas, contoh: usertest)
   - Email: (contoh: test@email.com)
   - Nama Lengkap: (contoh: User Test)
   - Password: (minimal 6 karakter)
   - Konfirmasi Password: (sama dengan password)
4. Klik tombol **Daftar**
5. Jika berhasil, otomatis redirect ke halaman login

### Langkah 4.2: Login
1. Di halaman login, masukkan:
   - Username: (yang tadi didaftarkan)
   - Password: (yang tadi didaftarkan)
2. Klik tombol **Login**
3. Jika berhasil, masuk ke halaman Dashboard
4. Untuk logout, klik tombol **Logout** di navbar

### Langkah 4.3: Akses Langsung
Setelah setup, Anda bisa akses:
- Login: http://localhost/login_system/login.php
- Register: http://localhost/login_system/register.php
- Dashboard: http://localhost/login_system/dashboard.php (hanya jika sudah login)

---

## 5. TROUBLESHOOTING

### Error: "Not Found - The requested URL was not found"
**Penyebab:**
- File tidak ada di folder yang benar
- Salah ketik URL
- Apache belum start

**Solusi:**
1. Pastikan file ada di: C:\xampp\htdocs\login_system\
2. Cek nama file, harus login.php bukan login.php.txt
3. Pastikan Apache di XAMPP sudah Start (hijau)
4. Coba akses: http://localhost/ dulu untuk test Apache

---

### Error: "Cannot connect to database"
**Penyebab:**
- MySQL belum start
- Nama database salah
- Password database salah

**Solusi:**
1. Pastikan MySQL di XAMPP sudah Start (hijau)
2. Buka phpMyAdmin, pastikan database login_system ada
3. Cek config.php:
   - DB_NAME harus 'login_system'
   - DB_PASSWORD harus '' (kosong) untuk XAMPP default

---

### Error: "Username atau password salah"
**Penyebab:**
- Belum daftar user
- Username/password salah
- User tidak aktif (is_active = 0)

**Solusi:**
1. JANGAN pakai user admin dari SQL awal
2. Daftar user baru lewat register.php
3. Pastikan is_active = 1 di database

---

### Password di database terlihat acak/random
**INI NORMAL! BUKAN ERROR!**

Password HARUS di-hash (acak) untuk keamanan:
- Password asli: password123
- Di database: $2y$10$abc...xyz (hash)

Sistem otomatis mencocokkan hash saat login.
JANGAN simpan password dalam bentuk asli di database!

---

### File .php tidak bisa dibuka (muncul code PHP)
**Penyebab:**
- Apache tidak jalan
- File tidak di folder htdocs

**Solusi:**
1. Pastikan Apache Start di XAMPP
2. File HARUS di C:\xampp\htdocs\login_system\
3. Akses lewat http://localhost/... BUKAN file:///C:/...

---

## CATATAN PENTING

### Keamanan Password
- Password di database HARUS dalam bentuk hash (acak)
- Jangan pernah simpan password asli di database
- Hash password bersifat one-way (tidak bisa dikembalikan)
- Sistem pakai password_verify() untuk cek kecocokan

### Session Management
- Session dimulai saat login berhasil
- Session berisi: user_id, username, full_name
- Session dihapus saat logout
- Dashboard hanya bisa diakses jika sudah login

### File yang Perlu Ada
Minimal 5 file:
1. config.php - koneksi database
2. login.php - halaman login
3. register.php - halaman daftar
4. dashboard.php - halaman setelah login
5. logout.php - proses logout

---

## TIPS PENGGUNAAN

1. Selalu daftar user baru lewat register.php
2. Jangan edit password langsung di database
3. Gunakan password minimal 6 karakter
4. Logout sebelum tutup browser
5. Backup database secara berkala

---

## KONTAK & BANTUAN

Jika masih ada error:
1. Screenshot error message
2. Cek error log di: C:\xampp\apache\logs\error.log
3. Cek PHP error di browser (aktifkan display_errors)

---

SELAMAT MENGGUNAKAN! 🎉

Dibuat: 2025
Version: 1.0
