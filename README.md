# CitaRasa

**Pilih Rasanya, Temukan Masakannya.**

CitaRasa merupakan website rekomendasi resep masakan Indonesia berdasarkan preferensi cita rasa pengguna. Website ini dibuat untuk membantu pengguna menemukan inspirasi masakan sesuai dengan rasa yang disukai.

## Tentang CitaRasa

CitaRasa menyediakan pilihan resep masakan Indonesia yang dapat ditemukan berdasarkan enam preferensi cita rasa, yaitu pedas, manis, gurih, asam, asin, dan pahit.

Pengguna dapat memilih satu atau beberapa cita rasa sekaligus untuk mendapatkan rekomendasi resep yang sesuai.

## Fitur Website

- Pemilihan enam jenis cita rasa.
- Rekomendasi resep berdasarkan kecocokan cita rasa.
- Rekomendasi tetap menampilkan resep dengan kecocokan sebagian.
- Daftar resep masakan Indonesia.
- Detail resep yang berisi deskripsi, waktu memasak, tingkat kesulitan, dan jumlah porsi.
- Informasi bahan dan takaran.
- Langkah-langkah memasak.

## Teknologi yang Digunakan

- **PHP** – Bahasa pemrograman backend.
- **Laravel 13** – Framework pengembangan website.
- **MySQL** – Sistem manajemen database.
- **HTML** – Penyusun struktur halaman website.
- **CSS** – Pengatur tampilan dan desain website.
- **JavaScript** – Pendukung interaksi pada halaman.
- **Visual Studio Code** – Code editor.
- **XAMPP** – Lingkungan server lokal.
- **phpMyAdmin** – Pengelolaan database.

## Database

Database yang digunakan bernama `citarasa`, dengan tabel utama:

- `categories`
- `tastes`
- `recipes`
- `recipe_taste`
- `ingredients`
- `recipe_ingredients`
- `recipe_steps`

## Cara Menjalankan Project

1. Clone repository ini.
2. Masuk ke folder project.
3. Jalankan `composer install`.
4. Salin `.env.example` menjadi `.env`.
5. Sesuaikan konfigurasi database pada file `.env`.
6. Buat database MySQL bernama `citarasa`.
7. Jalankan `php artisan key:generate`.
8. Jalankan `php artisan migrate --seed`.
9. Jalankan `php artisan serve`.
10. Buka `http://127.0.0.1:8000` melalui browser.

## Repository

GitHub: https://github.com/ajeng789/citarasa

---

**CitaRasa – Pilih Rasanya, Temukan Masakannya.**
## Tampilan Website

### 1. Halaman Utama
![Halaman Utama](screenshots/home.png)

### 2. Pilihan Cita Rasa
![Pilihan Cita Rasa](screenshots/pilih-rasa.png)

### 3. Hasil Rekomendasi
![Hasil Rekomendasi](screenshots/rekomendasi.png)

### 4. Detail Resep
![Detail Resep](screenshots/detail-resep.png)