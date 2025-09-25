<?php
// index.php
require 'db.php';
$stmt = $pdo->query("SELECT id, name, slug, hero_image, description FROM regions ORDER BY id ASC");
$regions = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Kebudayaan Sulut</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/style.css">
  <!-- Animasi Scroll -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css"/>
</head>
<body class="bg-pattern">
  <!-- Header -->
  <header class="site-header">
    <div class="container">
      <h2 data-aos="fade-down">✨ Kebudayaan Sulawesi Utara ✨</h2>
      <p data-aos="fade-up">Daerah: Bolaang Mongondow, Minahasa, Sangihe, Talaud</p>
    </div>
  </header>

  <!-- Grid daerah -->
  <main class="container grid-regions">
    <?php foreach($regions as $r): ?>
      <a class="region-card" href="region.php?slug=<?=htmlspecialchars($r['slug'])?>" data-aos="zoom-in">
        <div class="region-image-wrap">
          <img src="<?=htmlspecialchars($r['hero_image'])?>" alt="<?=htmlspecialchars($r['name'])?>" class="region-image">
        </div>
        <div class="region-info">
          <h3><?=htmlspecialchars($r['name'])?></h3>
          <p class="short"><?=htmlspecialchars(substr($r['description'],0,120))?>...</p>
        </div>
      </a>
    <?php endforeach; ?>
  </main>
  <!-- Footer -->
  <footer class="site-footer">
    <p>© <?=date('Y')?> Kebudayaan Sulut | Dibuat dengan ❤️ untuk Nusantara</p>
  </footer>

  <!-- Animasi Scroll -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <script>
    AOS.init({ duration: 1200, once: true });
  </script>

  <!-- Background Musik (opsional) -->
  <!--
  <audio autoplay loop hidden>
    <source src="assets/music/kolintang.mp3" type="audio/mpeg">
  </audio>
  -->

  <script src="assets/js/script.js"></script>
</body>
</html>
