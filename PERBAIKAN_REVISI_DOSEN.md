# Penyelesaian Revisi Sistem Darussalam Kost

## Revisi yang telah diterapkan

1. **Data terhubung otomatis**
   - Pengajuan booking langsung membuat data pembayaran awal.
   - Pembayaran terverifikasi otomatis menyetujui booking, mengubah kamar menjadi terisi, dan membuat atau memperbarui data penghuni.
   - Pembayaran ditolak atau dikembalikan ke status menunggu otomatis mengembalikan booking menjadi menunggu, melepaskan kamar, dan menonaktifkan data penghuni.
   - Booking selesai otomatis melepaskan kamar dan menonaktifkan penghuni.
   - Perubahan profil pengguna otomatis memperbarui data penghuni terkait.

2. **Tidak perlu mengisi data yang sama berulang kali**
   - Data booking, kamar, pembayaran, penghuni, laporan kerusakan, dan feedback menggunakan relasi database.
   - Admin hanya mengelola status atau publikasi; data sumber dari pengguna dibuat read-only.
   - Form akan memilih kamar atau booking secara otomatis apabila hanya terdapat satu pilihan.

3. **Validasi dan konsistensi database**
   - Mencegah dua booking aktif pada kamar yang sama.
   - Mencegah persetujuan booking sebelum pembayaran terverifikasi.
   - Mencegah verifikasi pembayaran untuk kamar yang sedang maintenance atau sudah memiliki booking aktif lain.
   - Mencegah lebih dari satu pembayaran, feedback, dan data penghuni untuk booking yang sama.
   - Mencegah feedback dikirim dua kali.
   - Migrasi perbaikan akan menyelaraskan data lama booking, pembayaran, kamar, dan penghuni.

4. **Permintaan tampil otomatis**
   - Tabel booking, pembayaran, kamar, penghuni, laporan kerusakan, feedback, dan laporan admin diperbarui otomatis setiap 5 detik.
   - Kamar dengan booking menunggu ditampilkan sebagai **Sedang Dipesan**.

5. **Export langsung**
   - Tersedia tombol **Export PDF**, **Export Excel**, dan **Export Word** pada data terkait.
   - Export Excel dan Word dibuat langsung dari data sistem saat tombol ditekan dan tidak memerlukan `queue:work`.
   - Data kamar juga dapat diekspor langsung ke Excel dan Word.

## Perintah setelah mengganti project

Jalankan dari folder project:

```bash
php artisan migrate
php artisan optimize:clear
php artisan storage:link
```

Apabila `storage:link` sudah pernah dijalankan dan menampilkan pesan bahwa link sudah ada, pesan tersebut dapat diabaikan.

## Pemeriksaan yang disarankan

```bash
php artisan route:list
php artisan test
```

Alur pemeriksaan manual:

1. Login sebagai penghuni.
2. Ajukan booking sekaligus pilih metode pembayaran.
3. Login sebagai admin dan verifikasi pembayaran.
4. Pastikan booking menjadi disetujui, kamar menjadi terisi, dan data penghuni muncul otomatis.
5. Buka setiap tabel admin lalu uji tombol PDF, Excel, dan Word.
