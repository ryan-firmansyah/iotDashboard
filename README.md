# iotDashboard

**Dashboard dinamis untuk memantau sensor tanah, suhu, cahaya, dan mengontrol aktuator (pompa) secara real-time.**  
Proyek ini dibuat sebagai tugas **Uji Kompetensi Kejuruan (UJK) Junior Web Programmer** dengan mengimplementasikan 8 unit kompetensi.

## Fitur Utama

- **Dashboard dinamis** – Card (sensor, gauge, chart, button) dapat ditambah, dihapus, dan ditata sesuai kebutuhan.
- **Mode Edit & View** – Ubah tata letak dashboard (edit) atau lihat saja (view). Mode **Share** menghasilkan link `?viewonly=1` untuk pengguna tanpa akses edit.
- **Data sensor real-time** – Update otomatis setiap 5 detik dengan simulasi data (bisa diganti dengan sensor nyata via MQTT/API).
- **Visualisasi data**:
  - Kartu nilai sensor (suhu, kelembaban, cahaya)
  - Gauge analog untuk kelembaban tanah
  - Grafik garis (Chart.js) untuk tren sensor
- **Kontrol aktuator** – Tombol toggle (on/off) untuk mengontrol pompa/lampu, status tersimpan di database.
- **Fitur Share** – memungkinkan pengguna untuk membuat tautan khusus yang dapat dibagikan kepada orang lain .
- **Responsif** – Menggunakan Tailwind CSS, nyaman di desktop, tablet, dan mobile.

##  Teknologi yang Digunakan

| Komponen        | Teknologi |
|----------------|-----------|
| **Backend**     | PHP 8.1+ (native, MVC sederhana) |
| **Database**    | MySQL (MariaDB) |
| **Frontend**    | HTML5, CSS3 (Tailwind CSS), JavaScript |
| **Library JS**  | Chart.js (grafik), SweetAlert2 (notifikasi), FontAwesome (ikon) |
| **Web Server**  | Apache (XAMPP/Laragon) |

## Cara Penggunaan
- **Melihat Data** - Semua card menampilkan nilai sensor yang diperbarui tiap 5 detik.
- **Mode Edit** - Digunakan untuk menambahkaan card
  - Klik tombol Mode Edit di navbar kanan.
  - Tombol + Tambah Card muncul di navbar.
  - Setiap card memiliki ikon ✕ untuk menghapus card.
  - Klik + Tambah Card → pilih jenis (sensor, gauge, chart, button) → isi form modal → tambah.
- **Mode View** - Klik mode view jika hanya melihat dan memantau data.
- **Share** -  Klik Share → copy link web panel. Buka link tersebut di tab lain
