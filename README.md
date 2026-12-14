# My Daily Journal — Tugas PHP CRUD (Read Data)

Aplikasi web **My Daily Journal** berbasis PHP dan MySQL (MariaDB) dengan tampilan responsif menggunakan Bootstrap 5.3.8. Proyek ini mengimplementasikan pembacaan data dinamis (*Read Data*) dari database untuk menampilkan artikel pada halaman utama maupun halaman manajemen admin.

---

## Identitas Mahasiswa

- **Nama:** Alya Nuha Shabira Faidh
- **NIM:** A11.2025.16370
- **Program Studi:** Teknik Informatika — Fakultas Ilmu Komputer, Universitas Dian Nuswantoro (UDINUS)
- **Mata Kuliah:** Pemrograman Berbasis Web (PBW)
- **GitHub:** [@dhrahaya](https://github.com/dhrahaya)

---

## Fitur Utama

- **Halaman Utama (`index.php`):** Menampilkan daftar artikel secara dinamis dari tabel `article` di database, dilengkapi bagian *Hero*, *Gallery*, *Schedule*, dan *Profile*.
- **Autentikasi Admin (`login.php` & `logout.php`):** Sistem login menggunakan PHP *Session* dan *Prepared Statement* (`mysqli`).
- **Halaman Admin (`admin.php`):**
  - **Dashboard (`dashboard.php`):** Menampilkan ringkasan total jumlah data artikel.
  - **Manajemen Artikel (`article.php`):** Menampilkan tabel daftar artikel lengkap dengan judul, isi, gambar, tanggal publikasi, dan penulis.

---

## Struktur File

```text
├── img/               # Aset gambar untuk artikel, galeri, dan profil
├── admin.php          # Kerangka utama halaman admin dan routing menu
├── article.php        # Tampilan tabel data artikel pada halaman admin
├── dashboard.php      # Tampilan ringkasan statistik pada halaman admin
├── index.php          # Halaman utama website (menampilkan artikel dari database)
├── koneksi.php        # Konfigurasi koneksi ke database MySQL (webdailyjournal)
├── login.php          # Halaman dan proses autentikasi login admin
└── logout.php         # Proses penghapusan session dan logout
