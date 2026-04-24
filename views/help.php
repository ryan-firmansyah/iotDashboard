<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bantuan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .sidebar-fixed {
            width: 12rem;
            position: fixed;
            top: 3rem;
            left: 0;
            bottom: 0;
            background-color: #1f2937;
            z-index: 10;
        }
        .main-content {
            margin-left: 12rem;
            margin-top: 4rem;
            padding: 1rem;
        }
        @media (max-width: 768px) {
            .sidebar-fixed {
                width: 100%;
                height: auto;
                position: relative;
                top: 0;
            }
            .main-content {
                margin-left: 0;
                margin-top: 0;
            }
        }
    </style>
</head>
<body class="bg-gray-100">
    <?php include 'navbar.php'; ?>

    <?php include 'sidebar.php'; ?>
    
    <div class="main-content">
        <div class="container mx-auto px-4 py-6 max-w-4xl">
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800"> Panduan Penggunaan</h1>
                <p class="text-gray-500">Cara menggunakan dashboard IoT secara lengkap</p>
            </div>

            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <h2 class="text-xl font-semibold mb-3">1. Dasbor Dinamis (Dashboard)</h2>
                <p>Dashboard menampilkan card-card yang dapat diatur sendiri. Card bisa berupa:</p>
                <ul class="list-disc ml-6 mt-2 space-y-1">
                    <li><strong>Value Display</strong> – menampilkan nilai numerik (suhu, kelembaban, cahaya) dalam bentuk kartu.</li>
                    <li><strong>Gauge</strong> – penunjuk analog untuk kelembaban tanah (0-100%).</li>
                    <li><strong>Chart</strong> – grafik garis untuk melihat tren data sensor.</li>
                    <li><strong>Button</strong> – tombol toggle untuk mengontrol aktuator (misal pompa).</li>
                </ul>
                <p class="mt-2">Data sensor diperbarui setiap 5 detik secara otomatis.</p>
            </div>

            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <h2 class="text-xl font-semibold mb-3">2. Mode Edit & Menambah Card</h2>
                <p>Klik tombol <span class="bg-blue-600 text-white px-2 py-1 rounded">Mode Edit</span> di navbar kanan. Setelah masuk mode edit:</p>
                <ul class="list-disc ml-6 mt-2 space-y-1">
                    <li>Tombol <span class="bg-green-500 text-white px-2 py-1 rounded">+ Tambah Card</span> akan muncul di bawah dashboard.</li>
                    <li>Klik tombol tersebut, akan muncul <strong>form modal</strong> untuk memilih jenis card dan mengisi data.</li>
                    <li>Setelah mengisi, klik <strong>Tambah</strong> – card baru langsung muncul.</li>
                    <li>Setiap card memiliki ikon <span class="text-red-500">✕</span> di pojok kanan atas untuk menghapus card (hanya di mode edit).</li>
                    <li>Klik <span class="bg-blue-600 text-white px-2 py-1 rounded">Mode View</span> untuk keluar dari mode edit.</li>
                </ul>
                <div class="mt-3 bg-yellow-50 border-l-4 border-yellow-400 p-3 text-sm">
                    💡 <strong>Tips:</strong> Gunakan mode edit untuk menyesuaikan dashboard sesuai kebutuhan. Semua perubahan disimpan di database.
                </div>
            </div>

            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <h2 class="text-xl font-semibold mb-3">3. Membagikan Dashboard (Fitur Share)</h2>
                <p>Di navbar (saat mode view), terdapat tombol <span class="bg-green-600 text-white px-2 py-1 rounded">Share</span>.</p>
                <ul class="list-disc ml-6 mt-2 space-y-1">
                    <li>Klik tombol tersebut, maka link <strong>view-only</strong> akan disalin ke clipboard.</li>
                    <li>Link tersebut dapat dibagikan ke orang lain. Saat dibuka, dashboard hanya menampilkan card-card tanpa sidebar, navbar, tombol edit, dan tidak bisa mengubah apapun (hanya lihat).</li>
                    <li>Tombol kontrol (toggle) pada mode view-only akan menampilkan peringatan bahwa tidak dapat mengontrol.</li>
                </ul>
            </div>

            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <h2 class="text-xl font-semibold mb-3">4. Menu Lain</h2>
                <ul class="list-disc ml-6 space-y-1">
                    <li><strong>Database</strong> – menampilkan status koneksi database (informasi teknis).</li>
                    <li><strong>Help</strong> – halaman ini.</li>
                </ul>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-xl font-semibold mb-3">Butuh Bantuan Lebih Lanjut?</h2>
                <p>Jika mengalami kendala teknis, pastikan:</p>
                <ul class="list-disc ml-6 mt-2">
                    <li>Server lokal (XAMPP/Laragon) berjalan dengan baik.</li>
                    <li>Database <code>iot_db</code> sudah di-import dan berisi tabel <code>dashboard_config</code>, <code>sensor_readings</code>, <code>switch_state</code>.</li>
                    <li>Cek console browser (F12) untuk melihat error JavaScript.</li>
                    <li>Pastikan file <code>components/functions.js</code> sudah benar dan terload.</li>
                </ul>
                <p class="mt-4 text-sm text-gray-500">Dashboard ini dibuat untuk memenuhi UJK Junior Web Programmer dengan konsep dinamis dan IoT.</p>
            </div>
        </div>
    </div>
</body>
</html>