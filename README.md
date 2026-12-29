# PRAKTIKUM 13 – TESTING, DEBUGGING, EVALUASI PERFORMA DAN USABILITY 

### Pengujian Fungsional, Debugging, Audit Performa, Evaluasi Usability, dan Materi Tambahan Pagination AJAX

## A. IDENTITAS MAHASISWA
- Nama: Anggun Kusuma Wardani
- NIM: 312510045
- Kelas: I253A
- Mata Kuliah: Pemrograman Web
- Dosen Pengampu: Agung Nugroho, S.Kom., M.Kom.
- Praktikum: 13 – Testing, Debugging, Evaluasi Performa dan Usability
- Project yang diuji: Lab10Web

## B. DESKRIPSI DAN TUJUAN PRAKTIKUM

Praktikum 13 berfokus pada pemeriksaan kualitas aplikasi web yang telah dikembangkan pada praktikum sebelumnya. Kegiatan dilakukan pada project Lab10Web dengan menguji fungsi utama aplikasi, menemukan dan memperbaiki kesalahan, mengukur performa halaman, serta mengevaluasi kemudahan penggunaan aplikasi melalui skenario tugas pengguna.

Tujuan praktikum:
1. Menyusun skenario dan test case berdasarkan kebutuhan serta fungsi aplikasi.
2. Melaksanakan pengujian fungsional pada autentikasi, pengelolaan data, dan integrasi API.
3. Mengidentifikasi sumber kesalahan melalui pesan error, log, dan Browser Developer Tools.
4. Memperbaiki kesalahan dan menguji ulang fungsi yang terdampak.
5. Mengukur indikator performa dasar dan mengidentifikasi peluang optimasi.
6. Mengevaluasi usability melalui observasi tugas pengguna.
7. Menyusun rekomendasi perbaikan berdasarkan hasil pengujian.

## C. DASAR TEORI

1. Testing Aplikasi Web
Testing merupakan proses memeriksa apakah aplikasi berjalan sesuai kebutuhan dan spesifikasi. Pengujian dilakukan untuk menemukan kesalahan serta memastikan fitur aplikasi menghasilkan keluaran yang benar.
2. Pengujian Fungsional
Pengujian fungsional bertujuan memastikan setiap fitur bekerja sesuai fungsinya. Contohnya adalah pengujian login, logout, CRUD, validasi form, navigasi, dan pemanggilan API.
3. Pengujian Nonfungsional
Pengujian nonfungsional memeriksa karakteristik aplikasi, seperti performa, kompatibilitas, aksesibilitas, keamanan dasar, dan kemudahan penggunaan.
4. Test Case
Test case merupakan dokumen atau skenario yang berisi kondisi awal, langkah pengujian, data uji, hasil yang diharapkan, dan hasil aktual. Status PASS diberikan jika hasil aktual sesuai dengan hasil yang diharapkan. Status FAIL menunjukkan adanya ketidaksesuaian yang perlu dianalisis.
5. Debugging
Debugging adalah proses menemukan penyebab kesalahan dan memperbaikinya. Prosesnya dimulai dari mengulang kesalahan, memeriksa pesan error dan log, menelusuri kode terkait, melakukan perbaikan, kemudian menjalankan kembali pengujian.
6. Browser Developer Tools
Developer Tools merupakan fasilitas pada browser untuk memeriksa dan menganalisis aplikasi web. Tab Console digunakan untuk melihat error JavaScript, sedangkan tab Network digunakan untuk memeriksa request, response, status HTTP, payload, dan durasi permintaan.
7. Log PHP
Log PHP digunakan untuk mencatat informasi error yang terjadi saat aplikasi berjalan. Log membantu pengembang menemukan penyebab masalah tanpa harus menampilkan detail kesalahan kepada pengguna.
8. Evaluasi Performa
Evaluasi performa dilakukan untuk mengamati waktu respons, ukuran halaman, jumlah request, pemuatan gambar dan aset, serta request yang membutuhkan waktu paling lama. Lighthouse dapat digunakan sebagai alat bantu audit performa.
9. Evaluasi Usability
Usability berkaitan dengan efektivitas, efisiensi, dan kepuasan pengguna saat menyelesaikan tugas. Evaluasi dilakukan dengan meminta responden menjalankan skenario tertentu, kemudian mencatat keberhasilan, waktu penyelesaian, kesalahan, dan komentar.
10. Regression Testing
Regression testing merupakan pengujian ulang setelah perbaikan kode. Tujuannya memastikan perbaikan berhasil dan tidak menimbulkan masalah baru pada fitur lain yang sebelumnya sudah berjalan.
11. Pagination
Pagination merupakan teknik membagi data menjadi beberapa halaman agar data yang dikirim dalam satu respons lebih terbatas. Pada MySQL, pagination dapat menggunakan LIMIT dan OFFSET.
12. AJAX dan Fetch API
AJAX memungkinkan browser meminta data ke server tanpa memuat ulang seluruh halaman. Fetch API digunakan untuk mengirim request dan menerima respons dari endpoint. Dalam materi tambahan, data artikel dikirim dalam format JSON dan ditampilkan kembali menggunakan JavaScript.

