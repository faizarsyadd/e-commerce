<?php 
require_once __DIR__ . '/../private/config.php';
session_start([
    'cookie_httponly' => true,  // Mencegah akses JavaScript ke session
    'cookie_secure' => isset($_SERVER['HTTPS']), // Hanya untuk HTTPS
    'cookie_samesite' => 'Strict' // Mencegah CSRF
]);

// Jika user sudah login, langsung redirect ke dashboard
if (isset($_SESSION["is_login"])) {
    header("Location: dashboard.php");
    exit;
}

$login_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION["username"] = $user["username"];
        $_SESSION["is_login"] = true;

        header("Location: dashboard.php");
        exit;
    } else {
        $login_message = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - JDV.CO</title>
    <link href="src/output.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
</head>
<body class="bg-gray-900 text-white">

<!-- NAVBAR -->
<nav class="fixed top-0 left-0 w-full bg-gray-900/50 backdrop-blur-md shadow-lg py-4 z-50">
    <div class="container mx-auto flex justify-between items-center px-4">
        <a href="index.php" class="text-2xl font-bold text-white">Joie de Vivre</a>
        
      </nav>
       


    <!-- LOGIN FORM -->
    <section class="flex items-center justify-center min-h-screen px-6">
        <div class="bg-gray-800 p-8 rounded-lg shadow-lg w-full max-w-md" data-aos="fade-up">
            <h2 class="text-3xl font-bold text-center text-white mb-4">Login</h2>
            <p class="text-center text-gray-400 mb-6">Silakan login untuk mengakses akun Anda.</p>
            <i class="text-red-400 block text-center mb-4"><?php echo $login_message; ?></i>
            
            <form action="index.php" method="POST" class="space-y-4">
                <div>
                    <label for="username" class="block text-gray-300">Username</label>
                    <input type="text" id="username" name="username" class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:outline-none focus:ring focus:ring-rose-500" placeholder="Masukkan username" required>
                </div>
                <div>
                    <label for="password" class="block text-gray-300">Password</label>
                    <input type="password" id="password" name="password" class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:outline-none focus:ring focus:ring-rose-500" placeholder="Masukkan password" required>
                </div>
                <div class="flex justify-between items-center">
                    <p class="text-sm text-gray-400">Belum punya akun? <a href="register.php" class="text-rose-500">Daftar</a></p>
                    <button type="submit" name="login" class="bg-rose-500 hover:bg-rose-600 text-white py-2 px-6 rounded-lg">Login</button>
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
