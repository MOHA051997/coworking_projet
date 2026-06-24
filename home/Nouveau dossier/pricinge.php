<?php



?>

<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="style1.css">
  <title>Coworking Space</title>
  <style>
   .deconnexion {
  display:flex;
  float: left;
  padding: 10px 20px;
  background-color: #e74c3c;
  color: white;
  text-decoration: none;
  border-radius: 5px;
  font-weight: bold;
  transition: background 0.3s ease;
  box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.deconnexion:hover {
  background-color: #c0392b;
}
  </style>
</head>
<body>
  <header>
    <h1>Coworking Space</h1>
    <nav>
      <a href="home.php">Home</a>
      <a href="pricinge.php">Pricing</a>
      <a href="contact.php">Contact</a>

     
      
    </nav>
  </header>

  <section id="home" class="hero">
    <h2>Your Productive Place to Work and Grow</h2>
    <p>Flexible coworking spaces for freelancers, startups, and remote teams.</p>
    
  </section>
  <section class="pricing-section">
        <div class="container">
            <h2>Membership & Pricing</h2>
            <p class="pricing-subtitle">Choose the perfect plan for your work style</p>
            
            <div class="pricing-grid">
                <div class="pricing-card">
                    <h3>Hot Desk</h3>
                    <div class="price">From $150<span>/month</span></div>
                    <ul class="features">
                        <li>Flexible seating in open areas</li>
                        <li>Great for freelancers</li>
                        <li>High-speed WiFi</li>
                        <li>Free coffee & tea</li>
                        <li>Access to common areas</li>
                        <li>Printing facilities</li>
                    </ul>
                    <a href="hote.html" class="btn-outline">Get Started</a>
                </div>

                <div class="pricing-card featured">
                    <div class="popular">Most Popular</div>
                    <h3>Dedicated Desk</h3>
                    <div class="price">From $300<span>/month</span></div>
                    <ul class="features">
                        <li>Your personal desk with storage</li>
                        <li>In a shared space</li>
                        <li>High-speed WiFi</li>
                        <li>Free coffee & tea</li>
                        <li>24/7 access</li>
                        <li>Meeting room hours included</li>
                    </ul>
                    <a href="destanct.html" class="btn">Get Started</a>
                </div>

                <div class="pricing-card">
                    <h3>Private Office</h3>
                    <div class="price">From $650<span>/month</span></div>
                    <ul class="features">
                        <li>Private offices for teams of 2-10</li>
                        <li>Lockable space</li>
                        <li>High-speed WiFi</li>
                        <li>Free coffee & tea</li>
                        <li>24/7 access</li>
                        <li>Meeting rooms included</li>
                    </ul>
                    <a href="Private.html" class="btn-outline">Get Started</a>
                </div>

              
            </div>
        </div>
    </section>

 
  <a href="deconnexion.php" class="deconnexion">🚪 Déconnexion</a>
  <footer>
    <p>&copy; 2025 Coworking Space. All rights reserved.</p>
  </footer>
</body>
</html>
