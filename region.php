<?php
// region.php
require 'db.php';

$slug = isset($_GET['slug']) ? $_GET['slug'] : '';
if (!$slug) {
  header('Location: index.php'); exit;
}

$stmt = $pdo->prepare("SELECT * FROM regions WHERE slug = ?");
$stmt->execute([$slug]);
$region = $stmt->fetch();
if (!$region) {
  echo "Daerah tidak ditemukan."; exit;
}

$stmt2 = $pdo->prepare("SELECT * FROM cultural_items WHERE region_id = ? ORDER BY category, id");
$stmt2->execute([$region['id']]);
$items = $stmt2->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title><?=htmlspecialchars($region['name'])?> - Kebudayaan Sulut</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/style.css">
  <style>
    body {
      background: url('assets/images/bg-sulut.jpg') no-repeat center center fixed;
      background-size: cover;
      font-family: "Poppins", sans-serif;
      margin: 0;
      color: #222;
    }
    .overlay-bg {
      background: rgba(42, 46, 51, 0.92);
      min-height: 100vh;
      padding: 40px 20px;
    }
    .region-title {
      text-align: center;
      margin-bottom: 30px;
    }
    .region-title h1 {
      font-size: 2.2rem;
      margin: 0;
      color: #eff7f7ff;
    }
    .region-title p {
      font-size: 1rem;
      color: #f8f6f6ff;
      max-width: 700px;
      margin: 10px auto 0;
      line-height: 1.6;
    }
    .items-container {
      max-width: 800px;
      margin: auto;
      display: flex;
      flex-direction: column;
      gap: 25px;
    }
    .item-card {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
      text-align: center;
    }
    .item-card img {
      max-width: 100%;
      max-height: 250px;
      object-fit: contain;
      margin-bottom: 15px;
      border-radius: 8px;
    }
    .item-card h3 {
      margin: 0 0 10px;
      font-size: 1.4rem;
      color: #2e2f30ff;
    }
    .item-card p {
      font-size: 1rem;
      line-height: 1.7;
      text-align: justify;
    }
    .back {
      display: inline-block;
      margin-bottom: 20px;
      text-decoration: none;
      color: #eef5f7ff;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="overlay-bg">
    <a class="back" href="index.php">&larr; Kembali</a>
    <div class="region-title">
      <h1><?=htmlspecialchars($region['name'])?></h1>
      <p><?=htmlspecialchars($region['description'])?></p>
    </div>

    <div class="items-container">
      <?php if (count($items)===0): ?>
        <p>Belum ada detail budaya untuk daerah ini.</p>
      <?php else: ?>
        <?php foreach($items as $it): ?>
          <div class="item-card">
            <?php if (!empty($it['image'])): ?>
              <img src="<?=htmlspecialchars($it['image'])?>" alt="<?=htmlspecialchars($it['title'])?>">
            <?php endif; ?>
            <h3><?=htmlspecialchars($it['title'])?> <span style="font-size:0.9rem; color:#777;">[<?=htmlspecialchars($it['category'])?>]</span></h3>
            <p><?=nl2br(htmlspecialchars($it['description']))?></p>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
