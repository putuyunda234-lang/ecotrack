# EcoTrack — Bank Sampah Digital & Pelaporan Lingkungan

EcoTrack adalah platform web yang membantu warga mencatat setoran sampah untuk ditukar poin, sekaligus melaporkan titik-titik sampah liar di lingkungan sekitar agar cepat ditindaklanjuti oleh admin/petugas.

Dibangun sebagai Final Project mata kuliah di **ITB STIKOM Bali**.

## Fitur Utama

### Untuk Warga
- Registrasi & login akun
- Setor data sampah (jenis, berat) — poin dihitung otomatis setelah diverifikasi admin
- Melihat riwayat setoran dan total poin terkumpul
- Membuat laporan lingkungan (judul, deskripsi, lokasi, foto opsional)
- Memantau status laporan (Dilaporkan → Diproses → Selesai)
- Dashboard ringkasan aktivitas pribadi

### Untuk Admin
- Kelola data jenis sampah (CRUD lengkap: tambah, edit, hapus)
- Verifikasi atau tolak setoran sampah dari warga
- Kelola dan update status laporan lingkungan yang masuk
- Dashboard ringkasan statistik sistem (total warga, setoran menunggu, poin dibagikan, laporan baru)

## Tech Stack

- **Framework**: Laravel 12
- **Database**: PostgreSQL (via Supabase)
- **Autentikasi**: Laravel Breeze
- **Frontend**: Blade Templates + Tailwind CSS
- **Font**: Figtree, Fraunces, IBM Plex Mono (Bunny Fonts)

## Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ SETORAN_SAMPAH : "melakukan"
    USERS ||--o{ LAPORAN_LINGKUNGAN : "membuat"
    JENIS_SAMPAH ||--o{ SETORAN_SAMPAH : "dipilih pada"

    USERS {
        bigint id PK
        varchar name
        varchar email
        varchar password
        enum role "warga / admin"
        timestamp created_at
        timestamp updated_at
    }

    JENIS_SAMPAH {
        bigint id PK
        varchar nama_sampah
        int poin_per_kg
        timestamp created_at
        timestamp updated_at
    }

    SETORAN_SAMPAH {
        bigint id PK
        bigint user_id FK
        bigint jenis_sampah_id FK
        decimal berat_kg
        int total_poin
        enum status "pending / diverifikasi / ditolak"
        date tanggal_setor
        timestamp created_at
        timestamp updated_at
    }

    LAPORAN_LINGKUNGAN {
        bigint id PK
        bigint user_id FK
        varchar judul
        text deskripsi
        varchar lokasi
        varchar foto
        enum status "dilaporkan / diproses / selesai"
        timestamp created_at
        timestamp updated_at
    }
```

### Penjelasan Relasi
- Satu **user** (warga) dapat memiliki banyak **setoran sampah** (one-to-many)
- Satu **user** (warga) dapat membuat banyak **laporan lingkungan** (one-to-many)
- Satu **jenis sampah** dapat dipilih pada banyak **setoran sampah** (one-to-many)
- Poin pada setoran dihitung otomatis: `berat_kg × poin_per_kg` milik jenis sampah terkait

## Instalasi & Menjalankan Secara Lokal

### Persyaratan
- PHP >= 8.2
- Composer
- Node.js & npm
- Database PostgreSQL (disarankan menggunakan [Supabase](https://supabase.com))

### Langkah-Langkah

1. Clone repository ini
   ```bash
   git clone https://github.com/putuyunda234-lang/ecotrack.git
   cd ecotrack
   ```

2. Install dependency PHP dan JavaScript
   ```bash
   composer install
   npm install
   ```

3. Salin file environment dan sesuaikan konfigurasi
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Isi konfigurasi database di file `.env` sesuai kredensial PostgreSQL/Supabase kamu:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=your-supabase-host
   DB_PORT=5432
   DB_DATABASE=postgres
   DB_USERNAME=your-username
   DB_PASSWORD=your-password
   ```

5. Jalankan migration dan seeder
   ```bash
   php artisan migrate
   php artisan db:seed --class=JenisSampahSeeder
   ```

6. Buat storage link (untuk upload foto laporan)
   ```bash
   php artisan storage:link
   ```

7. Build asset frontend
   ```bash
   npm run build
   ```

8. Jalankan server
   ```bash
   php artisan serve
   ```

9. Buka `http://127.0.0.1:8000` di browser

## Struktur Role

| Role | Deskripsi |
|---|---|
| `warga` | Role default saat registrasi. Bisa setor sampah dan buat laporan lingkungan. |
| `admin` | Role khusus untuk mengelola jenis sampah, verifikasi setoran, dan kelola laporan. |

> Untuk menjadikan sebuah akun sebagai admin, ubah kolom `role` pada tabel `users` menjadi `admin` melalui database (Supabase Table Editor atau `php artisan tinker`).

## Kriteria Penilaian yang Dipenuhi

- ✅ User Authentication (login/register + session)
- ✅ CRUD (jenis sampah, setoran sampah, laporan lingkungan)
- ✅ Database relasional dengan foreign key (PostgreSQL)
- ✅ Dokumentasi lengkap (README ini)
- ✅ ERD (ditampilkan di atas)

## Penulis

Dibuat oleh **I Putu Dicky Maryunda** (NIM: 220030380) — Sistem Informasi, ITB STIKOM Bali — sebagai bagian dari Final Project UKM Progress.