## D. PERANGKAT DAN PERSIAPAN PENGUJIAN
1. Perangkat yang Digunakan Laptop atau komputer.
2. Visual Studio Code sebagai editor kode.
3. XAMPP sebagai web server dan database server.
4. PHP sebagai bahasa pemrograman server-side.
5. MySQL/MariaDB sebagai database.
6. Browser Google Chrome, Microsoft Edge, atau Firefox.
7. Browser Developer Tools untuk pemeriksaan Console dan Network.
8. Lighthouse untuk membantu audit performa.

2. Persiapan Lingkungan
1. Menjalankan Apache dan MySQL melalui XAMPP.
2. Membuka project Lab10Web pada Visual Studio Code.
3. Memastikan halaman utama aplikasi dapat diakses.
4. Memastikan tabel dan data uji tersedia pada database.
5. Menyiapkan akun uji, bukan menggunakan kredensial pribadi.
6. Menyiapkan akun administrator dan pengguna biasa jika aplikasi memiliki pembatasan role.
7. Membuka browser dan menyiapkan Developer Tools dengan tombol F12.
8. Mencatat browser, versi, sistem operasi, server, database, dan kondisi pengujian.
Alamat project:
http://localhost/Lab10Web/

## E. STRUKTUR FOLDER PROJECT

```text
Lab10Web/
├── api/
│   ├── artikel.php
│   └── artikel-list.php
├── assets/
│   └── js/
│       └── artikel-list.js
├── class/
│   ├── Database.php
│   └── Form.php
├── module/
│   ├── auth/
│   ├── dashboard/
│   ├── artikel/
│   ├── kategori/
│   └── user/
├── template/
├── screenshot/
│   ├── 74.png
│   ├── 75.png
│   ├── 76.png
│   ├── 77.png
│   ├── 78.png
│   ├── 79.png
│   ├── 80.png
│   ├── 81.png
│   ├── 82.png
│   ├── 83.png
│   ├── 84.png
│   ├── 85.png
│   ├── 86.png
│   ├── 87.png
│   ├── 88.png
│   ├── 89.png
│   ├── 90.png
│   ├── 91.png
│   ├── 92.png
│   ├── 93.png
│   ├── 94.png
│   ├── 95.png
│   ├── 96.png
│   ├── 97.png
│   ├── AJ-01.png
│   ├── AJ-02.png
│   ├── AJ-03.png
│   ├── AJ-04.png
│   ├── AJ-05.png
│   ├── AJ-06.png
│   ├── AJ-07.png
│   ├── AJ-08.png
│   ├── TC-01.png
│   ├── TC-02.png
│   ├── TC-03.png
│   ├── TC-04.png
│   ├── TC-05.png
│   ├── TC-06.png
│   ├── TC-07.png
│   ├── TC-08.png
│   ├── TC-09.png
│   └── TC-10.png
├── config.php
├── index.php
└── .htaccess
```

## F. PRAKTIK A – MENYUSUN TEST CASE

Pada tahap ini disusun minimal 10 test case yang mencakup autentikasi, akses halaman, pengelolaan data, dan integrasi API. Test case disesuaikan dengan fitur yang benar-benar tersedia pada aplikasi.

