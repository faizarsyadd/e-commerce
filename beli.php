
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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penjualan Produk</title>
    <link href="src/output.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

</head>
<body class="bg-gray-900 text-white">
   
<?php include 'navbar.php';?>

    <!-- Produk Section -->
    <div class="container mx-auto p-8">
        <h2 class="text-3xl font-bold mb-6 text-center"></h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-6">
            <!-- Produk 1 -->
            <div class="bg-gray-800 p-4 rounded-lg shadow-lg hover:shadow-xl transition transform hover:scale-105">
                <img src="1.jpeg" alt="Produk 1" class="w-full h-56 object-cover rounded-lg">
                <h3 class="text-lg font-semibold mt-2">artikel 1</h3>
                <p class="text-gray-400">Rp 1.500.000</p>
                <button class="mt-3 bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded-lg w-full font-semibold">Beli Sekarang</button>
            </div>
            
            <!-- Produk 2 -->
            <div class="bg-gray-800 p-4 rounded-lg shadow-lg hover:shadow-xl transition transform hover:scale-105">
                <img src="2.jpeg" alt="Produk 2" class="w-full h-56 object-cover rounded-lg">
                <h3 class="text-lg font-semibold mt-2">artikel 2</h3>
                <p class="text-gray-400">Rp 2.000.000</p>
                <button class="mt-3 bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded-lg w-full font-semibold">Beli Sekarang</button>
            </div>
            
            <!-- Produk 3 -->
            <div class="bg-gray-800 p-4 rounded-lg shadow-lg hover:shadow-xl transition transform hover:scale-105">
                <img src="3.jpeg" alt="Produk 3" class="w-full h-56 object-cover rounded-lg">
                <h3 class="text-lg font-semibold mt-2">artikel 3</h3>
                <p class="text-gray-400">Rp 1.200.000</p>
                <button class="mt-3 bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded-lg w-full font-semibold">Beli Sekarang</button>
            </div>
            
            <!-- Produk 4 -->
            <div class="bg-gray-800 p-4 rounded-lg shadow-lg hover:shadow-xl transition transform hover:scale-105">
                <img src="4.jpeg" alt="Produk 4" class="w-full h-56 object-cover rounded-lg">
                <h3 class="text-lg font-semibold mt-2">artikel 4</h3>
                <p class="text-gray-400">Rp 850.000</p>
                <button class="mt-3 bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded-lg w-full font-semibold">Beli Sekarang</button>
            </div>
            
            <!-- Produk 5 -->
            <div class="bg-gray-800 p-4 rounded-lg shadow-lg hover:shadow-xl transition transform hover:scale-105">
                <img src="5.jpeg" alt="Produk 5" class="w-full h-56 object-cover rounded-lg">
                <h3 class="text-lg font-semibold mt-2">artikel 5</h3>
                <p class="text-gray-400">Rp 950.000</p>
                <button class="mt-3 bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded-lg w-full font-semibold">Beli Sekarang</button>
            </div>
            
            <!-- Produk 6 -->
            <div class="bg-gray-800 p-4 rounded-lg shadow-lg hover:shadow-xl transition transform hover:scale-105">
                <img src="6.jpeg" alt="Produk 6" class="w-full h-56 object-cover rounded-lg">
                <h3 class="text-lg font-semibold mt-2">artikel 6</h3>
                <p class="text-gray-400">Rp 500.000</p>
                <button class="mt-3 bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded-lg w-full font-semibold">Beli Sekarang</button>
            </div>
        </div>
    </div>
</body>
</html>
