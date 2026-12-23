# PRAKTIKUM 13 – TESTING, DEBUGGING, EVALUASI PERFORMA DAN USABILITY

## Identitas Praktikan

- **Nama:** Faiq Rayyan Ma'arif
- **Kelas:** TI25 A1
- **NIM:** 312510062
- **Program Studi:** S1 Teknik Informatika
- **Universitas:** Universitas Pelita Bangsa
- **Mata Kuliah:** Pemrograman Web
- **Praktikum:** 13

---

## 1. Deskripsi Praktikum

Praktikum 13 merupakan kelanjutan dari pengembangan aplikasi web pada Praktikum 10, 11, dan 12.

Praktikum ini berfokus pada pengujian aplikasi, debugging, evaluasi performa, serta usability testing untuk memastikan aplikasi berjalan sesuai kebutuhan.

Aplikasi yang digunakan adalah **Lab13Web**, dengan fitur pengelolaan artikel, autentikasi pengguna, integrasi API, pencarian AJAX, dan pagination.

## 2. Tujuan Praktikum

1. Melakukan pengujian fungsional aplikasi web.
2. Menguji fitur login dan logout.
3. Menguji proses tambah, ubah, dan hapus artikel.
4. Mengimplementasikan dan menguji pencarian AJAX.
5. Menguji pagination pada daftar artikel.
6. Memeriksa endpoint API menggunakan respons JSON.
7. Melakukan debugging menggunakan Developer Tools.
8. Mengukur performa halaman aplikasi.
9. Melakukan usability testing kepada minimal tiga responden.

## 3. Persiapan

Perangkat dan aplikasi yang digunakan:

- Windows.
- XAMPP.
- Apache.
- MySQL/MariaDB.
- PHP.
- Browser Google Chrome atau Microsoft Edge.
- Visual Studio Code.
- Developer Tools (F12).

## 4. Cara Menjalankan Aplikasi

1. Jalankan XAMPP.
2. Aktifkan Apache dan MySQL.
3. Pastikan folder proyek berada di dalam direktori `htdocs`.
4. Buka browser.
5. Akses aplikasi melalui alamat:

```text
http://localhost/Lab13Web/
```

Sesuaikan alamat apabila menggunakan IP lokal atau konfigurasi server yang berbeda.

## 5. Fitur yang Diuji

### A. Pengujian Halaman

- Halaman utama Lab13Web.
- Daftar artikel.
- Halaman dashboard.

### B. Pengujian AJAX dan Pagination

- Pencarian artikel menggunakan kata kunci.
- Pencarian tanpa hasil.
- Pagination halaman berikutnya.
- Pagination halaman sebelumnya.
- Pengambilan data tanpa reload seluruh halaman.

### C. Pengujian API

Endpoint yang diuji:

```text
http://localhost/Lab13Web/api/artikel-list.php?page=1
```

Endpoint digunakan untuk mengambil daftar artikel dalam format JSON.

### D. Pengujian Autentikasi

- Login berhasil.
- Akses dashboard tanpa login.
- Logout.
- Pemeriksaan pembatasan akses pengguna.

### E. Pengujian CRUD Artikel

- Tambah artikel.
- Ubah artikel.
- Hapus artikel.

## 6. Pengujian AJAX dan Pagination

Pengujian dilakukan dengan beberapa skenario:

| No. | Pengujian | Hasil yang Diharapkan |
|---|---|---|
| 1 | Membuka halaman pertama | Artikel ditampilkan |
| 2 | Klik Berikutnya | Data halaman berikutnya tampil |
| 3 | Klik Sebelumnya | Kembali ke halaman sebelumnya |
| 4 | Cari Jaringan | Artikel yang sesuai tampil |
| 5 | Cari zzzzxyz123 | Data tidak ditemukan |
| 6 | Mengosongkan pencarian | Seluruh artikel tampil kembali |
| 7 | Memeriksa endpoint | Respons JSON tampil |
| 8 | Memeriksa Network | Request berhasil dengan status 200 |

## 7. Debugging