### 1. Daftar Test Case Berdasarkan Pelaksanaan

Berikut adalah 10 skenario pengujian yang tercatat pada laporan hasil praktikum.

| ID | Fitur | Langkah / Data Uji | Hasil yang Diharapkan |
|---|---|---|---|
| TC-01 | Login valid | Masukkan akun uji yang benar. | Berhasil masuk ke dashboard. |
| TC-02 | Login tidak valid | Masukkan password yang salah (`123`). | Login ditolak dan muncul pesan error. |
| TC-03 | Akses tanpa sesi | Buka URL dashboard melalui Incognito tanpa login. | Diarahkan ke halaman login atau akses ditolak. |
| TC-04 | Logout | Logout, tekan tombol Back, lalu refresh halaman. | Dashboard tidak dapat diakses kembali tanpa login. |
| TC-05 | Validasi form | Simpan artikel dengan form kosong. | Validasi muncul dan data tidak tersimpan. |
| TC-06 | Tambah data | Tambahkan artikel dengan judul "Artikel Uji" dan isi "Data percobaan". | Data tersimpan dan tampil. |
| TC-07 | Ubah data | Ubah judul menjadi "Artikel Uji Edit". | Perubahan berhasil disimpan. |
| TC-08 | Hapus data | Hapus "Artikel Uji Edit". | Data hilang dari daftar. |
| TC-09 | API berhasil | Kirim GET ke `/Lab10Web/api/artikel.php` dalam keadaan login. | Status 200 dan respons berformat JSON. |
| TC-10 | API gagal | Kirim method OPTIONS ke endpoint API. | Status 405 dan pesan error berformat JSON. |

## G. PRAKTIK B – MENJALANKAN PENGUJIAN FUNGSIONAL

Pengujian fungsional dilakukan dengan menjalankan aplikasi dan menguji setiap test case yang telah dibuat.
Langkah Kerja
1. Jalankan aplikasi Lab10Web dan login menggunakan akun uji.
2. Jalankan test case satu per satu sesuai urutan.
3. Gunakan data uji yang aman dan dapat dipulihkan.
4. Catat hasil aktual, status PASS/FAIL, bukti screenshot atau respons API, serta waktu pelaksanaan.
5. Jika terjadi kegagalan, catat langkah yang memicu masalah dan pesan error yang muncul.
6. Setelah perbaikan dilakukan, ulangi test case yang gagal dan test case lain yang mungkin terdampak.

### Hasil Pengujian

Hasil pengujian dicatat pada tabel Praktik A. Pengujian dinyatakan berhasil apabila hasil aktual sesuai dengan hasil yang diharapkan. Jika tidak sesuai, masalah dicatat untuk dianalisis pada tahap debugging.

![screenshot TC-01](screenshot/TC-01.png)
![screenshot TC-02](screenshot/TC-02.png)
![screenshot TC-03](screenshot/TC-03.png)
![screenshot TC-04](screenshot/TC-04.png)
![screenshot TC-05](screenshot/TC-05.png)
![screenshot TC-06](screenshot/TC-06.png)
![screenshot TC-07](screenshot/TC-07.png)
![screenshot TC-08](screenshot/TC-08.png)
![screenshot TC-09](screenshot/TC-09.png)
![screenshot TC-10](screenshot/TC-10.png)

## H. PRAKTIK C – DEBUGGING DENGAN BROWSER DAN PHP

Debugging dilakukan untuk menemukan penyebab kesalahan pada aplikasi melalui browser, log PHP, dan pemeriksaan kode.

### 1. Memeriksa Console dan Network

1. Buka halaman aplikasi.
2. Tekan F12, lalu pilih tab Console.
3. Ulangi tindakan yang bermasalah.
4. Perhatikan error JavaScript, file yang gagal dimuat, dan pesan peringatan.
5. Pilih tab Network. Aktifkan Preserve log jika diperlukan.
6. Ulangi tindakan yang bermasalah.
7. Periksa request yang gagal, meliputi URL, HTTP method, status code, payload, response, dan durasi.
8. Untuk endpoint API, pastikan response benar-benar JSON, bukan halaman HTML atau redirect yang tidak diharapkan.

