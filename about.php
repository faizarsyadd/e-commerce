<?php 
require_once __DIR__ . '/../private/config.php';
session_start();

// Pastikan user sudah login
if (!isset($_SESSION['is_login'])) {
    header("Location: index.php");
    exit;
}

$username = $_SESSION['username'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

// Jika data user tidak ditemukan, buat array default
if (!$user) {
    $user = [
        'username' => 'Guest',
        'email' => 'guest@example.com',
        'profile_picture' => 'default-profile.png'
    ];
}

// Set gambar profil default jika belum ada
$profile_picture = !empty($user['profile_picture']) ? 'uploads/' . $user['profile_picture'] : 'uploads/default-profile.png';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - JDV.CO</title>
    <link href="src/output.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
</head>
<body class="bg-gray-900 text-white">
   
<?php include 'navbar.php';?>

    <!-- JUDUL HALAMAN -->
    <div class="text-center py-20 bg-gray-900 text-white">
        <h1 class="text-4xl font-bold">Tentang Kami</h1>
        <p class="text-lg mt-2">Mengenal lebih dekat siapa kami</p>
    </div>

    <!-- KONTEN ABOUT -->
    <div class="container mx-auto px-4 py-10 text-center">
        <div class="bg-gray-800 p-6 rounded-lg shadow-lg" data-aos="fade-up">
            <p class="text-gray-400 text-lg leading-relaxed">
                Selamat datang di JDV.CO! Kami adalah tim yang berkomitmen untuk menyediakan produk berkualitas tinggi dan layanan terbaik untuk pelanggan kami.
                Dengan pengalaman dan dedikasi, kami selalu berusaha memberikan pengalaman belanja yang mudah dan menyenangkan.
            </p>
            <p class="text-gray-400 text-lg leading-relaxed mt-4">
                Jika ada pertanyaan, jangan ragu untuk menghubungi kami melalui WhatsApp atau media sosial kami.
            </p>
        </div>
        <p class="flex justify-center mt-6">Chat <a class="text-blue-400 ml-1" href="https://wa.me/6282311339907?">admin</a></p>
    </div>

    <!-- FOOTER -->
    <footer class="fixed bottom-0 w-full bg-gray-800 text-white text-center py-3 ">
        <p>© 2025 JDV.CO. Semua Hak Dilindungi.</p>
    </footer>

    <!-- AOS SCRIPT -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
        });
    </script>
</body>
</html>
