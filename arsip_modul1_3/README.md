# FlipPlay - Landing Page (Demo Modul 1 Pemrograman Web)

Proyek ini dibangun untuk memenuhi kriteria penilaian **Demo Modul 1: Fundamental Pemrograman Web Modern** (Laboratorium Informatika Universitas Muhammadiyah Malang).

## 🚀 Fitur & Kriteria Pemenuhan Modul
1. **HTML Semantik (30%)**: Menggunakan struktur tag semantik lengkap:
   - `<header>` dan `<nav>` untuk navigasi utama.
   - `<main>` sebagai wadah konten utama.
   - `<section>` untuk pemisahan bagian halaman (*Hero*, *Services*, *Features*, *Contact*).
   - `<article>` untuk card layanan konten (Anime, Drama, Manga, Light Novel).
   - `<form>` lengkap dengan input, label, select option, textarea, dan button submit.
   - `<footer>` untuk navigasi penutup, hak cipta, dan media sosial.
2. **Styling dengan Tailwind CSS (30%)**: Seluruh tata letak (*flexbox/grid*), tipografi, warna gradient modern, dan *spacing* menggunakan Tailwind CSS v4.
3. **Struktur Minimal Halaman Terpenuhi (10%)**:
   - Navbar
   - Hero Section
   - Content Section
   - Contact Form
   - Footer
4. **Responsivitas Layar (10%)**: Menggunakan breakpoint responsif Tailwind (`sm:`, `md:`, `lg:`) yang rapi di layar desktop, tablet, dan smartphone (dilengkapi menu toggle mobile).

---

## 📁 Struktur Direktori
```text
radiant-bardeen/
├── node_modules/
├── src/
│   ├── index.html     <-- Halaman utama FlipPlay
│   ├── main.css       <-- File input Tailwind (@import "tailwindcss";)
│   └── output.css     <-- Hasil kompilasi Tailwind CSS
├── package.json
├── package-lock.json
├── index.html         <-- Redirect otomatis ke src/index.html
└── README.md
```

---

## 🖥️ Cara Menjalankan di VS Code
1. Buka folder ini di **VS Code**.
2. Klik kanan pada file `src/index.html`.
3. Pilih **"Open with Live Server"** (pastikan ekstensi *Live Server* sudah terpasang di VS Code).
4. Halaman FlipPlay akan otomatis terbuka di browser Anda (`http://127.0.0.1:5500/src/index.html`).

*(Opsional) Jika Anda ingin mengedit class Tailwind dan meng-compile ulang:*
```bash
npm run dev
```
atau
```bash
npm run build
```