![screenshot 74](screenshot/74.png)

![screenshot 75](screenshot/75.png)

![screenshot 76](screenshot/76.png)

### 2. Pemeriksaan Error Berdasarkan Status

### Pemeriksaan Error dan Debugging

| Gejala | Pemeriksaan Awal |
|---|---|
| 404 Not Found | Periksa URL, route, nama file, dan konfigurasi rewrite. |
| 401 Unauthorized | Periksa status login, session, dan autentikasi API. |
| 403 Forbidden | Periksa hak akses/role dan aturan otorisasi. |
| 500 Internal Server Error | Periksa log PHP/server, query, dan pemanggilan fungsi. |
| CORS Error | Periksa origin dan konfigurasi CORS jika frontend dan API berbeda origin. |
| JSON Parse Error | Periksa response mentah dan pastikan tidak ada warning PHP atau HTML sebelum JSON. |

### 3. Memeriksa Log PHP

Pada lingkungan pengembangan, pencatatan error dapat diaktifkan sementara melalui konfigurasi berikut:

```
ini_set('display_errors', '1');
ini_set('log_errors', '1');
error_reporting(E_ALL);
```
Periksa file log PHP atau log web server sesuai konfigurasi instalasi. Setelah debugging selesai, matikan display_errors pada lingkungan produksi dan pertahankan pencatatan log yang aman.

### 4. Teknik Debugging

1. Reproduksi: pastikan kesalahan dapat diulang dengan langkah yang sama.
2. Isolasi: tentukan apakah sumber masalah berada di browser, route, PHP, database, atau API.
3. Inspeksi: gunakan Console, Network, log, dan pemeriksaan nilai variabel.
4. Hipotesis: rumuskan penyebab yang paling mungkin sebelum mengubah kode.
5. Perbaikan: ubah bagian yang relevan dan hindari perubahan yang tidak diperlukan.
6. Verifikasi: jalankan kembali test case awal dan regression test.

## I. PRAKTIK D – AUDIT PERFORMA HALAMAN

Audit performa dilakukan pada minimal dua halaman aplikasi, misalnya halaman login dan dashboard/daftar data.
Langkah Kerja

1. Pilih minimal dua halaman dari aplikasi.
2. Buka Developer Tools, pilih tab Network, lalu lakukan reload halaman.
3. Catat jumlah request, ukuran transfer, resource terbesar, dan request dengan durasi paling lama.
4. Jalankan Lighthouse melalui panel Lighthouse pada Developer Tools jika tersedia.
5. Pilih kategori Performance dan jalankan audit pada kondisi yang sama untuk setiap halaman.
6. Catat hasil audit dan rekomendasi yang relevan.
7. Terapkan minimal satu perbaikan yang aman.
8. Lakukan pengukuran ulang dan bandingkan hasil sebelum dan sesudah perbaikan.

### Hasil Audit Performa Halaman Data User

Pengukuran pada laporan praktikum membandingkan halaman Data User sebelum dan sesudah optimasi. 

| Indikator | Sebelum Optimasi | Sesudah Optimasi |
|---|---:|---:|
| Jumlah data user | 1 | 4 |
| Jumlah request | 2 | 1 |
| Transferred size | 34,0 kB | 4,5 kB |
| Resource paling besar | `favicon.ico` (31,2 kB) | `index` (4,5 kB) |
| Request paling lambat | `favicon.ico` (18 ms) | `index` (50 ms) |
| Skor Lighthouse | 100 | 100 |

