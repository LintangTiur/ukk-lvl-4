<?php
session_start();
include __DIR__ . '/../koneksi.php';

// Proteksi halaman: Pastikan hanya admin yang bisa menambah data
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header('location: ../auth/login.php');
    exit();
}

// Inisialisasi variabel pesan
$error_msg = "";

// Memeriksa apakah form telah dikirimkan menggunakan method POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Ambil data dari form dan bersihkan dari karakter berbahaya
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $angkatan = mysqli_real_escape_string($koneksi, $_POST['angkatan']);
    $jurusan  = mysqli_real_escape_string($koneksi, $_POST['jurusan']);

    // Validasi sederhana agar memastikan semua field terisi
    if (!empty($nama) && !empty($angkatan) && !empty($jurusan)) {
        
        // Query INSERT disesuaikan dengan struktur tabel kamu (Id diabaikan karena AUTO_INCREMENT)
        $query = "INSERT INTO alumni (nama, angkatan, jurusan) VALUES ('$nama', '$angkatan', '$jurusan')";
        $insert = mysqli_query($koneksi, $query);

        if ($insert) {
            // Jika berhasil disimpan, alihkan ke dashboard admin
            header('location: dashboard.php');
            exit();
        } else {
            $error_msg = "Gagal menyimpan ke database: " . mysqli_error($koneksi);
        }
    } else {
        $error_msg = "Semua kolom formulir wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Alumni - Manajemen Data Alumni</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-[url('../img/backgroud_telkom.jpeg')] bg-cover bg-center bg-no-repeat bg-fixed text-neutral-900 min-h-screen flex items-center justify-center font-sans antialiased p-4 relative m-0">

    <div class="absolute inset-0 bg-neutral-950/60 z-0 backdrop-blur-[2px]"></div>

    <main class="w-full max-w-md relative z-10">
        
        <div class="mb-4">
            <a href="dashboard.php" class="inline-flex items-center gap-2 text-xs font-semibold text-white/80 hover:text-white bg-white/10 hover:bg-white/20 px-3 py-1.5 rounded-md border border-white/10 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m12 19-7-7 7-7"/>
                    <path d="M19 12H5"/>
                </svg>
                Kembali ke Dashboard
            </a>
        </div>

        <form action="create.php" method="POST" class="bg-white p-8 rounded-lg shadow-xl border border-neutral-200 flex flex-col gap-5">
            
            <div>
                <h1 class="text-xl font-bold tracking-tight text-neutral-900">Tambah Data Alumni</h1>
                <p class="text-xs text-neutral-500 mt-0.5">Masukkan data informasi alumni dengan benar.</p>
            </div>

            <?php if (!empty($error_msg)) : ?>
                <div class="bg-red-50 border border-red-200 p-3 rounded-md flex items-start gap-2.5">
                    <div class="text-red-700 text-xs font-medium"><?= $error_msg; ?></div>
                </div>
            <?php endif; ?>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-neutral-700 uppercase tracking-wider">Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Masukkan nama lengkap"
                    class="w-full px-3 py-2.5 rounded-md border border-neutral-300 bg-white text-neutral-900 text-sm placeholder-neutral-400 focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all duration-200" required>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-neutral-700 uppercase tracking-wider">Tahun Lulus</label>
                <input type="number" name="angkatan" placeholder="Contoh: 2025" min="1900" max="2100"
                    class="w-full px-3 py-2.5 rounded-md border border-neutral-300 bg-white text-neutral-900 text-sm placeholder-neutral-400 focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all duration-200" required>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-neutral-700 uppercase tracking-wider">Jurusan / Program Studi</label>
                <select name="jurusan" class="w-full px-3 py-2.5 rounded-md border border-neutral-300 bg-white text-neutral-900 text-sm focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all duration-200" required>
                    <option value="" disabled selected>Pilih Jurusan</option>   
                    <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                    <option value="Teknik Komputer dan Jaringan">Teknik Komputer dan Jaringan</option>
                    <option value="Animasi">Animasi</option>
                    <option value="Teknik Jaringan Akses Telekomunikasi">Teknik Jaringan Akses Telekomunikasi</option>
                </select>
            </div>

            <div class="mt-2">
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-4 rounded-md shadow-sm transition-colors duration-200 text-sm cursor-pointer text-center tracking-wide flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                        <polyline points="7 3 7 8 15 8"/>
                    </svg>
                    Simpan Data Alumni
                </button>
            </div>
        </form>
    </main>

</body>
</html>