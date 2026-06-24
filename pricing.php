<?php



?>

<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="style1.css">
  <title>Coworking Space</title>
  <style>
    nav a:hover {
      color:#43b8ee;
      }
#CS {
  animation: moveRight 3s infinite; 
}

@keyframes moveRight {
  0% {
    transform: translateX(0); 
  }
  50% {
    transform: translateX(50px); 
  }
  100% {
    transform: translateX(0); 
  }
}
#CS {
  animation: moveRight 3s ease-in-out infinite;
}
/* Reset & Global */
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}
header {
  background-color: #2c3e50;
  color: white;
  padding: 1em 2em;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
}
header h1 {
  font-size: 24px;
}



  </style>
</head>
<body>
  <header >
    <h1 id="CS">Coworking Space</h1>
    <nav>
       <a href="home.php">home</a>
       <a href="pricing.php">pricing</a>
       <a href="contact.php">Contact</a>
       <a href="about.php">about</a>
      
    </nav>
  </header>

  <section id="home" class="hero">
    <h2>Your Productive Place to Work and Grow</h2>
    
  </section>
  <section class="pricing-section">
        <div class="container">
            <h2>Membership & Pricing</h2>
            
            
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
                    <a href="hote.php" class="btn-outline">Get Started</a>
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
                    <a href="destanct.php" class="btn">Get Started</a>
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
                    <a href="Private.php" class="btn-outline">Get Started</a>
                </div>

              
            </div>
        </div>
    </section>

 
  
  <footer>

    <p>&copy; 2025 Coworking Space. All rights reserved.</p>
  </footer>
</body>
</html>