Analisis Hasil Audit
- Jumlah request berkurang dari 2 menjadi 1.
- Ukuran transfer turun dari 34,0 kB menjadi 4,5 kB.
- Sebelum optimasi, favicon.ico berukuran 31,2 kB mendominasi transfer halaman.
- Setelah optimasi, resource terbesar adalah dokumen index dengan ukuran 4,5 kB.
- Request paling lambat berubah dari favicon.ico (18 ms) menjadi index (50 ms). Karena itu, waktu request paling lambat tidak mengalami penurunan berdasarkan angka yang tercatat.
- Skor Lighthouse tetap 100 sebelum dan sesudah optimasi.
Hasil tersebut menunjukkan ukuran transfer dan jumlah request membaik, sementara skor Lighthouse tetap maksimal. Namun, durasi request paling lambat sesudah optimasi tercatat lebih tinggi, sehingga metrik ini tetap perlu diperhatikan.
Contoh Peluang Optimasi
- Mengompres dan mengubah ukuran gambar sesuai kebutuhan tampilan.
- Menghindari pemuatan library atau file JavaScript yang tidak digunakan.
- Meminimalkan request yang tidak diperlukan dan menggunakan cache untuk aset statis bila sesuai.
- Memeriksa query database yang lambat dan mengambil hanya kolom/data yang dibutuhkan.
- Menggunakan pagination untuk daftar data yang besar.
- Memastikan aset statis memiliki ukuran wajar dan tidak menghambat render halaman.

![screenshot 78](screenshot/78.png)
![screenshot 79](screenshot/79.png)

Ringkasan Perbandingan

Berdasarkan data audit, transferred size berkurang sebesar 29,5 kB, dari 34,0 kB menjadi 4,5 kB. Jumlah request juga berkurang satu request, sedangkan skor Lighthouse tetap 100. Waktu request paling lambat tercatat meningkat dari 18 ms menjadi 50 ms; angka ini tidak boleh disimpulkan sebagai peningkatan kecepatan.

## J. PRAKTIK E – EVALUASI USABILITY

Evaluasi usability dilakukan kepada minimal tiga responden. Responden dapat berasal dari teman sekelas. Responden diminta menjalankan tugas tanpa diberikan petunjuk langkah demi langkah. Gunakan akun dan data uji yang telah disiapkan.

### 1. Skenario Evaluasi
Contoh tugas yang dapat diberikan kepada responden:
1. Membuka halaman aplikasi dan menemukan menu login.
2. Melakukan login menggunakan akun uji.
3. Menemukan halaman daftar data.
4. Menambahkan data baru melalui formulir.
5. Mengubah data yang telah tersedia.
6. Menemukan dan menggunakan fitur pencarian jika tersedia.
7. Melakukan logout.
Sesuaikan tugas dengan fitur yang benar-benar tersedia pada aplikasi.

### 2. Hasil Pengujian Tugas Responden

Tiga responden menjalankan tugas U-01 sampai U-05. Seluruh responden berhasil menyelesaikan tugas tanpa kesalahan atau komentar yang dicatat.

| Responden | Tugas | Hasil | Waktu | Kesalahan / Komentar |
|---|---|---|---|---|
| Kensha | U-01 s.d. U-05 | Berhasil | 53 detik | Tidak ada |
| Marisa | U-01 s.d. U-05 | Berhasil | 55 detik | Tidak ada |
| Nabila | U-01 s.d. U-05 | Berhasil | 57 detik | Tidak ada |

### 3. Hasil Kuesioner Usability

Kuesioner menggunakan skala 1–5 dengan enam pernyataan. Nilai yang tercatat pada laporan adalah:

| Pernyataan | Kensha | Marisa | Nabila |
|---|---:|---:|---:|
| Memahami struktur navigasi aplikasi | 5 | 5 | 5 |
| Label menu dan tombol mudah dipahami | 5 | 4 | 5 |
| Formulir mudah diisi dan memberi umpan balik jelas | 4 | 5 | 3 |
| Dapat menyelesaikan tugas tanpa banyak bantuan | 4 | 5 | 4 |
| Tampilan aplikasi konsisten | 5 | 5 | 4 |
| Nyaman menggunakan aplikasi | 5 | 5 | 5 |
| **Total nilai** | **28** | **29** | **26** |

Rata-rata keseluruhan dihitung dari jumlah seluruh nilai dibagi jumlah penilaian:

(28 + 29 + 26) / 18 = 4,61

Dengan demikian, rata-rata usability adalah 4,61 dari 5. Nilai tertinggi (5,00) terdapat pada pemahaman navigasi dan kenyamanan menggunakan aplikasi. Nilai terendah pada aspek kemudahan pengisian formulir dan kejelasan umpan balik adalah 4,00. Aspek formulir menjadi prioritas perbaikan usability. Hasil tiga responden ini belum mewakili seluruh pengguna aplikasi.

