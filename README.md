# Web Portofolio — Ramos Rambalangi

Aplikasi web portofolio profesional berbasis **Laravel 13** yang dilengkapi dengan halaman publik (Home, About, Education, Experience, Portfolio Showcase, Project Detail, Contact Form), panel admin terproteksi autentikasi (Dashboard statistik + monitor Cache & Queue, CRUD Project, Soft Deletes & Trash, Upload Thumbnail & Galeri Gambar, Manajemen Kategori, Inbox Pesan Kontak), serta **REST API publik** dengan Rate Limiting.

---

## Fitur Utama

- **Halaman Publik**:
  - `/` — Beranda dengan Featured Projects dan Skills (di-cache dengan `Cache::remember`).
  - `/portfolio` — Daftar project terpublikasi dengan pencarian, filter kategori & teknologi, sorting, dan pagination.
  - `/projects/{slug}` & `/portfolio/{slug}` — Detail project beserta galeri gambar.
  - `/about`, `/education`, `/experience` — Profil, riwayat pendidikan, dan pengalaman kerja.
  - `/contact` — Formulir kontak publik dengan validasi, rate limiter (`throttle:contact`), penyimpanan ke database, dan pengiriman notifikasi asinkron melalui Laravel Queue (`SendContactNotification`).
- **Panel Admin (`auth` middleware)**:
  - `/post/dashboard` (atau `/dashboard`) — Ringkasan statistik project, pesan masuk/belum dibaca, status key cache (`Cache::has()`), tombol pembersihan cache, serta pemantauan `jobs` dan `failed_jobs`.
  - `/projects` (atau `/post/projects`) — CRUD Project, upload thumbnail & multiple gallery images, toggle publish, serta Soft Deletes (`/projects/trash`, restore, force-delete).
  - `/categories` — Tambah, ubah, dan hapus kategori dengan invalidasi cache otomatis.
  - `/post/contacts` — Daftar pesan kontak masuk dan status baca (`Belum dibaca` / `Sudah dibaca`).
- **REST API Publik (`throttle:portfolio-api`, 60 req/menit)**:
  - `GET /api/projects` — Daftar project terpublikasi (paginated JSON Resource, mendukung `?search=`, `?category=`, `?technology=`, `?sort=`).
  - `GET /api/projects/{slug}` — Detail project berdasarkan slug (404 JSON jika tidak ditemukan).
  - `GET /api/categories` — Daftar kategori beserta `projects_count`.
  - `GET /api/technologies` — Daftar teknologi beserta `projects_count`.

---

## Instalasi Lokal

1. **Clone repository & masuk ke direktori project**
   ```bash
   git clone <repository-url>
   cd web-portofolio
   ```

2. **Install dependency PHP & JavaScript**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Konfigurasi environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database MySQL/MariaDB di `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

4. **Migrasi database, seeding, dan storage symlink**
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

5. **Jalankan server lokal & Queue Worker**
   ```bash
   php artisan serve
   # Di terminal terpisah untuk memproses job kontak asinkron:
   php artisan queue:work --sleep=3 --tries=2
   ```

---

## Akun Admin Default (Seeder)

| Role  | Email               | Password      |
|-------|---------------------|---------------|
| Admin | `admin@example.com` | `password123` |

Login melalui `http://127.0.0.1:8000/login`.

---

## Pengujian Otomatis (Testing)

Project ini menggunakan **PHPUnit** dengan SQLite `:memory:` (dikonfigurasi di `phpunit.xml`) yang mencakup Feature Test untuk halaman publik, proteksi autentikasi admin, contact form + `Queue::fake()`, serta REST API.

```bash
php artisan test
```

---

## Deployment dengan Docker

Project dilengkapi `Dockerfile` (PHP 8.4 Apache + Node 22 Vite build), `.dockerignore`, dan `docker-compose.yml` (service `app`, `queue`, dan `db` MariaDB 11.4 dengan volume persisten).

```bash
docker compose up -d --build
```

Setelah container berjalan:
- Aplikasi dapat diakses di `http://localhost:8000`.
- Service `app` otomatis menjalankan `php artisan migrate --force`.
- Service `queue` otomatis menjalankan `php artisan queue:work --sleep=3 --tries=2`.
- Untuk mengisi data awal pada container Docker:
  ```bash
  docker compose exec app php artisan db:seed
  ```

---

## Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email UK
        string password
    }
    categories {
        bigint id PK
        string name
        string slug UK
    }
    projects {
        bigint id PK
        bigint category_id FK
        string judul
        string slug UK
        string short_description
        text deskripsi
        string status
        boolean is_featured
        string thumbnail
        date project_date
        timestamp deleted_at
    }
    project_images {
        bigint id PK
        bigint project_id FK
        string image
        string caption
        int sort_order
    }
    skills {
        bigint id PK
        string name
        int level
    }
    technologies {
        bigint id PK
        string name
        string slug UK
    }
    project_skill {
        bigint project_id FK
        bigint skill_id FK
    }
    project_technology {
        bigint project_id FK
        bigint technology_id FK
    }
    contacts {
        bigint id PK
        string name
        string email
        string subject
        text message
        boolean is_read
    }
    educations {
        bigint id PK
        string institution
        string degree
        string period
    }
    experiences {
        bigint id PK
        string title
        string type
        string role
        string period
    }

    categories ||--o{ projects : "has many"
    projects ||--o{ project_images : "has many"
    projects ||--o{ project_skill : "has many"
    skills ||--o{ project_skill : "has many"
    projects ||--o{ project_technology : "has many"
    technologies ||--o{ project_technology : "has many"
```

---

## Link Video Presentasi UAS

- **YouTube / Video Demo UAS**: `[Tambahkan link video YouTube di sini]`
