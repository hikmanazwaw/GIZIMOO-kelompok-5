# GIZIMOO

> **Teman sehat ibu & si kecil.** Pantau tumbuh kembang, lebih tenang setiap hari.

GIZIMOO adalah sistem informasi berbasis web untuk mendampingi kesehatan keluarga. Aplikasi ini menghubungkan ibu hamil, orang tua balita, kader Posyandu, dan bidan desa dalam satu tempat untuk mencatat status gizi, memantau tumbuh kembang, mengelola jadwal imunisasi, dan berkonsultasi.

## Daftar Isi

- [Business Value](#business-value)
- [Fitur Utama](#fitur-utama)
- [Teknologi](#teknologi)
- [Entity Relationship Diagram](#entity-relationship-diagram)
- [Panduan Instalasi Lokal](#panduan-instalasi-lokal)
- [Matriks Pembagian Tugas](#matriks-pembagian-tugas)

## Business Value

### 1. Pemantauan Kesehatan

Hasil pemeriksaan balita (berat badan, tinggi badan, lingkar kepala, status gizi) dan ibu hamil (berat badan, LiLA, tekanan darah, kadar Hb, pemberian TTD) tersimpan sebagai riwayat dan ditampilkan dalam grafik.

- **Bagi keluarga:** perkembangan ibu dan anak lebih mudah diikuti dari waktu ke waktu.
- **Bagi kader dan Posyandu:** pencatatan lebih rapi, data lebih cepat dicari, dan peserta yang perlu ditindaklanjuti lebih mudah dikenali.

### 2. Pengingat Imunisasi

Jadwal imunisasi balita dan ibu hamil dikelola dengan status pemberian dan riwayatnya, lalu ditampilkan di halaman Pengingat.

- **Bagi keluarga:** membantu mengurangi risiko jadwal imunisasi terlewat.
- **Bagi kader dan Posyandu:** memudahkan pemantauan imunisasi yang akan datang, terlewat, atau sudah diberikan.

> Pengingat saat ini ditampilkan di dalam aplikasi, belum dikirim otomatis melalui SMS, WhatsApp, atau email.

### 3. Konsultasi Bidan

Keluarga dapat memilih bidan, mengirim pesan, dan mengajukan jadwal konsultasi sesuai slot yang tersedia.

- **Bagi keluarga:** akses ke tenaga kesehatan lebih mudah tanpa selalu harus datang langsung.
- **Bagi bidan:** permintaan, percakapan, dan jadwal konsultasi terkelola dalam satu tempat.

> GIZIMOO adalah alat bantu pencatatan dan komunikasi, bukan pengganti pemeriksaan atau diagnosis tenaga kesehatan.

## Fitur Utama

- Manajemen profil balita dan ibu hamil
- Catatan gizi balita dan ibu hamil beserta grafik pemantauan
- Catatan, jadwal acuan, dan pengingat imunisasi
- Konsultasi bidan (online dan offline)
- Manajemen data bidan, Posyandu, dan pengguna
- Hak akses berdasarkan peran: `admin`, `kader`, `bidan`, dan `keluarga`

## Teknologi

| Komponen | Teknologi |
| --- | --- |
| Backend | PHP, Laravel 13 |
| Tampilan | Blade, Bootstrap 5 (CDN), Bootstrap Icons |
| Database | SQLite (bawaan) |
| Pengujian | PHPUnit |

## Entity Relationship Diagram

Diagram berikut menampilkan tabel utama aplikasi. Tabel bawaan Laravel (`sessions`, `cache`, `jobs`, dan sejenisnya) tidak disertakan.

```mermaid
erDiagram
    posyandus |o--o{ users : menaungi
    posyandus |o--o{ balitas : melayani
    posyandus |o--o{ ibu_hamils : melayani

    users ||--o{ balita_user : memiliki_akses
    balitas ||--o{ balita_user : diakses
    users ||--o{ ibu_hamil_user : memiliki_akses
    ibu_hamils ||--o{ ibu_hamil_user : diakses
    users |o--o| bidans : akun

    balitas ||--o{ growth_records : memiliki
    balitas ||--o{ immunizations : menerima
    immunization_types ||--o{ immunization_schedules : memiliki
    immunization_schedules |o--o{ immunizations : acuan

    ibu_hamils ||--o{ ibu_growth_records : memiliki
    ibu_hamils ||--o{ ibu_immunizations : menerima
    ibu_hamils ||--o{ maternal_tetanus_statuses : diskrining
    bidans |o--o{ maternal_tetanus_statuses : memverifikasi
    users ||--o{ maternal_tetanus_statuses : mencatat

    users |o--o{ consultations : mengajukan
    bidans ||--o{ consultations : menangani
    consultation_categories ||--o{ consultations : mengelompokkan
    balitas |o--o{ consultations : terkait
    ibu_hamils |o--o{ consultations : terkait
    consultations ||--o{ consultation_messages : berisi
    users |o--o{ consultation_messages : mengirim
    users |o--o{ consultation_messages : menerima
    bidans ||--o{ consultation_availability_slots : menyediakan
    consultations ||--o{ consultation_schedules : dijadwalkan
    consultation_availability_slots ||--o{ consultation_schedules : dipakai
    users |o--o{ consultation_availability_slots : membuat
    users |o--o{ consultation_schedules : meminta
    users |o--o{ consultation_schedules : merespons
    users ||--o{ notifications : mendapat

    posyandus {
        bigint id PK
        string name
        string code UK
        text address
    }
    users {
        bigint id PK
        bigint posyandu_id FK
        string name
        string email UK
        string role
    }
    balitas {
        bigint id PK
        bigint posyandu_id FK
        string nik_anak UK
        string nama_anak
        enum jenis_kelamin
        date tanggal_lahir
        string nama_ibu
        boolean is_public
    }
    ibu_hamils {
        bigint id PK
        bigint posyandu_id FK
        string nik_ibu UK
        string nama_ibu
        date tanggal_lahir
        date hpht
        date hpl
        enum status_kehamilan
        boolean is_public
    }
    balita_user {
        bigint balita_id PK, FK
        bigint user_id PK, FK
    }
    ibu_hamil_user {
        bigint ibu_hamil_id PK, FK
        bigint user_id PK, FK
    }
    growth_records {
        bigint id PK
        bigint balita_id FK
        date tanggal_pemeriksaan
        decimal berat_badan
        decimal tinggi_badan
        decimal lingkar_kepala
        enum status_gizi
    }
    ibu_growth_records {
        bigint id PK
        bigint ibu_hamil_id FK
        date tanggal_pemeriksaan
        decimal berat_badan
        decimal lingkar_lengan_atas
        string tekanan_darah
        decimal kadar_hb
        boolean pemberian_ttd
        enum status_gizi
    }
    immunizations {
        bigint id PK
        bigint balita_id FK
        bigint immunization_schedule_id FK
        string nama_imunisasi
        string dosis
        date tanggal_jadwal
        date tanggal_pemberian
        enum status
    }
    ibu_immunizations {
        bigint id PK
        bigint ibu_hamil_id FK
        string nama_imunisasi
        string dosis
        date tanggal_jadwal
        date tanggal_pemberian
        enum status
    }
    immunization_types {
        bigint id PK
        string code UK
        string name
        enum category
    }
    immunization_schedules {
        bigint id PK
        bigint immunization_type_id FK
        string dose
        int age_value
        enum age_unit
        string region
    }
    maternal_tetanus_statuses {
        bigint id PK
        bigint ibu_hamil_id FK
        bigint verified_bidan_id FK
        bigint recorded_by_user_id FK
        enum t_status
        date screened_at
    }
    bidans {
        bigint id PK
        bigint user_id FK
        string nama_bidan
        string nomor_str UK
        string tempat_praktik
        enum status_aktif
    }
    consultation_categories {
        bigint id PK
        string slug UK
        string name UK
    }
    consultations {
        bigint id PK
        bigint family_user_id FK
        bigint bidan_id FK
        bigint consultation_category_id FK
        bigint balita_id FK
        bigint ibu_hamil_id FK
        string topic
        string method
        string status
    }
    consultation_messages {
        bigint id PK
        bigint consultation_id FK
        bigint sender_user_id FK
        bigint recipient_user_id FK
        text body
        datetime read_at
    }
    consultation_availability_slots {
        bigint id PK
        bigint bidan_id FK
        bigint created_by_user_id FK
        datetime starts_at
        datetime ends_at
        string status
    }
    consultation_schedules {
        bigint id PK
        bigint consultation_id FK
        bigint availability_slot_id FK
        bigint requested_by_user_id FK
        bigint responded_by_user_id FK
        string method
        string status
    }
    notifications {
        uuid id PK
        string notifiable_type
        bigint notifiable_id
        json data
        datetime read_at
    }
```

## Panduan Instalasi Lokal

### Prasyarat

- PHP **8.4.1 atau lebih baru**, dengan ekstensi `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, dan `fileinfo`
- [Composer](https://getcomposer.org/) 2
- Koneksi internet (untuk mengunduh dependensi dan memuat Bootstrap dari CDN)

### Langkah Instalasi

1. **Siapkan proyek.** Ekstrak `GIZIMOO-kelompok-5.zip` (atau clone repositori), lalu masuk ke foldernya.

   ```bash
   cd GIZIMOO-kelompok-5
   ```

2. **Pasang dependensi PHP.**

   ```bash
   composer install
   ```

3. **Buat file konfigurasi dan kunci aplikasi.**

   ```bash
   # Linux / macOS
   cp .env.example .env

   # Windows (Command Prompt)
   copy .env.example .env
   ```

   ```bash
   php artisan key:generate
   ```

4. **Buat database SQLite.**

   ```bash
   php -r "touch('database/database.sqlite');"
   ```

5. **Jalankan migrasi.**

   ```bash
   php artisan migrate
   ```

6. **(Opsional) Isi data simulasi.** Hanya untuk lingkungan lokal atau pengujian.

   ```bash
   php artisan db:seed
   ```

   Perintah ini juga membuat akun keluarga untuk uji coba: `test@example.com` dengan kata sandi `password`.

7. **Buat akun administrator.** Kata sandi minimal 12 karakter.

   ```bash
   php artisan app:create-admin-user
   ```

8. **Hubungkan folder penyimpanan** agar foto bidan dapat ditampilkan.

   ```bash
   php artisan storage:link
   ```

9. **Jalankan aplikasi.**

   ```bash
   php artisan serve
   ```

   Buka <http://localhost:8000> di browser. Halaman masuk tersedia di <http://localhost:8000/login>.

### Menjalankan Pengujian

```bash
php artisan test
```

## Matriks Pembagian Tugas

**Kelompok 5**

| No. | Nama | NIM | Jabatan | Tugas |
| :-: | --- | :-: | --- | --- |
| 1 | Hikma Nazwa Agustin | 2513020076 | Ketua Project | 1. Membuat halaman home<br>2. Membuat database profil ibu hamil dan database bidan<br>3. Membagi penugasan tiap anggota, memantau, dan mengevaluasi hasil penugasan |
| 2 | Izza Zahra Syabana Wahid | 2513020079 | Anggota Project | 1. Membuat halaman about<br>2. Membuat database profil balita |
| 3 | Nabila Nur Imtiyaaz | 2513020064 | Anggota Project | 1. Membuat halaman features<br>2. Membuat database catatan gizi balita dan ibu hamil |
| 4 | Heppy Nur Bintari | 2513020036 | Anggota Project | 1. Membuat halaman services<br>2. Membuat database imunisasi<br>3. Membuat fitur pemantauan kesehatan |

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