### 4. Rekomendasi dari Evaluasi Usability
Perjelas formulir dan umpan balik setelah pengguna mengirim data, misalnya dengan label yang mudah dipahami serta pesan validasi atau konfirmasi yang terlihat. Pertahankan struktur navigasi dan konsistensi tampilan yang memperoleh penilaian tinggi.

## K. MATERI TAMBAHAN – PAGINATION DAN PENCARIAN DATA BERBASIS AJAX

Materi tambahan diterapkan pada project Lab10Web menggunakan entitas artikel dengan kolom id, judul, dan isi. Fitur ini menggabungkan pagination pada sisi server dengan pencarian asynchronous menggunakan Fetch API/AJAX.

### 1. Tujuan Pembelajaran

1. Memahami pagination pada sisi server dan penggunaan LIMIT serta OFFSET.
2. Menerapkan pencarian data tanpa reload seluruh halaman.
3. Menggabungkan pencarian dan pagination agar nomor halaman kembali ke awal ketika kata kunci berubah.
4. Menangani kondisi data kosong, input tidak valid, dan kegagalan request.
5. Menggunakan prepared statement dan menampilkan data secara aman.

### 2. Konsep Pagination dan AJAX
Pagination membatasi jumlah record yang dikirim dalam satu respons. Jika satu halaman menampilkan 10 record, halaman kedua mengambil record berikutnya.

```
OFFSET = (nomor_halaman - 1) × jumlah_data_per_halaman
```

### 3. Method Pencarian Artikel
Menambahkan method searchArtikel() pada class Database. Method menggunakan prepared statement untuk menghitung jumlah artikel yang cocok dan mengambil data berdasarkan kata kunci, halaman, serta jumlah data per halaman.

### 4. Endpoint API

Membuat api/artikel-list.php sebagai endpoint yang menerima parameter pencarian dan pagination. Endpoint mengembalikan respons JSON dengan properti:

- success: status keberhasilan request.
- data: daftar artikel.
- pagination: informasi halaman, jumlah data per halaman, dan total data.

### 5. Halaman Daftar Artikel

Membuat module/artikel/index.php yang berisi kolom pencarian, status pemuatan, daftar artikel, dan navigasi pagination. Pengembangan tambahan dapat menyediakan pilihan jumlah data dan pengurutan.

### 6. JavaScript Fetch API

Membuat assets/js/artikel-list.js untuk mengirim request ke endpoint, membaca respons JSON, menampilkan artikel, dan memperbarui navigasi tanpa reload penuh.

### 7. Debounce

Pencarian menggunakan jeda sebelum request dijalankan. Ketika kata kunci berubah, nomor halaman dikembalikan ke halaman pertama agar hasil pencarian tidak menunjuk halaman yang sudah tidak tersedia.

### 8. Hasil Pengujian Pagination dan Pencarian AJAX

| ID | Skenario | Hasil yang Diharapkan |
|---|---|---|
| AJ-01 | Halaman pertama | Maksimal 10 data tampil dan informasi halaman benar. |
| AJ-02 | Halaman berikutnya | Data berubah tanpa reload penuh. |
| AJ-03 | Halaman sebelumnya | Kembali ke halaman sebelumnya. |
| AJ-04 | Pencarian cocok | Hanya data yang sesuai kata kunci ditampilkan. |
| AJ-05 | Pencarian tidak cocok | Pesan "Artikel tidak ditemukan" ditampilkan. |
| AJ-06 | Pencarian dari halaman akhir | Hasil pencarian dimulai dari halaman pertama. |
| AJ-07 | Input kosong | Seluruh data ditampilkan kembali dengan pagination. |
| AJ-08 | Request gagal | Pesan kesalahan tampil dan aplikasi tidak crash. |

![screenshot AJ-01](screenshot/AJ-01.png)

![screenshot AJ-02](screenshot/AJ-02.png)

![screenshot AJ-03](screenshot/AJ-03.png)

![screenshot AJ-04](screenshot/AJ-04.png)

![screenshot AJ-05](screenshot/AJ-05.png)

