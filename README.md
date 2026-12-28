# FlipPlay - Platform Katalog Anime & Manga (Demo Modul 4–6)

**Laboratorium Informatika Universitas Muhammadiyah Malang**

FlipPlay adalah aplikasi katalog anime & manga berbasis **Laravel 12 REST API** (CRUD, Eloquent Many-to-Many, JWT Auth, RBAC, File Upload, CORS) yang terintegrasi dengan **Frontend JavaScript murni** (`frontend/`).

---

## Teknologi yang Digunakan

- **Backend**: Laravel 12, PHP 8.2+, MySQL, `tymon/jwt-auth`
- **Frontend**: HTML5, CSS3, Vanilla JavaScript (`fetch` terpusat via `apiFetch`)
- **Dokumentasi & Pengujian**: Postman Collection (`FlipPlay_API.postman_collection.json`)

---

## Akun Demo

| Role | Email | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| `creator` | `creator@flipplay.local` | `password123` | Dibuat otomatis oleh `CreatorSeeder`, memiliki akses penuh ke **Creator Studio** |
| `user` | *(Daftar lewat halaman Register)* | *(Sesuai input)* | Registrasi publik otomatis mendapat role default `user` |

---

## Cara Instalasi & Menjalankan

### 1. Backend (Laravel API)

1. Pastikan **MySQL** (Laragon / XAMPP) menyala dan buat database `flipplay_db`.
2. Masuk ke folder project dan install dependency:
   ```bash
   composer install
   ```
3. Salin `.env.example` menjadi `.env` dan sesuaikan kredensial database:
   ```bash
   cp .env.example .env
   php artisan key:generate
   php artisan jwt:secret
   ```
4. Jalankan migration, seeder, dan storage link:
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
5. Jalankan server backend:
   ```bash
   php artisan serve --host=127.0.0.1 --port=8000
   ```

### 2. Frontend (JavaScript Murni)

1. Konfigurasi Base URL API berada terpusat di `frontend/config.js` (`API_BASE_URL: 'http://127.0.0.1:8000/api'`).
2. Jalankan folder `frontend/` menggunakan **Live Server** (port `5500`) atau PHP built-in server:
   ```bash
   php -S 127.0.0.1:5500 -t frontend
   ```
3. Buka **`http://127.0.0.1:5500`** di browser.

---

## Daftar Fitur & Cara Penggunaan

1. **Katalog Anime & Manga (Halaman Utama)**
   - Buka `index.html` (`http://127.0.0.1:5500`). Daftar anime dan manga dimuat otomatis dari endpoint `GET /api/media` dengan paginasi.
   - Gunakan kolom pencarian (atau tekan `Ctrl + K`) untuk mencari judul, serta dropdown filter tipe (`Anime` / `Manga`) lalu klik **Terapkan**.

2. **Autentikasi JWT (Register, Login, Logout)**
   - **Register**: Buka halaman **Register** (`register.html`), isi nama, email, dan password (minimal 6 karakter). Akun baru otomatis terdaftar sebagai role `user`.
   - **Login**: Buka halaman **Login** (`login.html`) dan masukkan email serta password. Token JWT dan role pengguna akan disimpan di `localStorage`.
   - **Logout**: Klik tombol **Logout** di navbar untuk memanggil `POST /api/auth/logout` dan menghapus token dari browser.

3. **Watchlist / Koleksi Pribadi (Protected Route)**
   - Setelah login, klik tombol **+ Watchlist** pada kartu media untuk menambahkan media ke koleksi pribadi (`POST /api/users/{id}/collection`), atau klik **Cek Profil** untuk melihat status sesi aktif (`GET /api/auth/me`).
   - Jika token kedaluwarsa atau dihapus dari DevTools, request ke endpoint protected akan mengembalikan `401` dan mengarahkan pengguna ke halaman login.

4. **Creator Studio & Upload Cover (Role `creator`)**
   - Login menggunakan akun `creator` (`creator@flipplay.local`). Menu **Creator Studio** akan otomatis muncul di navbar (disembunyikan untuk `user` dan dilindungi *route guard* di `creator-studio.html`).
   - **Tambah Konten + Upload Gambar**: Isi form judul, tipe, genre, rating, episodes/chapters, dan pilih file gambar cover (`JPG`/`PNG`/`WEBP`), lalu klik **Simpan Konten**. Data dikirim menggunakan `FormData` dan cover tampil melalui `file_url`.
   - **Edit & Hapus Konten**: Klik **Edit** pada daftar konten untuk memperbarui data/cover (`PATCH` via `_method=PATCH`), atau klik **Hapus** untuk menghapus konten beserta file gambarnya.

