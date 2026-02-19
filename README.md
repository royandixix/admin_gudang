# E-Gudang

Sistem manajemen gudang berbasis Laravel 12 + Livewire 3.

## 🚀 Tech Stack

- Laravel 12
- Livewire 3
- Bootstrap
- MySQL
- Vite
- DomPDF
- Laravel Excel

---

## 📦 Fitur

- CRUD Kategori
- Pagination
- Live Search
- Export Excel
- Export PDF
- Role User (Super Admin, Admin)
- Session Database
- Queue Database

---

## ⚙️ Cara Install

1. Clone repository

```bash
git clone https://github.com/username/e-gudang.git
cd e-gudang
```

2. Install dependency

```bash
composer install
npm install
```

3. Copy file environment

```bash
cp .env.example .env
```

4. Generate key

```bash
php artisan key:generate
```

5. Atur database di file `.env`

6. Jalankan migration

```bash
php artisan migrate
```

7. Jalankan server

```bash
php artisan serve
```

8. Jalankan vite

```bash
npm run dev
```

---

## 🗄 Database

Tabel utama:

- users
- kategoris
- sessions
- jobs
- cache

---

## 👤 Role User

- Super Admin
- Admin

---

## 🛠 Development Mode

```bash
composer run dev
```

---

## 📄 License

MIT
# admin_gudan
