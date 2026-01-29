<?php
session_start();
if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header('location:index.php');
}
?>

<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Joie de Vivre - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
</head>
<body class="bg-gray-900 text-white">

<!-- NAVBAR -->
<nav class="fixed top-0 left-0 w-full bg-gray-900/50 backdrop-blur-md shadow-lg py-4 z-50">
    <div class="container mx-auto flex justify-between items-center px-4">
        <a href="index.php" class="text-2xl font-bold text-white">Joie de Vivre</a>
        
        <div class="hidden md:flex space-x-6">
            <a href="dashboard.php" class="text-gray-300 hover:text-white transition">Home</a>
            <a href="about.php" class="text-gray-300 hover:text-white transition">About</a>
            <a href="service.php" class="text-gray-300 hover:text-white transition">Services</a>
            <a href="berita.php" class="text-gray-300 hover:text-white transition">Berita</a>
        </div>

        <!-- Profile Dropdown -->
        <?php if (isset($_SESSION['username'])): ?>
        <div class="relative">
            <button onclick="toggleDropdown()" class="flex items-center space-x-2 text-white focus:outline-none">
                <img src="<?= $_SESSION['profile_picture'] ?? 'default.png' ?>" class="w-10 h-10 rounded-full border-2 border-white object-cover shadow-lg">
                <span class="hidden md:inline"><?= $_SESSION['username'] ?></span>
            </button>
            
            <div id="dropdownMenu" class="absolute right-0 mt-2 w-48 bg-gray-800/80 backdrop-blur-lg text-white rounded-lg shadow-lg py-2 hidden">
                <a href="profile.php" class="block px-4 py-2 hover:bg-gray-700 transition">Profile</a>
                <form action="dashboard.php" method="POST" class="block">
                    <button type="submit" name="logout" class="w-full text-left px-4 py-2 hover:bg-gray-700 transition">Logout</button>
                </form>
            </div>
        </div>
        <script>
            function toggleDropdown() {
                document.getElementById("dropdownMenu").classList.toggle("hidden");
            }
            document.addEventListener("click", function(event) {
                if (!event.target.closest("button")) {
                    document.getElementById("dropdownMenu").classList.add("hidden");
                }
            });
        </script>
        <?php endif; ?>
    </div>
</nav>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000 });
</script>

</body>
</html>
