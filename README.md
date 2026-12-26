# PRAKTIKUM 10 – PHP OOP DAN FRAMEWORK MODULAR

### Object Oriented Programming, Form Dinamis, Database, CRUD, dan Routing

---

## A. IDENTITAS MAHASISWA

- **Nama:** Anggun Kusuma Wardani
- **NIM:** 312510045
- **Kelas:** I253A
- **Mata Kuliah:** Pemrograman Web
- **Dosen Pengampu:** Agung Nugroho, S.Kom., M.Kom.
- **Praktikum:** 10 – PHP OOP dan Framework Modular

---

## B. TUJUAN PRAKTIKUM

Tujuan dari pelaksanaan Praktikum 10 adalah:

1. Memahami konsep Object Oriented Programming (OOP) dalam PHP.
2. Memahami pengertian class, object, property, dan method.
3. Membuat class menggunakan constructor dan method.
4. Memahami penggunaan enkapsulasi pada PHP.
5. Membuat form dinamis menggunakan class PHP.
6. Memahami penggunaan berbagai jenis input pada form.
7. Membuat class Database untuk mengelola koneksi dan operasi database.
8. Memahami penggunaan prepared statement untuk menjalankan query database.
9. Mengintegrasikan class Form dan Database dalam aplikasi.
10. Membuat aplikasi CRUD dengan struktur program modular.
11. Menerapkan routing menggunakan file `index.php`.
12. Memisahkan tampilan aplikasi menggunakan template header, sidebar, dan footer.
13. Mengembangkan aplikasi dengan fitur pengelolaan data User dan Kategori.

---

## C. DASAR TEORI

### 1. Object Oriented Programming (OOP)

Object Oriented Programming atau pemrograman berorientasi objek merupakan pendekatan pemrograman yang menggunakan objek sebagai dasar penyusunan program. OOP memungkinkan program dibuat dengan mengelompokkan data dan fungsi ke dalam satu kesatuan.

Dengan OOP, kode program menjadi lebih terstruktur, dapat digunakan kembali, dan lebih mudah dikembangkan.

### 2. Class

Class merupakan cetak biru atau rancangan untuk membuat objek. Di dalam class terdapat property dan method yang menentukan data serta perilaku objek.

Contohnya, class `Mahasiswa` dapat memiliki property berupa NIM, nama, dan program studi, serta method untuk menampilkan dan mengubah data mahasiswa.

### 3. Object

Object merupakan hasil atau instance dari sebuah class. Setiap objek memiliki data masing-masing meskipun dibuat dari class yang sama.

Sebagai contoh, beberapa objek mahasiswa dapat dibuat menggunakan class `Mahasiswa`, tetapi setiap objek memiliki NIM, nama, dan program studi yang berbeda.

### 4. Property dan Method

Property merupakan variabel yang berada di dalam class dan digunakan untuk menyimpan data objek.

Method merupakan function yang berada di dalam class dan digunakan untuk menjalankan suatu proses atau perilaku objek.

### 5. Constructor

Constructor merupakan method khusus yang dijalankan secara otomatis ketika sebuah objek dibuat. Dalam PHP, constructor ditulis menggunakan `__construct()`.

Constructor biasanya digunakan untuk memberikan nilai awal pada property objek.

### 6. Enkapsulasi

Enkapsulasi merupakan konsep OOP yang digunakan untuk mengatur akses terhadap property dan method dalam sebuah class.

PHP menyediakan beberapa access modifier, yaitu:

- `public`: dapat diakses dari luar class.
- `private`: hanya dapat diakses dari dalam class.
- `protected`: dapat diakses dari class itu sendiri dan class turunannya.

### 7. Form Dinamis

Form dinamis merupakan formulir yang elemen input-nya dibuat melalui program sehingga jenis dan jumlah input dapat disesuaikan dengan kebutuhan.

Dalam PHP, form dapat dibuat menggunakan class dan method untuk menghasilkan berbagai jenis input, seperti text, textarea, select, radio, checkbox, password, dan date.

### 8. Database

Database merupakan tempat penyimpanan data yang disusun secara terstruktur sehingga dapat dikelola dan diakses melalui aplikasi.

Pada praktikum ini, database MySQL digunakan untuk menyimpan data pengguna yang dikelola melalui aplikasi PHP.

### 9. Class Database

Class Database merupakan class yang dibuat untuk mengelola hubungan antara aplikasi dengan database.

Class ini dapat memiliki method untuk melakukan koneksi, mengambil data, menambahkan data, mengubah data, dan menghapus data.

### 10. Prepared Statement

Prepared statement merupakan teknik menjalankan query SQL dengan memisahkan perintah SQL dari nilai data yang dimasukkan.

Penggunaan prepared statement membantu mencegah SQL Injection karena nilai masukan diproses sebagai parameter, bukan langsung digabungkan ke dalam perintah SQL.

### 11. CRUD

CRUD merupakan empat operasi utama dalam pengelolaan data, yaitu:

- **Create:** Menambahkan data baru.
- **Read:** Menampilkan data yang tersimpan.
- **Update:** Mengubah data yang sudah tersimpan.
- **Delete:** Menghapus data dari database.

### 12. Routing

Routing merupakan mekanisme untuk menentukan halaman yang akan ditampilkan berdasarkan alamat URL yang diakses pengguna.

