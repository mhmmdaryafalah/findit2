# FindIt UNISNU

Prototipe web lost & found untuk lingkungan UNISNU Jepara (Laravel, SQLite).
Proyek ini adalah pengerjaan ulang dari versi sebelumnya: [tulis sumber versi lama].

## Tim

| Nama | Tanggung jawab |
| --- | --- |
| Arya (ketua) | Fondasi, login admin, dashboard, beranda, README |
| Devin | Laporan, pencarian, dan detail barang |
| Ilham | Klaim, serah terima, dan bukti PDF |

## Fitur

- Lapor barang hilang atau temuan
- Verifikasi laporan oleh admin
- Pencarian dan detail barang
- Pengajuan dan verifikasi klaim
- Serah terima dengan foto, riwayat, dan bukti PDF

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Isi `ADMIN_PASSWORD` di `.env`, lalu:

```bash
php artisan migrate --seed
php artisan serve
```

Buka http://localhost:8000. Login admin: /admin/login dengan email admin@findit.unisnu.ac.id.
Di Windows, ganti `cp` dengan `copy`.
