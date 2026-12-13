# Portfolio Achwan Anwar Hakim

Website portfolio berbasis Laravel untuk mata kuliah Praktikum Pemrograman Web Lanjut (PPW2). Pengunjung bisa melihat profil, pendidikan, pengalaman, dan daftar project (dengan search, filter, sorting). Admin mengelola project lewat dashboard.

## Domain dan fitur per modul

| Modul | Fitur | Lokasi utama |
|---|---|---|
| P4 | Route, view, Blade layout dan component | `routes/web.php`, `resources/views` |
| P5 | Controller dan Model | `PortfolioController`, `Project` |
| P6 | CRUD project | `ProjectController` (`post.projects.*`) |
| P7 | Eloquent: soft delete (trash), scope, observer | `Project`, `ProjectObserver` |
| P8 | Seeder, factory, pagination custom | `database/seeders`, `vendor/pagination/portfolio` |
| P9 | Autentikasi (Breeze) dan middleware admin | `routes/auth.php`, `EnsureAdmin` |
| P10 | Dashboard, upload thumbnail, galeri, avatar | `DashboardController`, `ProjectGalleryController` |
| P11 | Search, filter kategori/teknologi, sorting | `PortfolioController@index` |
| P12 | REST API dan rate limiting | `routes/api.php`, `ProjectResource` |
| P13 | Cache dan queue (job notifikasi kontak) | `Cache::remember`, `SendContactNotification` |
| P14 | Feature test dan Docker Compose | `tests/Feature`, `Dockerfile`, `docker-compose.yml` |

## Instalasi

```bash
git clone https://github.com/a0wannabee/my_portfolio.git
cd my_portfolio
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Jalankan worker queue di terminal lain (`QUEUE_CONNECTION=database`):

```bash
php artisan queue:work
```

Akun admin contoh (dari seeder): `admin@example.com` / `password123`.

Data contoh berisi 21 project (19 published, 2 draft): 7 project dari CV dan 14 latihan praktikum.

## Endpoint API

Dibatasi `throttle:portfolio-api` (60 request per menit per IP).

| Method | URL | Keterangan |
|---|---|---|
| GET | `/api/projects` | Daftar project published, query `search`, `category`, `page` |
| GET | `/api/projects/{slug}` | Detail project (draft menghasilkan 404) |
| GET | `/api/categories` | Daftar kategori |
| GET | `/api/technologies` | Daftar teknologi |

Form kontak (`POST /contact`) dibatasi 3 request per menit per IP (request ke-4 mendapat 429).

## Testing

```bash
php artisan test
```

## Deployment dengan Docker Compose

```bash
cp .env.example .env        # isi DB_* dan APP_KEY, QUEUE_CONNECTION=database
docker compose up -d --build
docker compose exec app php artisan migrate --seed --force
docker compose exec app php artisan storage:link
docker compose ps           # app, queue, db harus running
```

Aplikasi tersedia di `http://localhost:8012`. Service: `app` (Apache + PHP), `queue` (`queue:work`), `db` (MariaDB).

## ERD

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email
        string role
        string avatar
    }
    categories {
        bigint id PK
        string name
        string slug
    }
    technologies {
        bigint id PK
        string name
        string slug
    }
    projects {
        bigint id PK
        string title
        string slug
        text description
        string short_description
        enum status
        bigint category_id FK
        string thumbnail
        date project_date
        boolean is_featured
        string project_url
        string repository_url
        timestamp deleted_at
    }
    project_technology {
        bigint project_id FK
        bigint technology_id FK
    }
    project_images {
        bigint id PK
        bigint project_id FK
        string image
        string caption
        int sort_order
    }
    contacts {
        bigint id PK
        string name
        string email
        string subject
        text message
        boolean is_read
    }
    skills {
        bigint id PK
        string name
        tinyint level
    }
    experiences {
        bigint id PK
        string title
        string organization
        string period
        text description
    }
    educations {
        bigint id PK
        string institution
        string program
        string period
        text description
    }

    categories ||--o{ projects : "punya"
    projects ||--o{ project_images : "punya galeri"
    projects ||--o{ project_technology : ""
    technologies ||--o{ project_technology : ""
```

## Video UAS

- Video demo dan bedah kode: <isi link setelah upload>
