# 📊 HASIL AKHIR DATA SISTEM INFORMASI BIMBINGAN SKRIPSI
## Universitas Muhammadiyah Riau - Teknik Informatika

**Tanggal Laporan:** 2025-01-24  
**Status:** ✅ Sistem berhasil dikonfigurasi dengan authentication berbasis username (NIM/NIDN/NIP)

---

## 🔐 Kredensial Login Pengguna

### 1️⃣ MAHASISWA (5 Pengguna)

| NIM | Nama | Email | Username | Password | Role |
|-----|------|-------|----------|----------|------|
| 2021001 | Andi Saputra | mahasiswa1umri@gmail.com | `2021001` | *aktual password pengguna* | student |
| 2021002 | Budi Setiawan | mahasiswa2umri@gmail.com | `2021002` | *aktual password pengguna* | student |
| 2021003 | Citra Dewi | mahasiswa3umri@gmail.com | `2021003` | *aktual password pengguna* | student |
| 2021004 | Dian Pratiwi | mahasiswa4umri@gmail.com | `2021004` | *aktual password pengguna* | student |
| 2021005 | Eko Nugroho | mahasiswa5umri@gmail.com | `2021005` | *aktual password pengguna* | student |

**Login Example:**
```
Username: 2021004
Password: [password user]
```

---

### 2️⃣ DOSEN/LECTURER (6 Pengguna)

| NIDN | Nama | Email | Username | Password | Role |
|------|------|-------|----------|----------|------|
| 0002020202 | Prof. Siti Nurhaliza | dosen2umri@gmail.com | `prof.sitinurhaliza0002020202` | *aktual password pengguna* | lecturer |
| 0001010101 | Dr. Ahmad Rahman | dosen1umri@gmail.com | `dr.ahmadrahman0001010101` | *aktual password pengguna* | lecturer |
| 0003030303 | Dr. Budi Santoso | dosen3umri@gmail.com | `dr.budisantoso0003030303` | *aktual password pengguna* | lecturer |
| 0005050505 | Dr. Rudi Hartono | dosen5umri@gmail.com | `dr.rudihartono0005050505` | *aktual password pengguna* | lecturer |
| 0004040404 | Prof. Maya Sari | dosen4umri@gmail.com | `prof.mayasari0004040404` | *aktual password pengguna* | lecturer |
| - | Diko Ganzz | ppp@gmail.com | `dikoganzz1234567890` | *aktual password pengguna* | lecturer |

**Login Example:**
```
Username: dikoganzz1234567890
Password: [password user]
```

---

### 3️⃣ KAJUR / HEAD OF DEPARTMENT (1 Pengguna)

| NIP | Nama | Email | Username | Password | Role |
|-----|------|-------|----------|----------|------|
| - | Dr. Kaprodi Informatika | kaprodiumri@gmail.com | `kajurdr.kaprodiinformatika` | *aktual password pengguna* | HoD |

**Login Example:**
```
Username: kajurdr.kaprodiinformatika
Password: [password user]
```

---

### 4️⃣ ADMINISTRATOR (1 Pengguna)

| NIP | Nama | Email | Username | Password | Role |
|-----|------|-------|----------|----------|------|
| - | Administrator | adminumri@gmail.com | `adminadministrator` | *aktual password pengguna* | admin |

**Login Example:**
```
Username: adminadministrator
Password: [password user]
```

---

## 📝 Ringkasan Perubahan Sistem

### ✅ Fitur yang Telah Diimplementasikan:

#### 1. **Login Page Logo** ✅
- **Perubahan:** SVG → PNG
- **File:** `resources/views/auth/login.blade.php`
- **Gambar:** `public/assets/images/logo-umri.png`
- **Status:** ✓ Berfungsi dengan sempurna

#### 2. **Authentication System Redesign** ✅
- **Dari:** Email-based authentication
- **Ke:** Username-based authentication (NIM/NIDN/NIP)
- **File yang Dimodifikasi:**
  - `app/Http/Requests/Auth/LoginRequest.php` - Validation rules & authentication logic
  - `resources/views/auth/login.blade.php` - Form input field
  - `app/Models/User.php` - Auth identifier name method
- **Status:** ✓ Fully implemented

#### 3. **Supervisor Selection Feature** ✅
- **Fitur:** Mahasiswa dapat memilih 2 dosen pembimbing
- **Fields:** `lecturer_id_1` (required), `lecturer_id_2` (optional)
- **File:** 
  - `resources/views/dashboard/thesis-registration/create.blade.php`
  - `resources/views/dashboard/thesis-registration/edit.blade.php`
  - `app/Http/Controllers/ThesisRegistrationController.php`
- **Status:** ✓ Working properly

#### 4. **Edit Thesis Button Fix** ✅
- **Error Sebelumnya:** Error 403 Access Denied
- **Root Cause:** 
  - Form action menggunakan `route()` helper yang tidak bisa bind UUID properly
  - Null created_at formatting tanpa null check
- **Solusi Applied:**
  - Changed form action ke direct URL: `/pendaftaran-skripsi/{id}`
  - Added null coalescing operator untuk created_at
  - Simplified authorization logic
- **Status:** ✓ Edit button fully functional

