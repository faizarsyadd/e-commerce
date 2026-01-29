<?php 
require_once __DIR__ . '/../private/config.php';
session_start([
    'cookie_httponly' => true,
    'cookie_secure' => isset($_SERVER['HTTPS']),
    'cookie_samesite' => 'Strict'
]);

$register_message = "";

if (isset($_SESSION["is_login"])) {
    header("Location: dashboard.php");
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF token is invalid");
    }

    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($username) || empty($email) || empty($password)) {
        $register_message = "Semua kolom harus diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $register_message = "Format email tidak valid!";
    } elseif (strlen($password) < 6) {
        $register_message = "Password harus minimal 6 karakter!";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            $existingUser = $stmt->fetch();

            if ($existingUser) {
                $register_message = "Username atau email sudah digunakan!";
            } else {
                $hash_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
                $stmt->execute([$username, $email, $hash_password]);
                $register_message = "Daftar akun berhasil! Silakan klik login.";
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $register_message = "Terjadi kesalahan, coba lagi!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - JDV.CO</title>
    <link href="src/output.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
</head>
<body class="bg-gray-900 text-white">
    
<!-- NAVBAR -->
<nav class="fixed top-0 left-0 w-full bg-gray-900/50 backdrop-blur-md shadow-lg py-4 z-50">
    <div class="container mx-auto flex justify-between items-center px-4">
        <a href="index.php" class="text-2xl font-bold text-white">Joie de Vivre</a>
    
      </nav>

    <section class="flex items-center justify-center min-h-screen px-6">
        <div class="bg-gray-800 p-8 rounded-lg shadow-lg w-full max-w-md" data-aos="fade-up">
            <h2 class="text-3xl font-bold text-center text-white mb-4">Daftar Akun</h2>
            <p class="text-center text-gray-400 mb-6">Silakan daftar untuk membuat akun baru.</p>
            <i class="text-red-400 block text-center mb-4"><?php echo $register_message; ?></i>

            <form action="register.php" method="POST" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <div>
                    <label class="block text-gray-300">Username</label>
                    <input type="text" name="username" required 
                           class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:outline-none focus:ring focus:ring-rose-500" placeholder="Masukkan username">
                </div>
                <div>
                    <label class="block text-gray-300">Email</label>
                    <input type="email" name="email" required 
                           class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:outline-none focus:ring focus:ring-rose-500" placeholder="Masukkan email">
                </div>
                <div>
                    <label class="block text-gray-300">Password</label>
                    <input type="password" name="password" required 
                           class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:outline-none focus:ring focus:ring-rose-500" placeholder="Masukkan password">
                </div>
                <div class="flex justify-between items-center">
                    <p class="text-sm text-gray-400">Sudah punya akun? <a href="index.php" class="text-rose-500">Login</a></p>
                    <button type="submit" class="bg-rose-500 hover:bg-rose-600 text-white py-2 px-6 rounded-lg">Daftar</button>
                </div>
            </form>
        </div>
    </section>

    <?php include "layout/footer.html"?>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
        });
    </script>
</body>
</html>
