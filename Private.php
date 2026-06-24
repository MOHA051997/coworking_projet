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
  background: #f5f5f5;
  padding: 40px;
  align-items: center;
  gap: 40px;
}
.text-section {
  flex: 1;
}
.text-section h1 {
  font-size: 2.5rem;
  font-weight: 700;
  margin-bottom: 20px;
}
.text-section p {
  font-size: 1.2rem;
  margin-bottom: 25px;
  color: #333;
}
.text-section button {
  background-color: #007bff;
  color: chartreuse;
  border: none;
  padding: 12px 28px;
  font-size: 1rem;
  border-radius: 5px;
  cursor: pointer;
}
.image-section {
  flex: 1;
}
.image-section img {
  width: 100%;
  border-radius: 10px;
  object-fit: cover;
}
.steps-container {
  padding: 30px 40px;
  background: #f9f9f9;
}
.steps-container h1 {
  font-size: 2em;
  margin-bottom: 30px;
  font-weight: bold;
}
.steps {
  display: flex;
  gap: 25px;
  justify-content: space-between;
}
.step {
  background: #fff;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.06);
  padding: 18px;
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: flex-start;
}
.step img {
  width: 100%;
  border-radius: 6px;
  margin-bottom: 12px;
  object-fit: cover;
  height: 160px;
}
.step h2 {
  font-size: 1.1em;
  margin-bottom: 12px;
  font-weight: bold;
}
.step p {
  font-size: 1em;
  color: #333;
  margin-bottom: 16px;
}
.step button {
  background: #007bff;
  color: chartreuse;
  border: none;
  padding: 10px 22px;
  border-radius: 4px;
  font-size: 1em;
  cursor: pointer;
  font-weight: bold;
}

a{
  text-decoration: none;
 }
button:hover{
  background-color: aqua;
  
}
</style>
<body>
    <div class="container">
  <div class="text-section">
    <h1>One-stop Office Solutions</h1>
    <p>Get everything you need for your office in one place, from flexible desks to private offices.</p>
    <p><strong>Surface :</strong> 10 m² (1 pers.)<br>
           <strong>Matériaux :</strong> bureau réglable + chaise ergonomique<br>
           <strong>PC :</strong> 1 station i7 / 16 GB + écran 24″</p>
        <p><strong>Design :</strong> étagère, plantes & mousse acoustique</p>
        <ul class="extras">
          <li>💡 Éclairage de travail ciblé</li>
          <li>🌐 Internet haut débit + Wi‑Fi</li>
          <li>☕ Zone café/thé</li>
        </ul>
    <button ><a id="btn" href="paiment.php"> Book now </a></button>
  </div>
  <div class="image-section">
    <img src="image/PrivateOffice-Global-OfficeComboPromo.webp" alt="Modern office with city and sea view" />
  </div>
</div>
<div class="steps-container">
  <h1>Getting Started</h1>
  <div class="steps">
    <div class="step">
      <img src="image/planOverview-po-exploreWorkspace.webp" alt="Explore our centre">
      <h2>Explore our centre</h2>
      <p>Discover your ideal workspace on our locations page or book a guided tour and visit our centres in person.</p>
      <button > <a id="btn" href="paiment.php">SEE LISTINGS</a></button>
    </div>
    <div class="step">
      <img src="image/planOverview-po-moveIn.webp" alt="Get a quote">
      <h2>Get a quote</h2>
      <p>Our Private Office pricing depends on the office type, size, agreement terms and potential add-on services you may need. Contact us for more information.</p>
      <button > <a id="btn" href="paiment.php">SEE LISTINGS</a></button>
    </div>
    <div class="step">
      <img src="image/planOverview-po-officeTypeSize.jpeg" alt="Move in">
      <h2>Move in</h2>
      <p>When you're ready, grab your laptop and move into your fully-furnished business optimised serviced office.</p>
      <button > <a id="btn" href="paiment.php">SEE LISTINGS</a></button>
    </div>
  </div>
</div>







</body>
</html>