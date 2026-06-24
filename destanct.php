<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
   .container {
  display: flex;
  background: #fafafa;
  padding: 40px;
}
.left {
  flex: 1;
  padding: 40px 30px 40px 0;
}
.left h1 {
  font-size: 2em;
  font-weight: bold;
  margin-bottom: 10px;
}
.left p {
  margin-bottom: 15px;
  color: #444;
}
.left button {
  background: #f7c948;
  border: none;
  padding: 12px 28px;
  font-size: 1em;
  border-radius: 4px;
  cursor: pointer;
}
.right {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
}
.right img {
  width: 100%;
  border-radius: 8px;
  object-fit: cover;
  height: 400px;
}
 .card-title {
      margin: 10px 0;
      font-size: 1.5em;
      color: #333;
    }
    a{
      text-decoration: none;
      color: black;
    }
    button:hover{
      background-color: gray;
      font-size: 20px;
    }
</style>
<body>
    <div class="container">
  <div class="left">
    <h1>We prefer our contracts truly flexible.</h1>
    <p>Focus on your business while we handle the logistics.</p>
    <p>
      We offer <b>fully flexible contracts</b> that grow with your business.
      That way, you can <b>easily upscale, move or switch</b> from a dedicated desk or a coworking space to a private and fully customisable office space when the time is right. We'll help you along every step of the way. Our <b>friendly reception team</b> are ready to meet and greet your guests, and a dedicated team will help you move and design your space - we are here to support, after all.
    </p>
    
        <p><strong>Surface :</strong> 25m² (1-2 pers.)<br>
           <strong>Matériaux :</strong> bois recyclé + panneaux acoustiques<br>
           <strong>PCs inclus :</strong> 2 stations i5 / 16GB RAM</p>
        <p><strong>Design :</strong> couleurs naturelles, plantes & éclairage LED doux</p>
    <button><a href="paiment.php">Réserver maintenant</a></button>
  </div>
  <div class="right">
    <img src="image/module1_desks-720x800.avif" alt="Office" />
  </div>
</div>
<div class="container">
  <div class="left">
    <h1>We prefer our contracts truly flexible.</h1>
    <p>Focus on your business while we handle the logistics.</p>
    <p>
      We offer <b>fully flexible contracts</b> that grow with your business.<br>
      That way, you can easily upscale, move or switch from a dedicated desk or a coworking space to a private and fully customisable office space when the time is right. We'll help you along every step of the way.
    </p>
    
        <p><strong>Surface :</strong> ~30-m² (3-4 pers.)<br>
           <strong>Matériaux :</strong> mobilier modulable + ports Qi/USB<br>
           <strong>PCs :</strong> jusqu'à 4 stations i7 / 16-32GB</p>
        <p><strong>Design :</strong> charte visuelle, logo + mobilier sur mesure</p>
    <button><a href="paiment.php">Réserver maintenant</a></button>
  </div>
  <div class="right">
    <img src="image/module3_desks-720x800.avif" alt="Modern office workspace" />
  </div>
</div>




</body>
</html>