![screenshot AJ-06](screenshot/AJ-06.png)

![screenshot AJ-07](screenshot/AJ-07.png)

![screenshot AJ-08](screenshot/AJ-08.png)


### 9. Pemeriksaan Developer Tools

1. Pastikan request mengarah ke artikel-list.php.
2. Periksa query string q dan page.
3. Periksa status HTTP dan respons JSON dengan success, data, dan pagination.
4. Pastikan debounce mengurangi request berlebihan.
5. Pastikan data ditampilkan sebagai teks menggunakan textContent.
6. Pastikan Console tidak menunjukkan error JavaScript.

## L. KENDALA DAN SOLUSI

Berikut beberapa kendala yang mungkin ditemukan selama pengujian aplikasi beserta pemeriksaan dan solusi yang dapat dilakukan.

| Kendala | Kemungkinan Penyebab | Solusi |
|---|---|---|
| Login tidak berhasil | Data akun salah atau proses autentikasi bermasalah. | Periksa akun uji, query, dan log PHP. |
| Halaman menampilkan 404 | URL atau route tidak terdaftar. | Periksa URL, whitelist route, dan `.htaccess`. |
| Status 401 | Session tidak tersedia atau sudah berakhir. | Periksa proses login dan session. |
| Status 403 | Hak akses tidak sesuai. | Periksa role dan aturan otorisasi. |
| Status 500 | Kesalahan PHP atau query database. | Periksa log PHP dan server. |
| API gagal dibaca sebagai JSON | Respons berisi HTML atau warning PHP. | Periksa response mentah dan output endpoint. |
| JavaScript error | Kesalahan kode atau elemen HTML tidak ditemukan. | Periksa Console dan selector elemen. |
| Halaman lambat | Resource terlalu besar atau request berlebihan. | Periksa Network dan lakukan optimasi. |
| Pengguna kesulitan menemukan menu | Navigasi atau label kurang jelas. | Perbaiki susunan menu dan kejelasan label. |

**Catatan:** Tambahkan kendala yang benar-benar dialami selama pengerjaan beserta solusi yang telah dilakukan.

---

## M. ANALISIS TEMUAN DAN REKOMENDASI

Laporan hasil praktikum mencatat empat temuan yang perlu ditindaklanjuti.

| No. | Temuan | Dampak bagi Pengguna | Prioritas | Rekomendasi |
|---|---|---|---|---|
| 1 | Route `user/index` belum termasuk halaman yang wajib login. | Nama dan email pengguna berisiko terlihat oleh orang yang belum login. | Tinggi | Tambahkan `user/index` ke `$protectedRoutes`, lalu uji melalui Incognito. |
| 2 | Link Kembali masih menggunakan path lama `/lab10_php_oop/`. | Pengguna diarahkan ke halaman Not Found. | Sedang | Ubah link menjadi `/Lab10Web/user/index`. |
| 3 | Daftar user belum memiliki pagination dan pencarian. | Data sulit dicari dan halaman berpotensi semakin berat ketika jumlah data bertambah. | Sedang | Terapkan pagination dan pencarian AJAX. |
| 4 | `favicon.ico` berukuran 31,2 kB mendominasi transfer 34,0 kB pada halaman Data User sebelum optimasi. | Ada data yang diunduh tetapi tidak mendukung fungsi utama aplikasi. | Rendah | Gunakan favicon kosong atau ikon berukuran lebih kecil. |

Temuan pertama merupakan prioritas tertinggi karena berkaitan dengan pembatasan akses dan perlindungan data pengguna. Temuan kedua perlu diperbaiki agar navigasi tidak mengarah ke URL yang sudah tidak sesuai. Pagination dan pencarian AJAX disarankan untuk memudahkan pencarian data ketika jumlah record bertambah. Optimasi favicon membantu mengurangi ukuran transfer halaman.

## N. KESIMPULAN
Berdasarkan hasil Praktikum 13, telah disusun 10 test case untuk menguji login, session, validasi form, pengelolaan artikel, dan endpoint API. Laporan hasil mencatat skenario serta hasil yang diharapkan; status aktual PASS/FAIL per test case belum dirinci sehingga perlu ditambahkan berdasarkan bukti pengujian.