Debugging dilakukan menggunakan fasilitas browser Developer Tools.

Langkah pemeriksaan:

1. Tekan F12 pada browser.
2. Buka tab Console untuk memeriksa error JavaScript.
3. Buka tab Network untuk memeriksa request.
4. Pilih Fetch/XHR untuk melihat komunikasi AJAX.
5. Periksa status HTTP dan respons server.
6. Lakukan perbaikan apabila ditemukan kesalahan.
7. Jalankan kembali pengujian setelah perbaikan.

## 8. Evaluasi Performa

Pengukuran dilakukan pada dua halaman:

- Halaman Daftar Artikel.
- Halaman Dashboard.

Indikator yang diperiksa:

- Jumlah request.
- Transferred size.
- Resource paling besar.
- Request paling lambat.
- DOMContentLoaded.
- Load.
- Skor Lighthouse jika tersedia.

Hasil pengukuran dicatat berdasarkan tampilan aktual Developer Tools.

## 9. Usability Testing

Pengujian usability dilakukan kepada minimal tiga responden.

Lima tugas yang diberikan:

1. Login menggunakan akun yang diberikan.
2. Menemukan halaman daftar artikel.
3. Menambahkan artikel baru.
4. Mengubah artikel yang telah dibuat.
5. Logout dari aplikasi.

Hasil pengujian dicatat berdasarkan keberhasilan, waktu pengerjaan, kesalahan, dan komentar responden.

## 10. Daftar Screenshot

Screenshot yang disiapkan untuk dokumentasi Praktikum 13:

1. Halaman Utama Lab13Web.![alt text](<screenshot praktikum 13/1.png>)

2. Daftar Artikel.![alt text](<screenshot praktikum 13/2.png>)

3. Pencarian AJAX – Jaringan.![alt text](<screenshot praktikum 13/3.png>)

4. Pagination.
    ![alt text](<screenshot praktikum 13/4.png>)

6. Pencarian Tanpa Hasil – zzzzxyz123.![alt text](<screenshot praktikum 13/5.png>)

7. Pengujian Endpoint API.![alt text](<screenshot praktikum 13/6.png>)

8. Pengujian Network Fetch/XHR.![alt text](<screenshot praktikum 13/7.png>)

9. Login Berhasil.![alt text](<screenshot praktikum 13/8.png>)

10. Akses Tanpa Login.![alt text](<screenshot praktikum 13/9.png>)

11. Tambah Artikel.![alt text](<screenshot praktikum 13/10.png>)

12. Ubah Artikel.![alt text](<screenshot praktikum 13/11.png>)

13. Hapus Artikel.![alt text](<screenshot praktikum 13/12.png>)

14. Performa Daftar Artikel.![alt text](<screenshot praktikum 13/13.png>)

15. Performa Dashboard.![alt text](<screenshot praktikum 13/14.png>)

16. Usability Testing.
1. Login
![alt text](<screenshot praktikum 13/15.1.jpeg>)
2. Buka Daftar Artikel
![alt text](<screenshot praktikum 13/15.2.png>)
3. Cari Artikel
![alt text](<screenshot praktikum 13/15.3.jpeg>)
4. Tambah Artikel
![alt text](<screenshot praktikum 13/15.4.jpeg>)
5. Ubah Artikel
![alt text](<screenshot praktikum 13/15.5.jpeg>)

## 11. Kesimpulan

Praktikum 13 bertujuan memastikan kualitas aplikasi Lab13Web melalui pengujian fungsional, debugging, evaluasi performa, dan usability testing.

Pengujian dilakukan untuk mengetahui apakah fitur aplikasi berjalan sesuai kebutuhan, menemukan kemungkinan kesalahan, mengukur performa halaman, serta mengetahui kemudahan penggunaan aplikasi.

Hasil akhir pengujian dan rekomendasi perbaikan didokumentasikan dalam laporan Praktikum 13 beserta bukti screenshot.

---

**Universitas Pelita Bangsa**  
**Program Studi S1 Teknik Informatika**  
**2026**
