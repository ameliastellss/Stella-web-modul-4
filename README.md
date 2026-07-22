# Stella-web-modul-4

Aplikasi Web Modul Praktikum Pemrograman Web (Laravel 10 + Docker Compose + PostgreSQL Neon.tech).

## 📌 Deskripsi Proyek
Proyek ini berisi pengerjaan praktikum Pemrograman Web dari **Modul 1 hingga Modul 7**, meliputi:
- **Modul 1 & 2**: Persiapan Perangkat, Docker Compose, Git, dan PostgreSQL (Neon.tech).
- **Modul 3**: Struktur Docker (`Dockerfile`, `nginx/default.conf`, `docker-compose.yml`).
- **Modul 4**: Instalasi Laravel 10 di dalam Docker.
- **Modul 5**: Konfigurasi Database PostgreSQL Neon.tech & SQLite.
- **Modul 6**: Dasar Laravel (`PageController`, Route `/home`, `/about`, `/halo`, dan Blade Layout Bootstrap 5).
- **Modul 7**: Membangun CRUD Post (`PostController`, Migration `posts`, dan View Blade `index`, `create`, `edit`, `show`).

---

## 📸 Dokumentasi & Screenshot Hasil Praktikum

### 1. Halaman Home (`/home`)
![Home Page](screenshots/home_page.png)

### 2. Halaman About (`/about`)
![About Page](screenshots/about_page.png)

### 3. Halaman Daftar Post & CRUD (`/posts`)
![Posts Page](screenshots/posts_page.png)

---

## 🚀 Cara Menjalankan Aplikasi dengan Docker

1. Clone repository ini:
   ```bash
   git clone https://github.com/<username>/Stella-web-modul-4.git
   cd Stella-web-modul-4
   ```

2. Jalankan container dengan Docker Compose:
   ```bash
   docker compose up -d
   ```

3. Jalankan migration database:
   ```bash
   docker compose exec app php artisan migrate
   ```

4. Buka aplikasi di browser:
   [http://localhost:8081](http://localhost:8081)