Pada audit halaman Data User, jumlah request berkurang dari 2 menjadi 1 dan ukuran transfer turun dari 34,0 kB menjadi 4,5 kB. Skor Lighthouse tercatat tetap 100. Namun, request paling lambat berubah dari 18 ms menjadi 50 ms sehingga aspek durasi request masih perlu diperhatikan.

Evaluasi usability terhadap tiga responden menunjukkan seluruh responden berhasil menyelesaikan tugas U-01 sampai U-05 dalam 53–57 detik tanpa kesalahan atau komentar. Rata-rata kuesioner mencapai 4,61 dari 5. Aspek formulir dan kejelasan umpan balik menjadi prioritas perbaikan.

Analisis juga menemukan masalah perlindungan route user/index, link Kembali yang masih memakai path lama, belum tersedianya pagination dan pencarian pada daftar user, serta ukuran favicon yang terlalu besar. Rekomendasi perbaikan disusun berdasarkan tingkat prioritas, terutama mengamankan route yang wajib login.

Dengan demikian, pengujian, debugging, audit performa, dan evaluasi usability membantu mengidentifikasi kondisi aplikasi Lab10Web secara lebih terukur serta menentukan perbaikan yang perlu dilakukan.

## O. PERTANYAAN REFLEKSI

1. Apa perbedaan pengujian fungsional dan nonfungsional? Berikan contoh dari aplikasi Anda.
Pengujian fungsional memeriksa apakah fitur aplikasi bekerja sesuai fungsi yang ditentukan. Contohnya menguji login, logout, tambah data, ubah data, hapus data, dan pemanggilan API. Pengujian nonfungsional memeriksa kualitas aplikasi, seperti kecepatan halaman, kompatibilitas, keamanan dasar, dan kemudahan penggunaan.

2. Mengapa test case perlu memiliki hasil yang diharapkan dan hasil aktual?
Hasil yang diharapkan menjadi acuan keberhasilan suatu pengujian, sedangkan hasil aktual menunjukkan kondisi yang benar-benar terjadi. Keduanya diperlukan agar penguji dapat menentukan apakah fitur berjalan sesuai kebutuhan dan mengidentifikasi ketidaksesuaian.

3. Bagaimana Anda membedakan masalah pada frontend, backend, database, dan API?
Masalah frontend dapat diperiksa melalui tampilan, Console, dan kode JavaScript. Masalah backend dapat ditelusuri melalui proses PHP dan log server. Masalah database dapat diperiksa melalui koneksi, struktur tabel, query, dan data. Masalah API dapat diperiksa melalui URL endpoint, status HTTP, payload, serta response pada tab Network.

4. Mengapa error detail tidak sebaiknya ditampilkan kepada pengguna pada lingkungan produksi?
Detail error dapat mengungkap informasi internal aplikasi, seperti lokasi file, struktur database, atau konfigurasi server. Informasi tersebut berpotensi disalahgunakan. Karena itu, detail error sebaiknya dicatat dalam log, sedangkan pengguna menerima pesan kesalahan yang umum dan aman.

5. Apa indikator performa yang paling relevan untuk halaman yang Anda uji? Jelaskan alasannya.
Indikator yang relevan antara lain waktu pemuatan halaman, jumlah request, ukuran transfer, resource terbesar, dan request dengan durasi paling lama. Indikator tersebut membantu mengetahui bagian yang menyebabkan halaman lambat dan menentukan optimasi yang diperlukan.

6. Temuan usability apa yang paling menghambat responden dan bagaimana Anda akan memperbaikinya?
Jawaban disesuaikan dengan hasil observasi responden. Contohnya, apabila responden kesulitan menemukan menu tertentu, perbaikan dapat dilakukan dengan memperjelas nama menu, memperbaiki posisi navigasi, dan membuat tampilan lebih konsisten.

7. Mengapa pengujian ulang diperlukan setelah perbaikan kode?
Pengujian ulang diperlukan untuk memastikan perbaikan berhasil dan tidak menimbulkan masalah baru pada fitur lain. Pengujian terhadap fungsi yang berkaitan disebut regression testing.