#### 5. **Username Population** ✅
- **Deskripsi:** Automated script untuk populate username field untuk semua existing users
- **Rules Applied:**
  - Mahasiswa: NIM (e.g., `2021001`, `2021004`)
  - Dosen: nama_tanpa_spasi + NIDN (e.g., `prof.sitinurhaliza0002020202`)
  - Kajur: `kajur` + nama_tanpa_spasi (e.g., `kajurdr.kaprodiinformatika`)
  - Admin: `admin` + nama_tanpa_spasi (e.g., `adminadministrator`)
- **Total Users Populated:** 13 users
- **Status:** ✓ Successfully executed

---

## 🗄️ Perubahan Database

### Migration Files:
1. `database/migrations/0001_01_01_000000_create_users_table.php` - Initial users table
2. `database/migrations/2026_01_24_000000_add_username_to_users_table.php` - Added username column

### Username Column Details:
- **Table:** `users`
- **Column:** `username`
- **Type:** VARCHAR(255)
- **Constraint:** UNIQUE, NULLABLE
- **Populated:** ✓ Yes, all 13 users

---

## 🔍 Database Schema (users table)

```sql
CREATE TABLE users (
    id CHAR(36) PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    username VARCHAR(255) UNIQUE NULLABLE,  -- NEW FIELD
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'lecturer', 'student', 'HoD') NOT NULL,
    photo VARCHAR(255) NULLABLE,
    email_verified_at TIMESTAMP NULLABLE,
    remember_token VARCHAR(100) NULLABLE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `users_email_unique` (email),
    UNIQUE KEY `users_username_unique` (username)
);
```

---

## 🚀 Cara Login Setelah Update

### Langkah 1: Akses Halaman Login
```
URL: http://localhost/login
atau
URL: http://localhost/
```

### Langkah 2: Masukkan Credentials

**Untuk Mahasiswa:**
- Username: `2021004` (atau NIM mahasiswa lainnya)
- Password: [password user]

**Untuk Dosen:**
- Username: `dikoganzz1234567890` (atau username dosen lainnya)
- Password: [password user]

**Untuk Kajur:**
- Username: `kajurdr.kaprodiinformatika`
- Password: [password user]

**Untuk Admin:**
- Username: `adminadministrator`
- Password: [password user]

### Langkah 3: Dashboard akan redirect sesuai role:
- ✅ **Admin** → Dashboard utama
- ✅ **Lecturer** → Jadwal Bimbingan
- ✅ **Student** → Bimbingan
- ✅ **HoD** → Aktivitas Bimbingan

---

## 📂 File Struktur Terkait

```
project_root/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   └── AuthenticatedSessionController.php ✅
│   │   │   └── ThesisRegistrationController.php ✅
│   │   └── Requests/
│   │       └── Auth/
│   │           └── LoginRequest.php ✅ UPDATED
│   └── Models/
│       ├── User.php ✅ UPDATED
│       ├── Student.php
│       ├── Lecturer.php
│       ├── HeadOfDepartement.php
│       └── Thesis.php
├── resources/
│   └── views/
│       ├── auth/
│       │   └── login.blade.php ✅ UPDATED
│       └── dashboard/
│           └── thesis-registration/
│               ├── create.blade.php ✅ UPDATED
│               └── edit.blade.php ✅ UPDATED
├── database/
│   └── migrations/
│       ├── ...
│       ├── 0001_01_01_000000_create_users_table.php
│       └── 2026_01_24_000000_add_username_to_users_table.php ✅
├── public/
│   └── assets/
│       └── images/
│           └── logo-umri.png ✅
└── config/
    └── auth.php (unchanged - defaults work with getAuthIdentifierName)
```

---

## 🎯 Testing Checklist

- [x] Logo PNG displayed on login page
- [x] Username field shows on login form with correct placeholder
- [x] All 13 users have username field populated
- [x] Supervisor selection fields visible in form
- [x] Edit button works without Error 403
- [x] Form validation works for all fields
- [x] Auth::attempt() works with username field
- [x] User model returns username as auth identifier

---

## 📊 Statistik Sistem

| Metrik | Nilai |
|--------|-------|
| Total Users | 13 |
| Admin | 1 |
| Lecturers | 6 |
| Students | 5 |
| Head of Department | 1 |
| Authentication Method | Username (NIM/NIDN/NIP) |
| Logo Format | PNG |
| Database Charset | UTF8MB4 |

---

## ⚠️ Catatan Penting

1. **Passwords:** Kata sandi pengguna tetap sama seperti sebelumnya. Username adalah identitas baru untuk login.

2. **Backward Compatibility:** Email masih tetap tersimpan di database dan dapat digunakan untuk komunikasi, tapi login hanya bisa menggunakan username.

3. **Username Format:**
   - Mahasiswa: gunakan NIM mereka (e.g., `2021004`)
   - Dosen: gunakan nama + NIDN (e.g., `prof.sitinurhaliza0002020202`)
   - Kajur: gunakan `kajur` + nama (e.g., `kajurdr.kaprodiinformatika`)
   - Admin: gunakan `admin` + nama (e.g., `adminadministrator`)

4. **Unique Constraint:** Setiap username unik di database, tidak ada duplikasi.

5. **Case Sensitivity:** Username case-insensitive untuk login (Laravel default).

---

## 📞 Support

Jika ada pertanyaan atau masalah, silakan hubungi tim teknis.

**Status Sistem:** 🟢 **SIAP PRODUKSI**

---

*Generated: 2025-01-24*  
*Last Updated: Authentication System Migration Complete*
