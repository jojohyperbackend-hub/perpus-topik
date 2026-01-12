# 📚 Perpus Topik Populer

Aplikasi **PHP Native** sederhana untuk perpustakaan sekolah.

Sistem ini **tidak menyimpan siapa membaca apa**, melainkan hanya mencatat **topik yang sering dicari pengunjung** agar penjaga perpustakaan bisa memberikan rekomendasi buku secara manual.

---

## 🎯 Tujuan Aplikasi

- Mengetahui **minat bacaan pengunjung** perpustakaan
- Menjaga **privasi pengunjung** (tanpa tracking personal)
- Memberikan **papan topik populer** untuk penjaga perpustakaan
- Alternatif project sekolah yang **bukan CRUD biasa**

---

## 👥 Role Pengguna

### 1. Pengunjung
- Login dengan **username & password bebas**
- Menginput / memilih topik yang sedang dicari
- Tidak ada data personal yang disimpan

### 2. Penjaga Perpustakaan
- Login dengan akun khusus
- Melihat daftar topik populer
- Reset data topik setiap bulan

**Akun Penjaga (default):**
```
Username: ahsralib
Password: assole
```

---

## ⚙️ Cara Kerja Sistem

### Alur Singkat

1. User membuka aplikasi
2. Login
3. Sistem mendeteksi role
4. Pengunjung:
   - Submit topik
   - Sistem menambah jumlah pencarian topik
5. Penjaga:
   - Melihat daftar topik populer
   - Menggunakan data untuk rekomendasi buku manual
   - Reset data bulanan jika diperlukan

---

## 🗂️ Struktur Folder

```
perpus-topik/
│
├── .env
├── index.php
│
├── config/
│   └── config.php
│
├── auth/
│   └── login.php
│
├── visitor/
│   └── submit.php
│
├── admin/
│   └── dashboard.php
│
├── reset/
│   └── reset.php
```

---

## 🛢️ Cara Membuat Database (Query MySQL)

> Jalankan langsung di **phpMyAdmin → Tab SQL**

```sql
CREATE DATABASE IF NOT EXISTS perpus_topik;
USE perpus_topik;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    password VARCHAR(100) NOT NULL,
    role ENUM('pengunjung','penjaga') NOT NULL
);

CREATE TABLE topics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    topic VARCHAR(255) NOT NULL UNIQUE,
    count INT NOT NULL DEFAULT 1,
    last_searched DATETIME NOT NULL
);
```

---

## 🔐 Konfigurasi `.env`

Contoh isi file `.env`:

```
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=perpus_topik

ADMIN_USERNAME=ahsralib
ADMIN_PASSWORD=assole
```

---

## 🚀 Cara Menjalankan Project

1. Pastikan **Apache & MySQL aktif** (XAMPP / Laragon)
2. Letakkan folder project di:
   - `htdocs` (XAMPP)
3. Buka browser:
```
http://localhost/perpus-topik
```

---

## 🧬 Cara Clone Project (Git)

```bash
git clone https://github.com/jojohyperbackend-hub/perpus-topik.git
cd perpus-topik
```

> Setelah clone:
> - Buat file `.env`
> - Jalankan query database
> - Akses lewat browser

---

## 📝 Catatan Penting

- PHP Native (tanpa framework)
- Password **tidak di-hash** (untuk project sekolah / lokal)
- Tidak menyimpan histori user
- Fokus pada **konsep & pemanfaatan data**

---

## 📌 Kesimpulan

Aplikasi ini dirancang untuk membantu perpustakaan sekolah memahami minat bacaan pengunjung **tanpa melanggar privasi**, sekaligus menjadi contoh project sederhana dengan konsep yang kuat.

