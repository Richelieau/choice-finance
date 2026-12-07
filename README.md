# CHOICE Finance

Aplikasi web internal untuk mencatat dan memantau keuangan CHOICE. Dibuat dengan **PHP 8 (OOP)**, **SQLite**, **Tailwind CSS** + **Bootstrap 5** (tampilan), **Chart.js** (grafik) dan sedikit JavaScript.

## Menjalankan

Syarat: PHP 8.1+ dengan ekstensi `pdo_sqlite` (sudah ada di XAMPP/Laragon).

```bash
git clone <url-repo> && cd choice-finance
php bin/setup.php            # buat database + data contoh (tambah --fresh untuk reset)
php -S localhost:8000 -t public
```

Buka http://localhost:8000 . Kata sandi semua akun contoh: `password123`

| Akun | Peran | Akses |
|---|---|---|
| aira@choice.id | Finance Administrator | semua menu |
| hadi@choice.id | Payment Processing | Dashboard, Payment Requests (konfirmasi dibayar) |
| syarif@choice.id | Director / Approver | Dashboard, Payment Requests (setujui/tolak), Reports |

> Perlu internet saat membuka halaman karena Bootstrap, Tailwind, dan Chart.js dimuat dari CDN.

## Struktur dan OOP

```
public/            index.php (front controller), assets/app.js, app.css
src/Core/          Database, Model (kelas dasar), Auth, Menu, Seeder
src/Models/        satu class per kotak di class diagram (User, Transaction, Invoice, ...)
src/Controllers/   Controller -> ResourceController -> TransactionsController, dst.
src/Services/      ChartService (data untuk grafik dan ringkasan)
views/             layout, login, dashboard, reports, resource (tampilan generik CRUD)
database/          schema.sql
bin/setup.php      pembuat database
```

- **Inheritance**: semua model `extends Model` (CRUD generik); semua controller menu CRUD `extends ResourceController`.
- **Encapsulation**: logika bisnis ada di model, contoh `Invoice::calculateRemaining()`, `PettyCash::calculateBalance()`, `Approval::approve()`.
- **Polymorphism**: tiap controller meng-override `config()`, `beforeSave()`, `actions()`, `perform()` dengan perilaku sendiri.
- **Abstraction**: `Model` dan `ResourceController` abstrak; view tidak tahu detail SQL.

Menambah menu baru: buat model, buat controller turunan `ResourceController` (isi `config()`), daftarkan di `ROUTES` pada `public/index.php` dan `Menu::ITEMS`, lalu atur akses di `Role::MENUS`.

## Grafik

Dashboard: arus kas bulanan, pengeluaran per kategori, status tagihan. Reports: ditambah keuangan per proyek, filter bulan, export CSV (bisa dibuka di Excel) dan cetak/PDF dari browser. Data dibuat di `ChartService`, digambar di `public/assets/app.js`.

## Alur kerja Git untuk tim

```bash
git checkout -b fitur/nama-fitur     # satu fitur = satu branch
git add . && git commit -m "feat: deskripsi singkat"
git push -u origin fitur/nama-fitur  # lalu buat Merge Request (GitLab) / Pull Request (GitHub)
```

- Jangan push langsung ke `main`; minta satu teman me-review dulu.
- File database (`database/*.sqlite`) tidak ikut di-commit. Setiap orang menjalankan `php bin/setup.php` sendiri.
- Perubahan struktur tabel: ubah `database/schema.sql` dan beri tahu tim untuk menjalankan `php bin/setup.php --fresh`.

## Belum dibuat (bahan pembagian tugas)

1. CRUD Client dan ProjectAllocation (saat ini hanya data contoh).
2. Upload file bukti transaksi (sekarang hanya nama file).
3. Export PDF/Excel asli (sekarang CSV dan cetak browser).
4. Backup dan restore database, manajemen pengguna, filter tanggal.
5. Pindah ke MySQL bila diperlukan (ubah `Database.php` dan tipe di `schema.sql`).
