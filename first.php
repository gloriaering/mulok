<?php
// first.php
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Welcome - Kebudayaan Sulut</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&display=swap');

    body {
      margin: 0;
      padding: 0;
      background: radial-gradient(circle at top, #0d0d0d, #1a1a1a, #000); /* gradasi malam */
      color: #fff;
      font-family: 'Orbitron', Arial, sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      text-align: center;
      overflow: hidden;
    }

    /* efek bintang acak di background */
    body::before {
      content: '';
      position: absolute;
      top: 0; left: 0;
      width: 100%;
      height: 100%;
      background: 
        radial-gradient(2px 2px at 20% 30%, #fff, transparent),
        radial-gradient(1.5px 1.5px at 40% 60%, #fff, transparent),
        radial-gradient(2px 2px at 70% 20%, #fff, transparent),
        radial-gradient(1px 1px at 80% 80%, #fff, transparent);
      background-repeat: repeat;
      z-index: 0;
    }

    .hero-center {
      position: relative;
      z-index: 1;
      max-width: 800px;
      padding: 20px;
      background: rgba(0,0,0,0.4); /* transparan gelap */
      border-radius: 16px;
      box-shadow: 0 0 40px rgba(62, 95, 243, 1)
    }

    .welcome-big {
      font-size: 6rem;
      font-weight: 700;
      margin: 0 0 20px;
      letter-spacing: 6px;
      text-shadow: 0 0 10px rgba(243, 231, 62, 1), 0 0 20px rgba(208, 211, 9, 1), 0 0 30px rgba(245, 241, 18, 1);
    }

    .welcome-sub {
      font-size: 1.5rem;
      font-weight: 400;
      margin: 0 0 40px;
      opacity: 0.85;
      text-shadow: 0 0 8px rgba(240, 217, 12, 1);
    }

    .btn-primary {
      display: inline-block;
      padding: 14px 32px;
      background: linear-gradient(135deg, rgba(235, 220, 18, 1), rgba(238, 224, 33, 1));
      color: #fff;
      border-radius: 12px;
      text-decoration: none;
      font-size: 1.2rem;
      font-weight: 700;
      transition: 0.3s ease;
      box-shadow: 0 0 20px rgba(227, 241, 31, 0.5), 0 4px 12px rgba(0,0,0,0.5);
    }

    .btn-primary:hover {
      transform: translateY(-3px) scale(1.05);
      box-shadow: 0 0 30px #ffd700(0,255,255,0.8), 0 6px 20px rgba(14, 22, 22, 0.6);
      background: linear-gradient(135deg, rgba(238, 241, 243, 1), #ffd700);
    }

    .helper {
      margin-top: 20px;
      font-size: 0.95rem;
      opacity: 0.6;
    }

    @media (max-width:600px) {
      .welcome-big { font-size: 3.5rem; }
      .welcome-sub { font-size: 1.1rem; margin-bottom: 30px; }
      .btn-primary { font-size: 1rem; padding: 12px 26px; }
    }
  </style>
</head>
<body>
  <div class="hero-center">
    <h1 class="welcome-big">WELCOME</h1>
    <p class="welcome-sub">Jelajahi budaya Sulawesi Utara</p>
    <a class="btn-primary" href="index.php">Click Here</a>
    <p class="helper">(Klik untuk masuk ke halaman budaya)</p>
  </div>
</body>
</html>
