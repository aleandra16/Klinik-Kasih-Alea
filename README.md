# 🏥 Sistem Informasi Rekam Medis Sederhana — Klinik Kasih Alea

Aplikasi web manajemen rekam medis klinik/posyandu berbasis **Laravel 12** dan **MySQL** untuk mendigitalisasi pencatatan data pasien, riwayat kunjungan, diagnosa, tindakan medis, hingga resep obat secara terpusat dan terintegrasi.

Projek ini dikembangkan sebagai Tugas Akhir Mata Kuliah **Pemrograman Web II** (Studi Kasus Nomor 17: Sistem Informasi Rekam Medis Sederhana Klinik / Posyandu).

---

## 👤 Identitas Pengembang

* **Nama:** Nadya Salwa Putriyanti
* **NIM:** 221011400258
* **Kelas:** 07TPLP023
* **Program Studi:** Teknik Informatika — Fakultas Ilmu Komputer
* **Institusi:** Universitas Pamulang

---

## ✨ Fitur Utama

* **Autentikasi & Multi-Role Access Control (`auth` & `RoleMiddleware`)**
  * Halaman login 2-kolom modern dengan validasi sesi Laravel.
  * Pembatasan hak akses URL dan menu navigasi otomatis sesuai peran pengguna (**Administrator**, **Dokter/Bidan**, dan **Petugas**).
* **Manajemen Data Dokter (`admin`)**
  * Pengelolaan akun dokter/tenaga medis (Tambah, Lihat, Ubah, Hapus).
* **Manajemen Data Pasien (`admin`, `petugas`, `dokter`)**
  * Pendaftaran identitas pasien baru beserta Nomor Rekam Medis (`no_rm`) unik.
* **Riwayat Rekam Medis Lengkap per Pasien & Cetak**
  * Menampilkan kronologi seluruh riwayat kunjungan pasien, dokter pemeriksa, keluhan, tanda vital (tekanan darah & berat badan), diagnosa, tindakan medis, hingga rincian resep obat dalam satu halaman terpadu.
  * Dilengkapi tombol **Cetak Rekam Medis** (`@media print`) dengan tampilan bersih tanpa sidebar navigasi.
* **Manajemen Data Kunjungan (`admin`, `petugas`, `dokter`)**
  * Pencatatan kedatangan pasien, keluhan awal, tekanan darah, berat badan, dan dokter yang menangani.
* **Manajemen Data Diagnosa (`admin`, `dokter`)**
  * Input dan pembaruan hasil diagnosa medis berdasarkan transaksi kunjungan pasien.
* **Manajemen Data Tindakan Medis (`admin`, `dokter`)**
  * Pencatatan tindakan medis yang diberikan kepada pasien saat kunjungan.
* **Manajemen Data Resep & Detail Obat Dinamis (`admin`, `dokter`)**
  * Pembuatan resep obat per kunjungan dengan rincian multi-item obat (nama obat, dosis, jumlah, dan aturan pakai).

---

## 🔐 Pembagian Role Pengguna & Akun Demo

Gunakan kredensial hasil seeding berikut untuk pengujian sistem:

| Role | Email | Password | Hak Akses Modul |
| :--- | :--- | :--- | :--- |
| **Administrator (`admin`)** | `admin@klinik.com` | `password` | Akses penuh ke seluruh modul (Dokter, Pasien, Riwayat Medis, Kunjungan, Diagnosa, Resep, Tindakan). |
| **Dokter / Bidan (`dokter`)** | `dokter@klinik.com` | `password` | Melihat Data Pasien & Cetak Riwayat Medis, mengakses Kunjungan, serta mengelola Diagnosa, Resep, dan Tindakan. |
| **Petugas (`petugas`)** | `petugas@klinik.com` | `password` | Mengelola pendaftaran/edit Data Pasien, melihat & mencetak Riwayat Medis, serta mencatat Data Kunjungan. |

---

## 🗄️ Struktur Basis Data (`db_klinik_kasih_alea`)

Basis data terdiri dari **7 tabel utama** yang saling berelasi (*One-to-Many*):

1. **`users`** — Menyimpan data akun pengguna (`id`, `name`, `email`, `password`, `role`).
2. **`pasien`** — Menyimpan biodata pasien (`id`, `no_rm`, `nama`, `jenis_kelamin`, `tanggal_lahir`, `alamat`, `no_telepon`).
3. **`kunjungan`** — Mencatat transaksi kunjungan pasien (`id`, `pasien_id`, `user_id`, `tanggal_kunjungan`, `keluhan`, `tekanan_darah`, `berat_badan`, `catatan`).
4. **`diagnosa`** — Menyimpan hasil diagnosa medis (`id`, `kunjungan_id`, `nama_diagnosa`, `keterangan`).
5. **`tindakan`** — Mencatat tindakan medis (`id`, `kunjungan_id`, `nama_tindakan`, `keterangan`).
6. **`resep`** — Menyimpan header resep obat (`id`, `kunjungan_id`, `tanggal_resep`, `catatan`).
7. **`detail_resep`** — Menyimpan rincian item obat per resep (`id`, `resep_id`, `nama_obat`, `dosis`, `jumlah`, `aturan_pakai`).

---

## 🛠️ Teknologi yang Digunakan

* **Backend:** PHP 8.2+, Laravel 12
* **Database:** MySQL (`db_klinik_kasih_alea`)
* **Frontend:** Laravel Blade Templating Engine, Custom CSS (Tema Merah Marun `#702C3B` & Krem `#F5EBDD`)
* **Server Lokal:** XAMPP (Apache & MySQL) / Laravel Artisan Server

---

## 🚀 Panduan Instalasi Lokal

1. **Clone repository ini:**
   ```bash
   git clone [https://github.com/username-kamu/nama-repo-klinik.git](https://github.com/username-kamu/nama-repo-klinik.git)
   cd nama-repo-klinik