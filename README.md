# MVP

## Janji

Saya Yusuf Willman Hammam dengan NIM 2511185 mengerjakan Tugas Praktikum 09 dalam mata kuliah Desain Pemrograman Berorientasi Objek (DPBO) untuk keberkahan-Nya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

## Tema

Website ini berbasis PHP Native untuk mengelola data rekrutmen karyawan, yaitu daftar kandidat yang melamar dan daftar lowongan pekerjaan yang dibuka perusahaan. Aplikasi ini dibuat dengan arsitektur MVP (Model, View, Presenter) edisi Strict Passive View.

## Desain

### Database: `mvp_kandidat_db`

| Tabel | Kolom | Keterangan |
|---|---|---|
| `kandidat` | `id` (PK), `nama`, `posisi`, `domisili`, `skorTes`, `pengalamanTahun` | Data kandidat yang melamar, dari starter project |
| `lowongan` | `id` (PK), `judul`, `departemen`, `lokasi`, `kuota` | Tabel baru berisi lowongan pekerjaan yang dibuka |

Kedua tabel berdiri sendiri dan tidak memakai foreign key.

File SQL: `mvp_db.sql`

### Class

| Class / Interface | Fungsi |
|---|---|
| `DB` | Membuat koneksi PDO ke MySQL dan menjalankan query dengan prepared statement |
| `Kandidat` | Entity yang mewakili satu baris data kandidat |
| `Lowongan` | Entity yang mewakili satu baris data lowongan |
| `KontrakModel` | Interface model kandidat (`getAllKandidat`, `getKandidatById`, `addKandidat`, `updateKandidat`, `deleteKandidat`) |
| `KontrakModelLowongan` | Interface model lowongan dengan lima method yang sama untuk lowongan |
| `TabelKandidat` | Model kandidat, turunan `DB` yang mengimplementasikan `KontrakModel` |
| `TabelLowongan` | Model lowongan, turunan `DB` yang mengimplementasikan `KontrakModelLowongan` |
| `KontrakView` | Interface View yang dipakai bersama, berisi `renderDaftar` dan `renderForm` |
| `ViewKandidat` | View kandidat, hanya mengisi template HTML dengan data yang sudah jadi |
| `ViewLowongan` | View lowongan, cara kerjanya sama dengan `ViewKandidat` |
| `KontrakPresenter` | Interface presenter kandidat (tampil daftar, tampil form, tambah, ubah, hapus) |
| `KontrakPresenterLowongan` | Interface presenter lowongan dengan method yang sepadan |
| `PresenterKandidat` | Presenter kandidat, penghubung antara model dan view |
| `PresenterLowongan` | Presenter lowongan, penghubung antara model dan view |

Seluruh query memakai PDO dengan Prepared Statement (`prepare()` + `execute()`).

### Prinsip Strict Passive View

- View tidak mengenal Model maupun entity. Isi folder `views/` tidak punya `foreach`, `count()`, ataupun `require_once` ke model, dan hanya me-require `KontrakView`.
- Semua perulangan, penghitungan total, dan perakitan baris tabel dilakukan oleh Presenter, lalu hasilnya dikirim ke View dalam bentuk string HTML dan angka.
- Presenter hanya bergantung pada interface (`KontrakModel`, `KontrakModelLowongan`, `KontrakView`), bukan pada class konkretnya.

### Struktur Folder

| Folder / File | Fungsi |
|---|---|
| `models/` | Koneksi database, entity, interface, dan model tiap tabel |
| `views/` | Interface View dan class View tiap modul |
| `presenters/` | Interface Presenter dan class Presenter tiap modul |
| `template/` | File HTML untuk halaman daftar (`skin`) dan form tiap modul |
| `index.php` | Pintu masuk aplikasi, memilih modul dan menangani request POST |

## Alur Program

1. User membuka `index.php`. File ini memilih modul dari parameter `module` (kandidat sebagai default, atau `lowongan`), lalu membuat Model, View, dan Presenter modul tersebut.
2. Untuk request GET, Presenter mengambil data dari Model, merakit baris tabel (termasuk menghitung total data), lalu meminta View mengisi template. Untuk halaman form, Presenter mengirim data yang sudah disiapkan ke View, kosong untuk mode tambah dan terisi untuk mode ubah.
3. Saat user menekan **Tambah**, **Simpan**, atau **Hapus**, form mengirim request POST dengan `action` bernilai `tambah`, `ubah`, atau `hapus`.
4. `index.php` membersihkan input (teks di-`trim`, angka diubah ke integer, dan data kosong ditolak), lalu memanggil method Presenter yang sesuai.
5. Presenter meneruskan ke method Model (`add`, `update`, atau `delete`), dan Model menjalankan prepared statement ke database melalui PDO.
6. Presenter me-redirect ke halaman daftar yang menampilkan data terbaru.

## Dokumentasi
1. CRUD pada halaman Kandidat
   <img width="1280" height="720" alt="CRUD kandidat" src="https://github.com/user-attachments/assets/1808c0e1-8d84-4dfe-958d-670055b2519e" />

2. CRUD pada halaman Lowongan
   <img width="1280" height="720" alt="CRUD lowongan" src="https://github.com/user-attachments/assets/1db33a4f-cd05-4e64-9bd5-1a35f782f620" />