5. **Validasi Input & Penanganan Error**
   - Input tidak valid akan menampilkan pesan error `422` tepat di bawah masing-masing field form, serta menampilkan pesan yang jelas untuk error `401` (belum login/sesi berakhir) dan `403` (tidak memiliki akses role).

---

## Dokumentasi Endpoint API

| Method | Endpoint | Auth | Role | Deskripsi |
| :--- | :--- | :--- | :--- | :--- |
| `POST` | `/api/auth/register` | Tidak | Public | Mendaftarkan akun baru (role default `user`) |
| `POST` | `/api/auth/login` | Tidak | Public | Login dan mengembalikan token JWT serta data user |
| `GET` | `/api/auth/me` | Ya (Bearer) | `user`, `creator` | Menampilkan profil pengguna yang sedang login |
| `POST` | `/api/auth/logout` | Ya (Bearer) | `user`, `creator` | Mengakhiri sesi login (blacklist token JWT) |
| `GET` | `/api/media` | Tidak | Public | Menampilkan daftar media (mendukung `?search=`, `?type=`, paginasi) |
| `GET` | `/api/media/{id}` | Tidak | Public | Menampilkan detail satu media beserta relasi kolektor |
| `POST` | `/api/media` | Ya (Bearer) | `creator` | Menambahkan media baru (mendukung upload file `file_path`) |
| `PATCH` | `/api/media/{id}` | Ya (Bearer) | `creator` | Memperbarui data media (mendukung update file `file_path`) |
| `DELETE` | `/api/media/{id}` | Ya (Bearer) | `creator` | Menghapus media beserta file gambarnya |
| `GET` | `/api/creator/media` | Ya (Bearer) | `creator` | Mengambil daftar media di Creator Studio |
| `POST` | `/api/creator/media` | Ya (Bearer) | `creator` | Menambah media dari Creator Studio (`FormData`) |
| `PATCH` | `/api/creator/media/{id}` | Ya (Bearer) | `creator` | Mengubah media dari Creator Studio (`_method=PATCH`) |
| `DELETE` | `/api/creator/media/{id}` | Ya (Bearer) | `creator` | Menghapus media dari Creator Studio |
| `GET` | `/api/users` | Ya (Bearer) | `user`, `creator` | Menampilkan daftar pengguna |
| `GET` | `/api/users/{id}` | Ya (Bearer) | `user`, `creator` | Menampilkan detail pengguna |
| `GET` | `/api/users/{id}/collection` | Ya (Bearer) | `user`, `creator` | Menampilkan koleksi/watchlist pengguna |
| `POST` | `/api/users/{id}/collection` | Ya (Bearer) | `user`, `creator` | Menambahkan media ke koleksi/watchlist pengguna |
| `DELETE` | `/api/users/{id}/collection/{media}` | Ya (Bearer) | `user`, `creator` | Menghapus media dari koleksi/watchlist pengguna |

---

## Struktur Folder Penting

```text
Demo1-pemogramanweb/
├── app/Http/Controllers/        # AuthController, MediaController, UserController
├── app/Http/Requests/           # Validasi Register, Login, StoreMedia, UpdateMedia
├── app/Http/Resources/          # MediaResource (dengan file_url), UserResource
├── config/cors.php              # Konfigurasi CORS untuk frontend
├── database/seeders/            # MediaSeeder, CreatorSeeder
├── frontend/                    # Frontend JavaScript murni (Modul 6)
│   ├── config.js                # Konfigurasi terpusat API_BASE_URL
│   ├── api.js                   # Wrapper apiFetch, auth helper, renderNavigation
│   ├── index.html               # Halaman utama katalog FlipPlay
│   ├── login.html               # Halaman login JWT
│   ├── register.html            # Halaman registrasi akun baru
│   ├── creator-studio.html      # Halaman Creator Studio (route guard + FormData upload)
│   └── style.css                # Styling antarmuka FlipPlay
├── routes/api.php               # Definisi seluruh endpoint REST API
├── .env.example                 # Template konfigurasi environment
├── FlipPlay_API.postman_collection.json
└── FlipPlay_API_HappyPath.postman_collection.json
```
