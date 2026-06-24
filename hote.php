<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Offres Coworking Modernes</title>
  <style>
    body {
      margin: 0; padding: 40px;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f0f2f5;
    }
    nav{
      display: flex;
      justify-content: space-between;
      margin-bottom: 5%;
    }
    .imge{
      width: 900px;
      

    }
    .card {
      position: relative;
      width: 300px;
      background: white;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }
    .card:hover {
      transform: translateY(-10px);
    }
    .card::before {
      content: "";
      position: absolute;
      top: 50%; left: 50%;
      width: 180px; height: 360px;
      background: #f7f7f7;
      transform: translate(-50%, -50%) skew(-20deg);
      z-index: -1;
      transition: background 0.3s;
    }
    .card:hover::before {
      background: #fef3c7;
    }
    .img-container {
      width: 100%;
      height: 180px;
      background-size: cover;
      background-position: center;
    }
    .card-body {
      padding: 20px;
    }
    .card-title {
      margin: 10px 0;
      font-size: 1.5em;
      color: #333;
    }
    .card-body p {
      font-size: 0.95em;
      line-height: 1.4;
      color: #555;
    }
    .extras {
      list-style: none;
      padding: 10px 0;
      margin: 0;
    }
    .extras li {
      font-size: 0.9em;
      margin: 6px 0;
    }
    .btn {
      display: inline-block;
      margin-top: 10px;
      padding: 10px 20px;
      background: #e63900;
      color: #fff;
      border-radius: 25px;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.3s;
    }
    .btn:hover {
      background: #bf2d00;
      
    }
  
  
    
  </style>
</head>
<body>
  <h1 style="text-align:center; color:#333;">Hot Desk</h1>
  <div class="cards">

    <!-- Offre 1 -->
     <nav >
    <div class="card">
      <div class="img-container" style="background-image:url('image/images (1).jpeg');"></div>
      <div class="card-body">
        <div class="card-title">Bureaux privatifs</div>
        <p><strong>Surface :</strong> 25 m² (1–2 pers.)<br>
           <strong>Matériaux :</strong> bois recyclé + panneaux acoustiques<br>
           <strong>PCs inclus :</strong> 2 stations i5 / 16 GB RAM</p>
        <p><strong>Design :</strong> couleurs naturelles, plantes & éclairage LED doux</p>
        <ul class="extras">
          <li>🔇 Isolation phonique renforcée</li>
          <li>🌐 Wi‑Fi + Ethernet 1 Gbps</li>
          <li>🖨 Imprimante partagée</li>
          <li>☕ Coin café/thé + frigo</li>
        </ul>
        <a href="paiment.php" class="btn">Obtenir un devis</a>
      </div>
    </div>
    <div class="imge">
      <img src="image/Hotdesk.jpg" alt="">
    </div>

    </nav>

    <!-- Offre 2 -->
     <nav>
    
    <div class="card">
      <div class="img-container" style="background-image:url('image/téléchargement.jpeg');"></div>
      <div class="card-body">
        <div class="card-title">Bureaux personnalisés</div>
        <p><strong>Surface :</strong> ~30 m² (3–4 pers.)<br>
           <strong>Matériaux :</strong> mobilier modulable + ports Qi/USB<br>
           <strong>PCs :</strong> jusqu’à 4 stations i7 / 16‑32 GB</p>
        <p><strong>Design :</strong> charte visuelle, logo + mobilier sur mesure</p>
        <ul class="extras">
          <li>🔇 Isolation phonique avancée</li>
          <li>🌿 Séparations végétales pour plus d’intimité</li>
          <li>🖥 Écrans & chargeurs intégrés aux tables</li>
          <li>🛋 Coin détente intégré</li>
        </ul>
        <a href="paiment.php" class="btn">Obtenir un devis</a>
      </div>
    </div>
    <div class="imge"><img src="image/coworking.png" alt=""></div>
  </nav>

    <!-- Offre 3 -->
     <nav>
    <div class="card">
      <div class="img-container" style="background-image:url('image/Benefits-of-hot-desking-and-how-to-book-workspace-1.jpg');"></div>
      <div class="card-body">
        <div class="card-title">Bureaux de jour</div>
        <p><strong>Surface :</strong> 10 m² (1 pers.)<br>
           <strong>Matériaux :</strong> bureau réglable + chaise ergonomique<br>
           <strong>PC :</strong> 1 station i7 / 16 GB + écran 24″</p>
        <p><strong>Design :</strong> étagère, plantes & mousse acoustique</p>
        <ul class="extras">
          <li>💡 Éclairage de travail ciblé</li>
          <li>🌐 Internet haut débit + Wi‑Fi</li>
          <li>☕ Zone café/thé</li>
        </ul>
        <a href="paiment.php" class="btn">Réserver maintenant</a>
      </div>
    </div>
    <div class="imge"><img src="image/Sitz-Steh-Schreibtisch-Mikomax-Stand-Up-R.webp" alt=""></div>
  </nav>

  </div>

</body>
</html>