Pada praktikum ini, routing dilakukan melalui file `index.php` menggunakan daftar rute yang telah ditentukan. Dengan demikian, halaman User dan Kategori dapat diakses melalui satu file utama.

### 13. Template

Template merupakan bagian tampilan yang digunakan bersama oleh beberapa halaman aplikasi.

Pada praktikum ini, template dipisahkan menjadi header, sidebar, dan footer agar tampilan aplikasi lebih konsisten serta mengurangi pengulangan kode.

---

## D. PERANGKAT YANG DIGUNAKAN

1. Laptop atau komputer.
2. Visual Studio Code sebagai text editor.
3. XAMPP sebagai web server dan database server.
4. PHP sebagai bahasa pemrograman server-side.
5. MySQL sebagai sistem pengelola database.
6. phpMyAdmin untuk mengelola database.
7. Browser untuk menjalankan dan menguji aplikasi.

---

## E. STRUKTUR FOLDER PROJECT

Project Praktikum 10 dibuat dengan nama `lab10_php_oop` dan disimpan di dalam direktori `htdocs` XAMPP.

Berikut struktur folder utama berdasarkan pengerjaan project:

```text
lab10_php_oop/
│
├── class/
│   ├── Database.php
│   └── Form.php
│
├── module/
│   ├── kategori/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   │
│   └── user/
│       ├── index.php
│       ├── tambah.php
│       ├── ubah.php
│       └── hapus.php
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── screenshot/
│   ├── 01.png
│   ├── 02.png
│   ├── 03.png
│   ├── 04.png
│   ├── 05.png
│   ├── 06.png
│   ├── 07.png
│   ├── 08.png
│   ├── 09.png
│   ├── 10.png
│   ├── 11.png
│   ├── 12.png
│   ├── 13.png
│   ├── 14.png
│   ├── 15.png
│   └── 16.png
│
├── .htaccess
├── config.php
├── index.php
├── form_input.php
├── mobil.php
├── proses_form.php
├── test_database.php
├── produk.php
├── proses_artikel.php
├── proses_form.php
├── test_artikel.php
└── artikel_form.php
```

### Keterangan Struktur Folder

