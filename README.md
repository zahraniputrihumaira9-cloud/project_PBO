# KasKu / EventSpace — Final PBO (PHP 8 OOP Native)

Aplikasi manajemen **Kas Organisasi & Event Kampus** berbasis PHP 8 OOP Native (tanpa framework) dan MySQL (XAMPP + phpMyAdmin).

## 1. Pembagian Objek Kelompok (4 Orang)

| Anggota | Objek / Class & File yang Dikerjakan | Konsep PBO Utama |
| :--- | :--- | :--- |
| **Rani** | `User.php`, `Pengurus.php`, `Anggota.php`, `public/anggota.php` | Abstract Class, Enkapsulasi, Inheritance, Polymorphism |
| **Kiki** | `TransaksiInterface.php`, `Transaksi.php`, `Pemasukan.php`, `Pengeluaran.php`, `public/kas.php` | Interface, Abstract Class, Polymorphism, Asosiasi ke `User` |
| **Rifat** | `LaporanInterface.php`, `Event.php`, `AnggaranEvent.php`, `PendaftaranEvent.php`, `public/event.php` | Asosiasi (`Pengurus`), Komposisi (`AnggaranEvent`), Dependensi (`LaporanInterface`) |
| **Acha** | `DatabaseConfig.php`, `DatabaseInterface.php`, `KoneksiPDO.php`, `KasKuException.php`, `KasService.php`, `FormatHelper.php`, `database/kasku.sql`, `public/index.php` | Custom Exception, PDO MySQL, SOLID (SRP, DIP), Dependensi & Asosiasi |

## 2. Pemetaan Konsep OOP, Asosiasi, Dependensi, & SOLID

- **Enkapsulasi**: Semua property utama bersifat `private` atau `protected` dengan validasi di *setter* (melempar `KasKuException` jika nominal `<= 0` atau email tidak valid).
- **Inheritance & Polymorphism**:
  - `Pengurus` dan `Anggota` mewarisi `abstract class User` dengan implementasi `getRole()` dan `getHakAkses()` yang berbeda.
  - `Pemasukan` dan `Pengeluaran` mewarisi `abstract class Transaksi` dengan `hitungDampakSaldo()` (`+nominal` vs `-nominal`).
- **Asosiasi ("Has-a")**: Disimpan sebagai property permanen via Constructor Injection:
  - `Transaksi` menyimpan objek `User` (`$pencatat`).
  - `Event` menyimpan objek `Pengurus` (`$penanggungJawab`) dan komposisi array `AnggaranEvent`.
  - `KasService` menyimpan koneksi `DatabaseInterface` (`$db`).
- **Dependensi ("Uses-a")**: Objek hanya lewat sebagai parameter method:
  - `Event::cetakRingkasan(LaporanInterface $formatter)`
  - `PendaftaranEvent::tandaiHadir(Pengurus $verifikator)`
  - `KasService::simpanTransaksi(Transaksi $transaksi)`
- **SOLID**:
  - **S (Single Responsibility)**: `KoneksiPDO` khusus koneksi DB, `FormatHelper` khusus format Rupiah/tanggal, `KasService` khusus alur bisnis.
  - **O (Open/Closed)**: Tambah jenis transaksi baru cukup `extends Transaksi` tanpa ubah `KasService`.
  - **L (Liskov Substitution)**: `Pemasukan` dan `Pengeluaran` bisa saling menggantikan sebagai `Transaksi`.
  - **I (Interface Segregation)**: Memisahkan `DatabaseInterface`, `TransaksiInterface`, dan `LaporanInterface`.
  - **D (Dependency Inversion)**: `KasService` bergantung pada `DatabaseInterface`, bukan `new KoneksiPDO()` secara hardcode.

## 3. Cara Menjalankan di Laptop (XAMPP + phpMyAdmin)

1. Ekstrak folder `kasku` ke dalam `C:\xampp\htdocs\kasku`.
2. Buka **XAMPP Control Panel**, klik **Start** pada **Apache** dan **MySQL**.
3. Buka browser ke `http://localhost/phpmyadmin`, klik tab **Import**, pilih file `C:\xampp\htdocs\kasku\database\kasku.sql`, lalu klik **Go / Import**.
4. Buka aplikasi di browser: `http://localhost/kasku`.
5. Login menggunakan akun demo (password: `123456`):
   - **Pengurus**: `rani@kasku.ac.id`, `kiki@kasku.ac.id`, atau `rifat@kasku.ac.id`
   - **Anggota**: `acha@kasku.ac.id`

## 4. Cara Push ke GitHub dari VS Code (Untuk 4 Orang)

1. **Buat Repository di GitHub**:
   - Buka GitHub -> klik **New Repository** -> beri nama `kasku-final-pbo` -> klik **Create repository**.
2. **Buka folder `C:\xampp\htdocs\kasku` di VS Code**.
3. **Buka Terminal di VS Code** (`Ctrl + ~`), lalu jalankan:
   ```bash
   git init
   git branch -M main
   git remote add origin https://github.com/USERNAME_KAMU/kasku-final-pbo.git
   ```
4. **Commit & Push per Anggota** (undang teman sebagai *Collaborator* di menu **Settings -> Collaborators** GitHub):
   - **Acha**: `git add config/ src/Core/ src/Contracts/DatabaseInterface.php src/Exceptions/ database/ public/index.php` -> `git commit -m "feat(acha): setup database PDO, KasService, dan dashboard"`
   - **Rani**: `git add src/Models/User.php src/Models/Pengurus.php src/Models/Anggota.php public/anggota.php` -> `git commit -m "feat(rani): tambah class User, Pengurus, Anggota"`
   - **Kiki**: `git add src/Contracts/TransaksiInterface.php src/Models/Transaksi.php src/Models/Pemasukan.php src/Models/Pengeluaran.php public/kas.php` -> `git commit -m "feat(kiki): tambah modul transaksi kas"`
   - **Rifat**: `git add src/Contracts/LaporanInterface.php src/Models/Event.php src/Models/AnggaranEvent.php src/Models/PendaftaranEvent.php public/event.php` -> `git commit -m "feat(rifat): tambah modul event dan anggaran"`
   - Terakhir upload ke GitHub:
   ```bash
   git add .
   git commit -m "docs: tambah README dan styling akhir"
   git push -u origin main
   ```
   *(Atau pakai menu **Source Control** di kiri VS Code -> klik **+** (Stage Changes) -> isi pesan commit -> klik **Commit** -> klik **Publish Branch / Sync Changes**).*
