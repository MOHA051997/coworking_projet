<?php



session_start();
include('connexion.php');

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_SESSION['id'])) {
        $user_id = $_SESSION['id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $message = $_POST['message'];
 $stm = $conn->prepare('SELECT * FROM utilisateur as ut JOIN contact as co on ut.id=co.$user_id  WHERE id = ?');
    $stm->execute([$user_id]);
       
            $stm = $conn->prepare('INSERT INTO contact(user_id, name, email, message) VALUES (?, ?, ?, ?)');
            $stm->execute([$user_id, $name, $email, $message]);
            $success = "✅ Message envoyé avec succès.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <link rel="stylesheet" href="style.css">
    <title>Document</title>
    <style>
        .hero {
      background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('coworking.png') center/cover no-repeat;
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
nav a:hover {
  color: #43b8ee;
}
   button:hover{
      background-color:rgb(70, 26, 226);
    }

    </style>
</head>
<body>
      <header>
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
    <p>Flexible coworking spaces for freelancers, startups, and remote teams.</p>
  </section>

  <section id="contact" class="container">
    <u><h2 class="section-title">Contact Us</h2></u>
    <form action="mail.php" method="post">
      <input type="text" placeholder="Your Name" name="name" required >
      <input type="email" placeholder="Your Email" name="email" required >
      <textarea placeholder="Your Message" name="message" rows="5" cols="50" required></textarea>
      <button type="submit" name="send">Submit</button>
    </form>
    <div class="card">
      <p><strong>📍 Address:</strong> 123 Work Lane, Suite 400, Fes city</p>
      <p><strong>📞 Phone:</strong> +2125645337894</p>
      <p><strong>📧 Email:</strong> hello@yourcowork.com</p>
    </div>
  </section>
  
  <footer>
    <p>&copy; 2025 Coworking Space. All rights reserved.</p>
  </footer>
</body>
</html>