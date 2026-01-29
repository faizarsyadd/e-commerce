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
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <style>
        .bg-scroll {
            background-size: cover;
            background-attachment: fixed;
            transition: background-position 0.5s ease-in-out, transform 0.3s ease-out;
        }
        .navbar {
            transition: background-color 0.3s ease-in-out;
        }
        .glow-button:hover {
            box-shadow: 0 0 15px rgba(255, 105, 180, 0.8);
        }
        .hero-overlay {
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.3));
        }
        .typing-text::after {
            content: '|';
            animation: blink 1s infinite;
        }
        @keyframes blink {
            50% { opacity: 0; }
        }
    </style>
</head>
<body class="bg-gray-900 text-white" x-data="{ showWelcome: <?php echo isset($_SESSION['welcome']) ? 'true' : 'false'; ?> }" x-init="setTimeout(() => showWelcome = false, 3000)">

<!-- NOTIFICATION -->
<?php if (isset($_SESSION['welcome'])): ?>
    <div x-show="showWelcome" class="fixed top-5 right-5 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg transition-opacity" x-transition>
        Welcome, <?= $_SESSION['username'] ?>!
    </div>
    <?php unset($_SESSION['welcome']); ?>
<?php endif; ?>

<?php include 'navbar.php';?>

<!-- HERO SECTION -->
<section class="relative h-screen flex items-center justify-center bg-scroll hero-overlay" style="background-image: url('https://source.unsplash.com/1600x900/?fashion');">
    <div class="text-center" data-aos="fade-up" data-aos-duration="1000">
        <h1 class="text-5xl font-extrabold text-white drop-shadow-lg">Welcome to <span class="text-rose-400">Joie de Vivre</span></h1>
        <p class="mt-4 text-lg text-gray-300 drop-shadow-md typing-text">Discover the best fashion trends with us!</p>
        <a href="beli.php" class="mt-6 inline-block bg-rose-500 px-6 py-3 rounded text-white font-semibold hover:bg-rose-600 glow-button transition" data-aos="fade-up" data-aos-delay="400">Shop Now</a>
    </div>
</section>

<script>
    AOS.init();
    window.addEventListener('scroll', function () {
        let offset = window.scrollY;
        document.querySelector('.bg-scroll').style.backgroundPosition = 'center ' + (offset * 0.5) + 'px';
        document.querySelector('.bg-scroll').style.transform = 'scale(' + (1 + offset * 0.0005) + ')';
        
        if (offset > 50) {
            document.getElementById('navbar').classList.add('bg-gray-900', 'shadow-lg');
        } else {
            document.getElementById('navbar').classList.remove('bg-gray-900', 'shadow-lg');
        }
    });
</script>

</body>
</html>