- **class/** digunakan untuk menyimpan class PHP, seperti `Database.php` dan `Form.php`.
- **module/** digunakan untuk mengelompokkan halaman aplikasi berdasarkan fitur.
- **module/user/** berisi halaman pengelolaan data User, seperti menampilkan, menambahkan, mengubah, dan menghapus data.
- **module/kategori/** berisi halaman pengelolaan data Kategori.
- **template/** digunakan untuk menyimpan bagian tampilan yang digunakan bersama, yaitu header, sidebar, dan footer.
- **screenshot/** digunakan untuk menyimpan bukti hasil pengerjaan praktikum.
- **config.php** digunakan untuk menyimpan konfigurasi koneksi database.
- **index.php** merupakan file utama yang mengatur routing aplikasi.
- **form_input.php** digunakan untuk menguji pembuatan form dinamis.
- **proses_form.php** digunakan untuk memproses data yang dikirim melalui form.
- **mobil.php** digunakan untuk contoh penerapan class dan object.
- **test_database.php** digunakan untuk menguji koneksi dan fungsi database.
- **produk.php** digunakan untuk latihan pengembangan class Produk.
- **artikel_form.php** digunakan untuk latihan form artikel.
- **.htaccess** digunakan untuk mengatur URL Rewrite.

---

## F. LANGKAH KERJA PRAKTIKUM

### 1. Persiapan XAMPP

Menjalankan aplikasi XAMPP, kemudian mengaktifkan Apache dan MySQL agar web server dan database server dapat digunakan.

### 2. Membuat Folder Project

Membuat folder `lab10_php_oop` di dalam direktori `htdocs` XAMPP.

Lokasi folder:

```text
C:\xampp\htdocs\lab10_php_oop
```

Project dapat diakses melalui browser menggunakan alamat:

```text
http://localhost/lab10_php_oop/
```

### 3. Membuat Class dan Object

Membuat class PHP dengan nama `Mahasiswa` yang memiliki property NIM, nama, dan program studi.

Selanjutnya membuat constructor untuk memberikan nilai awal pada setiap property serta method untuk menampilkan dan mengubah program studi mahasiswa.

### 4. Membuat Form Dinamis

Membuat class `Form` yang digunakan untuk menghasilkan elemen formulir secara dinamis.

Class tersebut dikembangkan agar dapat membuat berbagai jenis input, seperti text, textarea, select, radio, checkbox, password, dan date.

### 5. Membuat Proses Form

Membuat file `form_input.php` untuk menampilkan formulir dan `proses_form.php` untuk menerima serta memproses data yang dikirim menggunakan metode POST.

Pengujian dilakukan dengan mengisi berbagai jenis input untuk memastikan data dapat diterima dan ditampilkan dengan benar.

### 6. Membuat Database

Membuat database MySQL melalui phpMyAdmin dan menyiapkan tabel `users` untuk menyimpan data pengguna.

Database yang digunakan pada latihan Database adalah `latihan_oop`, dengan tabel `users` yang memiliki kolom ID, nama, dan email.

### 7. Membuat Class Database

Membuat file `Database.php` untuk mengatur koneksi aplikasi PHP dengan database.

Class Database dikembangkan untuk menjalankan operasi pengambilan, penambahan, pengubahan, dan penghapusan data.

### 8. Menguji Koneksi Database

Membuat file `test_database.php` untuk menguji apakah aplikasi PHP berhasil terhubung dengan database.

Pengujian juga dilakukan dengan menjalankan operasi pengambilan dan penambahan data.

### 9. Membuat Struktur Aplikasi Modular

Membuat folder `class`, `module`, dan `template` untuk memisahkan kode program berdasarkan fungsi masing-masing.

Class diletakkan pada folder `class`, halaman aplikasi dikelompokkan ke dalam folder `module`, sedangkan tampilan umum disimpan di folder `template`.

### 10. Membuat Template Aplikasi

Membuat file `header.php`, `sidebar.php`, dan `footer.php`.

Ketiga file tersebut digunakan bersama oleh halaman aplikasi agar struktur tampilan lebih konsisten dan tidak perlu ditulis ulang pada setiap halaman.

### 11. Membuat Routing

Membuat file `index.php` sebagai router utama aplikasi.

Routing menggunakan array `$routes` untuk mendaftarkan halaman yang dapat diakses. Setiap alamat URL diperiksa terlebih dahulu sebelum file halaman dipanggil.

Rute yang diterapkan meliputi halaman User dan Kategori. Jika halaman tidak terdaftar, aplikasi menampilkan pesan 404.

### 12. Mengintegrasikan CRUD User

Mengintegrasikan class Database dengan halaman User.

Fitur yang dibuat meliputi:

- Menampilkan seluruh data User.
- Menambahkan data User.
- Mengubah data User.
- Menghapus data User.

### 13. Mengembangkan Modul Kategori

Membuat modul Kategori yang terdiri dari halaman index, tambah, dan ubah.

Modul ini didaftarkan ke dalam array routing pada file `index.php` agar dapat diakses melalui alamat URL yang telah ditentukan.

### 14. Menguji Aplikasi

Menjalankan aplikasi melalui browser menggunakan localhost.

Pengujian dilakukan untuk memastikan halaman utama dapat dibuka, navigasi dapat digunakan, routing berjalan, dan fitur pengelolaan data dapat dijalankan sesuai fungsinya.

---

## G. LATIHAN, TUGAS PRAKTIKUM DAN DOKUMENTASI

### 1. Latihan 1 – Membuat Class Mahasiswa

Pada latihan pertama dibuat class `Mahasiswa` yang digunakan untuk menyimpan dan mengelola informasi mahasiswa.

Class ini memiliki tiga property, yaitu NIM, nama, dan program studi. Selain itu, dibuat constructor untuk mengisi nilai awal serta method untuk menampilkan data dan mengubah program studi.

**Pengerjaan:**

Membuat file `mahasiswa.php`, kemudian mendefinisikan class `Mahasiswa` beserta property dan method-nya.

**Kode Program:**

```php
<?php

class Mahasiswa {
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi) {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData() {
        echo "NIM: " . $this->nim . "<br>";
        echo "Nama: " . $this->nama . "<br>";
        echo "Program Studi: " . $this->programStudi . "<br>";
    }

    public function ubahProgramStudi($programStudiBaru) {
        $this->programStudi = $programStudiBaru;
    }
}

// Membuat objek mahasiswa
$mahasiswa1 = new Mahasiswa("312510045", "Anggun", "Informatika");
$mahasiswa2 = new Mahasiswa("312510046", "Marisa", "Sistem Informasi");
$mahasiswa3 = new Mahasiswa("312510047", "Kensha", "Teknik Komputer");

// Menampilkan data
$mahasiswa1->tampilkanData();

echo "<hr>";

$mahasiswa2->tampilkanData();

echo "<hr>";

$mahasiswa3->tampilkanData();

?>
```

**Penjelasan:**

Class `Mahasiswa` digunakan sebagai rancangan untuk membuat objek mahasiswa. Property dibuat menggunakan access modifier `private` agar tidak dapat diakses secara langsung dari luar class.

Constructor digunakan untuk memberikan nilai awal pada setiap objek. Method `tampilkanData()` digunakan untuk menampilkan informasi mahasiswa, sedangkan `ubahProgramStudi()` digunakan untuk mengubah program studi.

**Hasil yang Diharapkan:**

Tiga objek mahasiswa berhasil dibuat dengan data yang berbeda. Setiap objek memiliki data masing-masing meskipun berasal dari class yang sama.

**Bukti Screenshot:**

![screenshot 01](screenshot/01.png)

### 2. Latihan 2 – Membuat Form Dinamis

Pada latihan kedua dibuat class `Form` yang berfungsi untuk menghasilkan formulir secara dinamis.

Form dapat menghasilkan berbagai jenis input berdasarkan parameter yang diberikan, seperti text, textarea, select, radio, checkbox, password, dan date.

**Pengerjaan:**

Membuat class `Form` yang memiliki method untuk menambahkan field dan menampilkan formulir.

File yang digunakan meliputi `Form.php`, `form_input.php`, dan `proses_form.php`.

**Penjelasan:**

Method `addField()` digunakan untuk menambahkan elemen input ke dalam formulir. Selanjutnya, method `displayForm()` digunakan untuk menampilkan seluruh elemen formulir yang telah ditambahkan.

Pengujian dilakukan dengan memasukkan data melalui berbagai jenis input dan mengirimkannya menggunakan metode POST.

**Hasil yang Diharapkan:**

Form dinamis berhasil dibuat dan dapat menampilkan berbagai jenis elemen input. Data yang dimasukkan dapat diterima oleh file pemrosesan form.

**Bukti Screenshot:**

![screenshot 02](screenshot/02.png)
![screenshot 03](screenshot/03.png)

### 3. Latihan 3 – Membuat Class Database

Pada latihan ketiga dibuat class `Database` untuk menghubungkan aplikasi PHP dengan database MySQL.

Class ini digunakan untuk mengelola koneksi dan menjalankan operasi database.

**Pengerjaan:**

Membuat database `latihan_oop` melalui phpMyAdmin dan tabel `users` dengan struktur sebagai berikut:

```sql
CREATE DATABASE latihan_oop;

USE latihan_oop;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL
);
```

Selanjutnya membuat file konfigurasi database dan class Database.

**Penjelasan:**

Class Database berfungsi sebagai penghubung antara aplikasi PHP dengan MySQL. Melalui class ini, aplikasi dapat mengambil data, menambahkan data, mengubah data, dan menghapus data.

Pengujian dilakukan melalui file `test_database.php` untuk memastikan koneksi berhasil dan operasi database dapat dijalankan.

**Hasil yang Diharapkan:**

Class Database berhasil dibuat dan aplikasi dapat terhubung dengan database MySQL. Operasi pengelolaan data dapat dijalankan sesuai kebutuhan.

**Bukti Screenshot:**

![screenshot 04](screenshot/04.png)
![screenshot 05](screenshot/05.png)
![screenshot 06](screenshot/06.png)
![screenshot 07](screenshot/07.png)

### 4. Tugas Integrasi – Aplikasi CRUD Modular

Pada tugas integrasi dilakukan penggabungan class Form dan Database ke dalam aplikasi CRUD dengan struktur yang lebih modular.

Aplikasi disusun dengan memisahkan class, module, template, konfigurasi, dan file utama.

**Pengerjaan:**

1. Membuat struktur folder project.
2. Menyimpan class Form dan Database di folder `class`.
3. Menyiapkan konfigurasi database pada `config.php`.
4. Membuat template header, sidebar, dan footer.
5. Membuat halaman User untuk menampilkan data.
6. Membuat halaman Tambah User.
7. Membuat halaman Ubah User.
8. Membuat halaman Hapus User.
9. Membuat routing pada `index.php`.
10. Menguji fitur CRUD melalui browser.

**Penjelasan:**

Pada aplikasi ini, file `index.php` digunakan sebagai pusat pengaturan halaman. Setiap halaman didaftarkan dalam array `$routes`, kemudian dipanggil berdasarkan URL yang diakses.

Class Database digunakan untuk mengelola data pengguna, sedangkan template digunakan untuk menyusun tampilan aplikasi agar lebih konsisten.

**Hasil yang Diharapkan:**

Aplikasi CRUD berhasil disusun dengan struktur modular. Pengguna dapat mengakses halaman Data User, menambahkan data, mengubah data, dan menghapus data melalui navigasi aplikasi.

**Bukti Screenshot:**

![screenshot 08](screenshot/08.png)
![screenshot 09](screenshot/09.png)
![screenshot 10](screenshot/10.png)
![screenshot 11](screenshot/11.png)

### 5. Latihan Pengayaan – Class Produk

Pada latihan pengayaan dibuat class `Produk` untuk mengelola informasi produk.

Class Produk digunakan sebagai penerapan konsep OOP dalam pengelolaan data produk melalui property dan method.

**Penjelasan:**

Class Produk berfungsi untuk menyimpan informasi produk dan menyediakan method yang digunakan untuk menampilkan atau mengelola data produk.

**Hasil yang Diharapkan:**

Class Produk berhasil dibuat dan objek produk dapat digunakan untuk menampilkan informasi sesuai data yang diberikan.

**Bukti Screenshot:**

![screenshot 12](screenshot/12.png)

### 6. Latihan Pengayaan – Form Artikel

Pada latihan pengayaan berikutnya dibuat form dinamis untuk memasukkan informasi artikel.

Form digunakan untuk menerima data artikel melalui beberapa elemen input yang dibutuhkan.

**Penjelasan:**

Data yang dimasukkan melalui formulir diterima oleh aplikasi dan dapat diproses sesuai kebutuhan. Latihan ini mengembangkan pemahaman mengenai penggunaan class Form untuk menghasilkan formulir yang lebih fleksibel.

**Hasil yang Diharapkan:**

Form artikel berhasil dibuat dan dapat digunakan untuk memasukkan informasi artikel.

**Bukti Screenshot:**

![screenshot 13](screenshot/13.png)

### 7. Latihan Pengayaan – Modul Kategori dan Routing

Pada bagian ini dilakukan pengembangan routing untuk menambahkan modul Kategori ke dalam aplikasi.

Modul Kategori dikelompokkan ke dalam folder `module/kategori` dan didaftarkan pada array `$routes` di file utama `index.php`.

**Kode Routing:**

```php
// Routing User
'user/index'   => 'module/user/index.php',
'user/tambah'  => 'module/user/tambah.php',
'user/ubah'    => 'module/user/ubah.php',
'user/hapus'   => 'module/user/hapus.php',

// Routing Kategori
'kategori/index'  => 'module/kategori/index.php',
'kategori/tambah' => 'module/kategori/tambah.php',
'kategori/ubah'   => 'module/kategori/ubah.php'
```

**Penjelasan:**

Routing digunakan untuk mengatur pemanggilan halaman User dan Kategori melalui satu file utama. Setiap halaman yang akan diakses harus didaftarkan terlebih dahulu ke dalam array `$routes`.

Apabila halaman yang diminta tidak terdaftar, aplikasi menampilkan pesan bahwa halaman tidak ditemukan.

**Hasil yang Diharapkan:**

Routing User dan Kategori berhasil didaftarkan sehingga aplikasi dapat mengakses halaman sesuai rute yang telah ditentukan.

**Bukti Screenshot:**

![screenshot 14](screenshot/14.png)
![screenshot 15](screenshot/15.png)
![screenshot 16](screenshot/16.png)

### Kesimpulan Latihan dan Tugas

Berdasarkan latihan dan tugas praktikum yang telah dikerjakan, dapat disimpulkan bahwa konsep OOP membantu menyusun program dengan menggunakan class dan object, sedangkan class Form dan Database membantu mengelola input serta data aplikasi.

Integrasi class, template, modul, dan routing menghasilkan struktur aplikasi yang lebih terorganisasi. Dengan demikian, aplikasi dapat dikembangkan dengan lebih mudah karena setiap bagian memiliki fungsi dan tanggung jawab masing-masing.

---

## H. HASIL PRAKTIKUM

Berdasarkan pengerjaan Praktikum 10, diperoleh beberapa hasil sebagai berikut:

- **Class dan Object:** Berhasil membuat class Mahasiswa dan menghasilkan beberapa objek dengan data berbeda.
- **Constructor:** Berhasil memberikan nilai awal pada property ketika objek dibuat.
- **Method:** Berhasil membuat method untuk menampilkan dan mengubah data.
- **Form Dinamis:** Berhasil menyusun formulir menggunakan class Form dengan berbagai jenis input.
- **Database:** Berhasil membuat class Database untuk mengelola koneksi dan operasi database.
- **CRUD User:** Mengembangkan fitur untuk menampilkan, menambahkan, mengubah, dan menghapus data User.
- **Template:** Menggunakan header, sidebar, dan footer sebagai tampilan bersama.
- **Routing User:** Mendaftarkan halaman User melalui file `index.php`.
- **Routing Kategori:** Menambahkan rute untuk halaman Kategori ke dalam aplikasi.
- **Modularisasi:** Memisahkan file class, module, template, dan konfigurasi berdasarkan fungsi masing-masing.

### Daftar Route Aplikasi

| No. | Halaman | URL |
|---|---|---|
| 1 | Data User | `/user/index` |
| 2 | Tambah User | `/user/tambah` |
| 3 | Ubah User | `/user/ubah?id=1` |
| 4 | Hapus User | `/user/hapus?id=1` |
| 5 | Data Kategori | `/kategori/index` |
| 6 | Tambah Kategori | `/kategori/tambah` |
| 7 | Ubah Kategori | `/kategori/ubah?id=1` |

Contoh alamat lengkap:

```text
http://localhost/lab10_php_oop/user/index
http://localhost/lab10_php_oop/user/tambah
http://localhost/lab10_php_oop/kategori/index
http://localhost/lab10_php_oop/kategori/tambah
```

---


## I. JAWABAN PERTANYAAN PEMAHAMAN

### 1. Jelaskan perbedaan class dan object dengan contoh.

Class merupakan cetak biru atau rancangan yang digunakan untuk membuat sebuah objek. Di dalam class terdapat property dan method yang menentukan data serta perilaku objek. Sedangkan object merupakan hasil atau instance yang dibuat dari sebuah class menggunakan operator `new`.

Contohnya, class `Mobil` digunakan sebagai rancangan yang memiliki property warna, merk, dan harga. Dari class tersebut dapat dibuat beberapa objek mobil dengan nilai yang berbeda.

**Contoh kode:**

```php
<?php

class Mobil {
    public $warna;
    public $merk;
    public $harga;
}

$mobilA = new Mobil();
$mobilA->warna = "Merah";
$mobilA->merk = "Toyota";
$mobilA->harga = 250000000;

$mobilB = new Mobil();
$mobilB->warna = "Hitam";
$mobilB->merk = "Honda";
$mobilB->harga = 200000000;

?>
```

Pada contoh tersebut, `Mobil` merupakan class, sedangkan `$mobilA` dan `$mobilB` merupakan object. Keduanya dibuat dari class yang sama, tetapi mempunyai data yang berbeda.

### 2. Apa fungsi constructor dan kapan `__construct()` dijalankan?

Constructor merupakan method khusus di dalam class yang digunakan untuk memberikan nilai awal pada property suatu objek. Dalam PHP, constructor ditulis menggunakan nama `__construct()`.

Method `__construct()` akan dijalankan secara otomatis ketika sebuah objek dibuat menggunakan operator `new`. Dengan adanya constructor, nilai property dapat langsung diberikan saat objek dibuat tanpa harus mengisi setiap property secara terpisah.

**Contoh kode:**

```php
<?php

class Mahasiswa {
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi) {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }
}

$mahasiswa1 = new Mahasiswa(
    "312510045",
    "Anggun",
    "Informatika"
);

?>
```

Pada contoh tersebut, constructor dijalankan ketika objek `$mahasiswa1` dibuat. Nilai NIM, nama, dan program studi langsung dimasukkan ke dalam property objek melalui parameter constructor.

### 3. Jelaskan perbedaan public, private, dan protected.

`public`, `private`, dan `protected` merupakan access modifier atau pengatur hak akses yang digunakan untuk menentukan bagian mana dari class yang dapat diakses.

Perbedaannya adalah sebagai berikut:

- **Public:** Property atau method dapat diakses dari dalam maupun luar class.
- **Private:** Property atau method hanya dapat diakses dari dalam class yang mendeklarasikannya.
- **Protected:** Property atau method dapat diakses dari dalam class itu sendiri dan class turunannya.

Contohnya, pada class `Mobil`, property warna, merk, dan harga dapat dibuat menggunakan `private` agar tidak dapat diubah secara langsung dari luar class. Perubahan data dilakukan melalui method yang disediakan.

**Contoh kode:**

```php
<?php

class Mobil {
    private $warna;
    protected $merk;
    public $harga;

    public function tampilkanInfo() {
        echo $this->warna;
        echo $this->merk;
        echo $this->harga;
    }
}

?>
```

Penggunaan visibility membantu mengatur akses terhadap data sehingga perubahan property dapat dikendalikan sesuai kebutuhan program.

### 4. Apa fungsi `$this` di dalam method class?

`$this` merupakan referensi yang digunakan untuk mengakses objek saat ini di dalam sebuah class. `$this` digunakan untuk mengakses property maupun method yang dimiliki oleh objek tersebut.

Dengan menggunakan `$this`, sebuah method dapat membaca atau mengubah nilai property yang dimiliki objek yang sedang menjalankan method tersebut.

**Contoh kode:**

```php
<?php

class Mobil {
    private $warna;

    public function gantiWarna($warnaBaru) {
        $this->warna = $warnaBaru;
    }

    public function tampilkanWarna() {
        echo "Warna mobil: " . $this->warna;
    }
}

$mobilA = new Mobil();

$mobilA->gantiWarna("Merah");
$mobilA->tampilkanWarna();

?>
```

Pada contoh tersebut, `$this->warna` digunakan untuk mengubah dan mengambil nilai property warna milik objek `$mobilA`.

### 5. Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?

Class library merupakan file yang berisi definisi class, property, dan method yang dapat digunakan kembali oleh file aplikasi lainnya. Class library dibuat sebagai tempat penyimpanan fungsi atau komponen program, bukan sebagai halaman yang langsung menampilkan tampilan website.

Untuk menggunakan class library, file class harus dimuat terlebih dahulu menggunakan `include` atau `require_once`. Setelah itu, program membuat objek menggunakan operator `new` dan memanggil method yang dibutuhkan.

**Contoh kode:**

```php
<?php

require_once __DIR__ . '/class/Form.php';

$form = new Form("simpan.php", "Simpan Data");

$form->addField("nama", "Nama Lengkap");

$form->displayForm();

?>
```

Pada contoh tersebut, `Form.php` hanya berisi definisi class. Tampilan formulir baru dihasilkan ketika objek dibuat dan method `displayForm()` dipanggil dari halaman aplikasi.

### 6. Jelaskan alur penggunaan class Form dari membuat object hingga menampilkan form.

Class Form digunakan untuk menghasilkan elemen formulir secara dinamis berdasarkan field yang ditambahkan.

Alur penggunaannya dimulai dengan memanggil file `Form.php` menggunakan `require_once`. Setelah itu, dibuat objek Form menggunakan operator `new`. Selanjutnya, method `addField()` digunakan untuk menambahkan elemen input yang dibutuhkan, seperti text, password, textarea, select, radio, dan checkbox.

Setelah semua field ditambahkan, method `displayForm()` dipanggil untuk menampilkan formulir pada halaman.

**Contoh kode:**

```php
<?php

require_once __DIR__ . '/class/Form.php';

// Membuat objek Form
$form = new Form("", "Simpan Data");

// Menambahkan field
$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");
$form->addField("password", "Password", "password");

// Menampilkan form
$form->displayForm();

?>
```

**Penjelasan alur:**

1. `require_once` digunakan untuk memuat class Form.
2. `new Form()` digunakan untuk membuat objek Form.
3. `addField()` digunakan untuk menambahkan elemen input ke dalam form.
4. `displayForm()` digunakan untuk menampilkan seluruh elemen form yang telah dibuat.

Dengan cara tersebut, formulir dapat dibuat lebih fleksibel karena elemen input dapat ditambahkan sesuai kebutuhan tanpa harus menuliskan struktur HTML secara berulang.

### 7. Apa tanggung jawab class Database?

Class Database bertanggung jawab untuk mengelola hubungan antara aplikasi PHP dengan database MySQL. Class ini menjadi bagian yang menangani proses koneksi dan operasi pengelolaan data.

Berdasarkan materi praktikum, class Database memiliki tanggung jawab untuk:

- Membuat koneksi ke database MySQL.
- Menjalankan query SQL.
- Mengambil data dari database.
- Menambahkan data baru.
- Mengubah data yang sudah tersimpan.
- Menghapus data dari database.
- Mengelola hasil operasi database.

Contohnya, pada aplikasi CRUD User, class Database digunakan untuk mengambil seluruh data pengguna melalui method `getAllUsers()`, menambahkan data melalui `insertUser()`, serta menghapus data melalui `deleteUser()`.

Dengan adanya class Database, proses pengelolaan database dapat dipusatkan dalam satu class sehingga halaman aplikasi tidak perlu menuliskan ulang kode koneksi dan query yang sama.

### 8. Mengapa konfigurasi koneksi dipisahkan dari class Database?

Konfigurasi koneksi database dipisahkan dari class Database agar pengaturan koneksi dapat dikelola secara terpusat dan tidak bercampur dengan proses pengolahan data.

File konfigurasi biasanya berisi informasi seperti host, username, password, dan nama database. Sementara itu, class Database bertugas menggunakan konfigurasi tersebut untuk membuat koneksi dan menjalankan operasi database.

Pemisahan ini memberikan beberapa manfaat, yaitu:

- Mempermudah perubahan pengaturan koneksi database.
- Mengurangi pengulangan penulisan konfigurasi.
- Membuat class Database lebih terstruktur.
- Memudahkan pemeliharaan dan pengembangan aplikasi.
- Memisahkan tanggung jawab konfigurasi dan pengelolaan data.

Dengan demikian, apabila terjadi perubahan nama database atau pengaturan koneksi, pengembang cukup memperbarui file konfigurasi tanpa harus mengubah seluruh bagian class Database.

### 9. Apa perbedaan module dan template?

Module dan template memiliki fungsi yang berbeda dalam struktur aplikasi modular.

**Module** merupakan bagian aplikasi yang berisi fitur atau proses tertentu. Module digunakan untuk mengelompokkan halaman berdasarkan fungsi, seperti pengelolaan User, Artikel, atau Kategori.

Contohnya, folder `module/user/` berisi file untuk menampilkan data user, menambahkan user, mengubah user, dan menghapus user.

Sementara itu, **template** merupakan bagian tampilan yang digunakan bersama oleh beberapa halaman aplikasi. Template berfungsi untuk menjaga konsistensi tampilan sehingga struktur halaman tidak perlu dibuat berulang kali.

Contohnya, folder `template/` berisi:

- `header.php` untuk bagian atas halaman.
- `sidebar.php` untuk menu navigasi.
- `footer.php` untuk bagian bawah halaman.

Jadi, module berfokus pada fitur dan proses aplikasi, sedangkan template berfokus pada tampilan yang digunakan bersama oleh berbagai halaman.

### 10. Apa fungsi index.php sebagai front controller?

File `index.php` sebagai front controller berfungsi sebagai pintu masuk utama aplikasi yang menerima dan mengatur permintaan halaman dari pengguna.

Setiap permintaan halaman akan diarahkan terlebih dahulu ke file `index.php`. Selanjutnya, file tersebut membaca alamat URL, menentukan module dan halaman yang diminta, memeriksa route yang tersedia, kemudian memanggil file module yang sesuai.

Dalam praktikum ini, routing dilakukan menggunakan array `$routes` sebagai daftar halaman yang diperbolehkan untuk diakses.

Contohnya:

```php
<?php

$routes = [
    "user/index" => __DIR__ . "/module/user/index.php",
    "user/tambah" => __DIR__ . "/module/user/tambah.php",
    "user/ubah" => __DIR__ . "/module/user/ubah.php"
];

$route = "user/index";

if (isset($routes[$route])) {
    require $routes[$route];
} else {
    echo "404 - Halaman Tidak Ditemukan";
}

?>
```

Dengan adanya front controller, pengaturan halaman dapat dilakukan melalui satu file utama sehingga struktur aplikasi menjadi lebih terorganisasi.

### 11. Bagaimana .htaccess meneruskan URL ke index.php?

File `.htaccess` digunakan untuk mengatur URL Rewrite sehingga alamat halaman dapat dibuat lebih sederhana tanpa harus menuliskan nama file `index.php` secara langsung.

Pada praktikum ini, `.htaccess` menggunakan modul `mod_rewrite` Apache untuk meneruskan permintaan URL ke file `index.php`.

Contoh konfigurasi:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /lab10_php_oop/

    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d

    RewriteRule ^(.*)$ index.php/$1 [QSA,L]
</IfModule>
```

**Penjelasan:**

- `RewriteEngine On` digunakan untuk mengaktifkan URL Rewrite.
- `RewriteBase` menentukan dasar lokasi folder project.
- `RewriteCond %{REQUEST_FILENAME} !-f` memeriksa agar permintaan bukan file yang sudah tersedia.
- `RewriteCond %{REQUEST_FILENAME} !-d` memeriksa agar permintaan bukan direktori yang sudah tersedia.
- `RewriteRule` mengarahkan permintaan URL ke `index.php` dengan menyertakan bagian alamat yang diminta.

Dengan konfigurasi tersebut, URL seperti `/user/index` dapat diteruskan ke front controller untuk diproses oleh sistem routing.

Agar dapat bekerja, modul `mod_rewrite` harus aktif dan Apache harus mengizinkan penggunaan `.htaccess`.

### 12. Mengapa router perlu whitelist route?

Whitelist route merupakan daftar alamat halaman yang telah ditentukan dan diperbolehkan untuk diakses melalui aplikasi.

Router perlu menggunakan whitelist agar sistem hanya memanggil file yang telah didaftarkan. Dengan demikian, pengguna tidak dapat secara bebas menentukan file PHP yang akan dijalankan melalui alamat URL.

Apabila route yang diminta tidak terdapat dalam daftar whitelist, sistem akan menampilkan halaman 404.

Contohnya:

```php
<?php

$routes = [
    "user/index" => "module/user/index.php",
    "user/tambah" => "module/user/tambah.php",
    "user/ubah" => "module/user/ubah.php"
];

$route = "user/index";

if (isset($routes[$route])) {
    require __DIR__ . "/" . $routes[$route];
} else {
    http_response_code(404);
    echo "404 - Halaman Tidak Ditemukan";
}

?>
```

Penggunaan whitelist membantu mencegah pemanggilan file yang tidak direncanakan dan membuat pengaturan akses halaman menjadi lebih aman serta terkontrol.

### 13. Apa risiko SQL Injection dan bagaimana prepared statement membantu menguranginya?

SQL Injection merupakan salah satu risiko keamanan database yang terjadi ketika masukan pengguna dapat memengaruhi struktur perintah SQL yang dijalankan oleh aplikasi.

Risiko ini dapat muncul apabila data dari pengguna langsung digabungkan ke dalam string query tanpa pengamanan yang tepat. Akibatnya, masukan tertentu dapat mengubah maksud perintah SQL dan menyebabkan akses atau perubahan data yang tidak diinginkan.

Prepared statement membantu mengurangi risiko tersebut dengan memisahkan perintah SQL dari nilai yang dimasukkan pengguna. Nilai masukan dikirim melalui parameter sehingga diperlakukan sebagai data, bukan sebagai bagian dari perintah SQL.

**Contoh penggunaan prepared statement dengan MySQLi:**

```php
<?php

$stmt = $this->conn->prepare(
    "INSERT INTO users (nama, email) VALUES (?, ?)"
);

$stmt->bind_param("ss", $nama, $email);

$stmt->execute();

?>
```

Pada contoh tersebut, tanda `?` digunakan sebagai tempat parameter. Method `bind_param()` menghubungkan nilai nama dan email dengan parameter yang tersedia.

Dengan prepared statement, proses pengolahan data menjadi lebih aman dibandingkan menggabungkan masukan pengguna secara langsung ke dalam string SQL. Penggunaan prepared statement tetap perlu disertai validasi input dan pengaturan hak akses database yang sesuai.

### 14. Jelaskan alur request browser hingga konten modul ditampilkan.

Alur request browser hingga konten modul ditampilkan dimulai ketika pengguna membuka alamat URL melalui browser. Browser kemudian mengirimkan request kepada web server Apache.

Apabila URL Rewrite digunakan, Apache akan memeriksa aturan pada file `.htaccess` dan meneruskan permintaan ke file `index.php`. File `index.php` kemudian membaca alamat URL, menentukan module dan halaman yang diminta, serta memeriksa apakah route tersebut telah terdaftar pada whitelist.

Jika route ditemukan, sistem memanggil template header, kemudian memuat file module yang sesuai. Module menjalankan proses yang diperlukan dengan bantuan class library, seperti Form untuk menghasilkan formulir dan Database untuk mengelola data.

Setelah konten module selesai diproses, template footer dipanggil untuk melengkapi tampilan halaman. Hasil akhirnya dikirimkan kembali oleh server kepada browser dalam bentuk halaman HTML.

**Urutan alur request:**

1. Pengguna membuka URL melalui browser.
2. Browser mengirimkan request ke Apache.
3. Apache memproses aturan URL Rewrite pada `.htaccess`.
4. Permintaan diteruskan ke `index.php` sebagai front controller.
5. Router membaca URL dan menentukan module serta halaman.
6. Router memeriksa route menggunakan whitelist.
7. Template header dimuat.
8. File module yang sesuai dipanggil.
9. Module menggunakan class library seperti Form dan Database jika diperlukan.
10. Template footer dimuat.
11. Server mengirimkan hasil halaman kepada browser.

Dengan alur tersebut, setiap bagian aplikasi memiliki tanggung jawab masing-masing. Browser mengirimkan permintaan, router menentukan halaman, module menjalankan fitur, class library membantu proses aplikasi, dan template mengatur tampilan halaman yang diberikan kepada pengguna.

---

## J. KESIMPULAN

Berdasarkan pelaksanaan Praktikum 10 mengenai PHP OOP dan Framework Modular, dapat disimpulkan bahwa pemrograman berorientasi objek merupakan salah satu pendekatan yang dapat digunakan untuk membuat aplikasi PHP menjadi lebih terstruktur. Melalui penerapan class, object, property, method, constructor, dan enkapsulasi, program dapat disusun berdasarkan fungsi dan tanggung jawab masing-masing objek.

Pada praktikum ini juga dipelajari pembuatan form dinamis menggunakan class Form serta pengelolaan database menggunakan class Database. Kedua class tersebut kemudian diterapkan dalam pengembangan aplikasi CRUD yang memiliki fungsi untuk menampilkan, menambahkan, mengubah, dan menghapus data pengguna.

Selain itu, penerapan template dan routing membantu memisahkan bagian tampilan serta pengaturan halaman aplikasi. Pengelompokan file ke dalam folder class, module, dan template membuat struktur project lebih terorganisasi dan memudahkan proses pengembangan.

Dengan selesainya praktikum ini, mahasiswa diharapkan mampu memahami konsep OOP dalam PHP serta menerapkannya untuk membangun aplikasi web yang lebih modular, terstruktur, dan mudah dipelihara.

---

**AKHIR LAPORAN PRAKTIKUM 10 – PHP OOP DAN FRAMEWORK MODULAR**

