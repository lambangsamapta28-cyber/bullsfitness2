<?php
session_start(); // Wajib ada di paling atas untuk baca session login
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Bull's Fitness</title>
    <!-- PWA Settings -->
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#DAA520">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="BullsFitness">
    <link rel="apple-touch-icon" href="img/icon-192.png">
        <link rel="stylesheet" href="style.css?v=3.0">
    <link rel="stylesheet" href="mobile.css?v=3.0">
</head>
<body>
    <header>
        <nav>
            <div class="logo"></div>
            <ul>
                <li><a href="index.php" class="active">Beranda</a></li>
                <li><a href="member.php">Member</a></li>
                <li><a href="tentang.php">Tentang</a></li>
                <li><a href="tip.php">Tips & Blog</a></li>
                
                <?php if(isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true): ?>
                    <li>
                        <a href="profile.php" class="user-menu">
                            <?= htmlspecialchars(explode(" ", $_SESSION['full_name'])[0]); ?>
                        </a>
                    </li>
                <?php else: ?>
                    <li><a href="login.php" style="font-weight: bold; color: #DAA520;">Login</a></li>
                <?php endif; ?>
                </ul>
        </nav>
    </header>
    
     <video class="back-video" autoplay muted loop>
                <source src="vid/Gym Promotional Video _ Cinematic Workout Advertisment.mp4" type="video/mp4">
     </video>

    <main>
        <section class="hero">
            <?php if(isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true): ?>
                <h1>Selamat Datang Kembali, <?= explode(" ", $_SESSION['full_name'])[0]; ?>!</h1>
                <p>Siap untuk latihan hari ini? Cek status membership Anda.</p>
                <a href="profile.php" class="cta-button">Cek Profil Saya</a>
            <?php else: ?>
                <h1>Start Your Fitness Experience With Bull's Fitness</h1>
                <p>Bergabunglah sekarang dan mulai perjalanan kebugaran Anda!</p>
                <a href="member.html" class="cta-button">Lihat Paket Member</a>
            <?php endif; ?>
        </section>

        <section class="section-below-video">
            <div class="why-us-content">
                <h3>Kenapa Memilih Bull's Fitness?</h3>
                <p>Di Bull's Fitness, kami percaya bahwa kekuatan sejati dibangun dengan tekad, bimbingan, dan peralatan yang tepat. Kami mendedikasikan gym kami untuk mereka yang serius ingin bertransformasi. Kami menawarkan fasilitas premium dengan koleksi peralatan strength training dan kardio terlengkap. Didukung oleh tim pelatih elit yang siap memandu setiap langkah Anda, serta komunitas yang suportif, kami menyediakan atmosfer sempurna bagi Anda untuk memecahkan rekor pribadi Anda. Ini bukan gym biasa. Ini adalah tempat Anda menjadi lebih kuat</p> 
            </div>

            <div class="cabang-content">
                <h2>Kunjungi Cabang Kami</h2>
                <p class="sub-judul">Temukan Bull's Fitness terdekat di kota Anda.</p>
    
                <div class="cabang-container">
                    <div class="cabang-item">
                        <div class="cabang-foto-placeholder">
                            <img src="img/cabang3.webp" alt="Foto Cabang Bekasi" class="cabang-foto-real">
                        </div>
                        <div class="cabang-info">
                            <h3>Bull's Fitness - Bekasi</h3>
                            <p>Jl. K.H. Noer Ali No. 177, Kayuringin Jaya, Bekasi Selatan, Kota Bekasi</p>
                            <a href="https://www.google.com/maps/search/Jl.+K.H.+Noer+Ali+No.+177,+Kayuringin+Jaya,+Bekasi+Selatan,+Kota+Bekasi" class="cta-button-cabang" target="_blank">Lihat Peta</a>
                        </div>
                    </div>
    
                    <div class="cabang-item">
                        <div class="cabang-foto-placeholder">
                            <img src="img/cabang1.jpeg" alt="Foto Cabang Jakarta" class="cabang-foto-real">
                        </div>
                        <div class="cabang-info">
                            <h3>Bull's Fitness - Jakarta</h3>
                            <p>Jl. Jend. Sudirman No. 12, Senayan, Kebayoran Baru, Jakarta Selatan</p>
                            <a href="https://www.google.com/maps/search/Jl.+Jend.+Sudirman+No.+12,+Senayan,+Kebayoran+Baru,+Jakarta+Selatan" class="cta-button-cabang" target="_blank">Lihat Peta</a>
                        </div>
                    </div>
    
                    <div class="cabang-item">
                        <div class="cabang-foto-placeholder">
                            <img src="img/cabang2.jpg" alt="Foto Cabang Depok" class="cabang-foto-real">
                        </div>
                        <div class="cabang-info">
                            <h3>Bull's Fitness - Depok</h3>
                            <p>Jl. Margonda Raya No. 358, Kemiri Muka, Beji, Kota Depok</p>
                            <a href="https://www.google.com/maps/search/Jl.+Margonda+Raya+No.+358,+Kemiri+Muka,+Beji,+Kota+Depok" class="cta-button-cabang" target="_blank">Lihat Peta</a>
                        </div>
                    </div>
                </div> 
            </div> 
        </section>    
    </main>

    <footer>
        <p>&copy; 2025 Bull's Fitness. Hak Cipta Dilindungi.</p>
    </footer>
    <script src="pwa.js"></script>
</body>
</html>

