<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan Database</title>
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

    <?php include 'sidebar.php'; ?> <!-- jika ingin menyertakan sidebar, buat komponen terpisah -->
    <div class="main-content ml-48 p-6">
        <h1 class="text-2xl font-bold">Status Koneksi Database</h1>
        <p class="mt-2">Host: localhost</p>
        <p>Database: iot_db</p>
        <p>Status: <span class="text-green-500">Terhubung</span></p>
        <p class="mt-4 text-sm text-gray-500">*Halaman ini hanya menampilkan informasi. Untuk mengubah koneksi, edit file config/database.php</p>
    </div>
</body>
</html>