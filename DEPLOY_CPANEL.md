# Deploy PMBM ke cPanel

## 1. Siapkan Database
1. Login ke cPanel.
2. Buka `MySQL Databases`.
3. Buat database baru.
4. Buat user database baru.
5. Hubungkan user ke database dengan `All Privileges`.
6. Catat:
   - `DB_HOST`
   - `DB_PORT` biasanya `3306`
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASS`

## 2. Export Database Lokal
1. Buka phpMyAdmin lokal.
2. Export database aktif yang dipakai aplikasi, yaitu `pmbm_man`.
3. Simpan file `.sql`.

## 3. Import ke Hosting
1. Buka phpMyAdmin di cPanel.
2. Pilih database yang baru dibuat.
3. Import file `.sql` hasil export.
4. Cek minimal tabel ini ada:
   - `tbl_user`
   - `tbl_web`
   - `tbl_siswa`
   - `tbl_pengumuman`
   - `tbl_verifikasi`
   - `tbl_pdd`
   - `tbl_pekerjaan`
   - `tbl_penghasilan`
   - `tbl_komp`

## 4. Upload File Aplikasi
1. Zip project atau upload langsung ke `public_html` atau subfolder domain.
2. Pastikan folder ini ikut terupload:
   - `application`
   - `system`
   - `assets`
   - `img`
   - `files`
   - `index.php`

## 5. Atur Konfigurasi Database
Project ini sekarang memakai satu sumber konfigurasi di `application/config/db_settings.php`.

Pilihan paling mudah:
1. Edit file `application/config/db_settings.php`.
2. Ganti default berikut:
   - host
   - port
   - username
   - password
   - database

Pilihan yang lebih rapi:
1. Set environment variable di hosting:
   - `PMBM_DB_HOST`
   - `PMBM_DB_PORT`
   - `PMBM_DB_USER`
   - `PMBM_DB_PASS`
   - `PMBM_DB_NAME`
   - `PMBM_DB_DRIVER`
   - `PMBM_DB_CHARSET`
   - `PMBM_DB_COLLATION`
2. Jika env aktif, aplikasi otomatis memakainya.

## 6. Atur URL Aplikasi
1. Buka `application/config/config.php`.
2. Pastikan `base_url` otomatis bisa membaca domain hosting Anda.
3. Jika domain/subfolder aneh, cek hasil akses homepage.

## 7. Izin Folder
Pastikan folder ini writable:
1. `application/cache`
2. `application/cache/phpexcel`
3. `files/berkas_pendaftaran`

Umumnya gunakan permission:
1. Folder `755`
2. Jika hosting sangat ketat dan upload gagal, sementara bisa coba `775`

## 8. Cek Fitur Hosting
Pastikan PHP hosting menyediakan:
1. `mysqli`
2. `zip`
3. `gd`
4. `mbstring`
5. `xml`
6. `dom`
7. `fileinfo`

Versi yang disarankan:
1. PHP `8.1` atau `8.2`

## 9. Uji Setelah Upload
1. Buka homepage.
2. Cek banner homepage tampil.
3. Coba form pendaftaran sampai selesai.
4. Coba upload berkas.
5. Login sebagai murid.
6. Cek dashboard murid dan lihat berkas.
7. Login admin.
8. Cek verifikasi.
9. Cek menu berkas upload.
10. Cek export data.
11. Cek cetak pendaftaran.

## 10. Catatan Penting
1. Database aktif yang cocok dengan aplikasi inti saat ini adalah `pmbm_man`.
2. Fitur inti PMBM sudah cocok dengan schema aktif.
3. Tabel nilai lama belum ada:
   - `tbl_rapor`
   - `tbl_nilai_usbn`
   - `tbl_nilai_unbk`
4. Jika fitur nilai tidak dipakai, aplikasi inti tetap bisa jalan.
5. Jika fitur nilai mau dipakai, tabel-tabel itu harus dibuat lebih dulu.
