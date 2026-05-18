<?php
session_start();
include __DIR__ . '/../koneksi.php';

// memeriksa btn registrasi telah di tekan(kirim)
if (isset($_POST['registrasi'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $insert = mysqli_query($koneksi, "INSERT INTO users (username,password,role) VALUES ('$username','$password','user')");

    // $hash_password = password_hash($password, PASSWORD_DEFAULT);
    if ($insert) {
        // jika insert berhasil , langsung set session
        $_SESSION['username'] = $username;
        $_SESSION['role'] = "user";

        header('location: ../user.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Manajemen Data Alumni</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="text-neutral-900 min-h-screen flex items-center justify-center font-sans antialiased p-4 relative overflow-hidden bg-neutral-50">

    <div class="absolute inset-0 -z-30">
        <div id="bg-slide-1" class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-100"></div>
        <div id="bg-slide-2" class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-0"></div>
    </div>

    <div class="absolute inset-0 bg-neutral-950/60 -z-20 backdrop-blur-[2px]"></div>

    <main class="w-full max-w-md relative z-10">

        <form action="register.php" method="post"
            class="bg-white p-8 rounded-lg shadow-xl border border-neutral-200 flex flex-col gap-5">

            <div class="flex flex-col items-center text-center gap-3 mb-2">
                <img src="../img/logo.png" alt="Logo SMK Telkom" class="w-16 h-16 object-contain rounded-md border border-neutral-200 p-1 bg-white">

                <div class="flex flex-col gap-1">
                    <h1 class="text-xl font-bold tracking-tight text-neutral-900">
                        Manajemen Data Alumni
                    </h1>
                    <div>
                        <span class="text-[11px] font-semibold tracking-wider uppercase bg-neutral-100 text-neutral-800 px-2.5 py-0.5 rounded border border-neutral-200">
                            SMK Telkom Lampung
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-neutral-700 uppercase tracking-wider">Username</label>
                <input type="text" name="username" placeholder="Buat Username Baru"
                    class="w-full px-3 py-2.5 rounded-md border border-neutral-300 bg-white text-neutral-900 text-sm placeholder-neutral-400 focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all duration-200" required>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-neutral-700 uppercase tracking-wider">Password</label>
                <input type="password" name="password" placeholder="Buat Password Baru"
                    class="w-full px-3 py-2.5 rounded-md border border-neutral-300 bg-white text-neutral-900 text-sm placeholder-neutral-400 focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all duration-200" required>
            </div>

            <div class="flex flex-col gap-4 mt-2">
                <button type="submit" name="registrasi"
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-4 rounded-md shadow-sm transition-colors duration-200 text-sm cursor-pointer text-center tracking-wide">
                    Daftar Sekarang
                </button>

                <div class="w-full h-[1px] bg-neutral-200"></div>

                <p class="text-xs text-neutral-600 text-center font-medium">
                    Sudah punya akun?
                    <a href="login.php" class="text-neutral-900 font-bold hover:text-red-600 hover:underline transition-colors duration-200 ml-1">
                        Masuk disini
                    </a>
                </p>
            </div>

        </form>

    </main>

    <script>
        // Memasukkan path foto tangga ke indeks pertama slideshow agar serasi dengan halaman login
        const images = [
            '../img/backgroud_telkom.jpeg',
            '../img/bg3.png',
            '../img/bg1.jpg',
            '../img/bg2.jpg'
        ];

        let currentIndex = 0;
        const slide1 = document.getElementById('bg-slide-1');
        const slide2 = document.getElementById('bg-slide-2');

        slide1.style.backgroundImage = `url('${images[0]}')`;
        slide2.style.backgroundImage = `url('${images[1]}')`;

        let isSlide1Active = true;

        function changeBackground() {
            currentIndex = (currentIndex + 1) % images.length;
            const nextImage = images[currentIndex];

            if (isSlide1Active) {
                slide2.style.backgroundImage = `url('${nextImage}')`;
                slide1.classList.replace('opacity-100', 'opacity-0');
                slide2.classList.replace('opacity-0', 'opacity-100');
            } else {
                slide1.style.backgroundImage = `url('${nextImage}')`;
                slide2.classList.replace('opacity-100', 'opacity-0');
                slide1.classList.replace('opacity-0', 'opacity-100');
            }
            isSlide1Active = !isSlide1Active;
        }

        setInterval(changeBackground, 4000); 
    </script>
</body>

</html>