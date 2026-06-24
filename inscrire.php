<?php
session_start();
include('connexion.php');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $copass = $_POST['copass'];

    if ($password !== $copass) {
        echo "Les mots de passe ne correspondent pas.";
        exit();
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $stm = $conn->prepare('INSERT INTO utilisateur(email, password) VALUES(?, ?)');
    $stm->execute([$email, $password_hash]);

    header('location:login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>inscrire</title>
  <style>
    * {
      box-sizing: border-box;
    }
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f0f2f5;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    div {
      background: #fff;
      padding: 2em;
      border-radius: 10px;
    box-shadow:  0.1rem 0 1.5rem 0.5rem rgb(11, 214, 214);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }

    h2 {
      text-align: center;
    
    }

    input{
      width: 100%;
      padding: 0.8em;
      margin-top:10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: medium;
    }

      button {
      width: 50%;
      padding:10px;
      background-color: #333;
      color: white;
      font-size: large;
      border-radius: 5px;
       margin-top: 10px;
    }

a{
    text-align: center;
      margin-top: 10px;
      color: #333;
      text-decoration: none;
      font-size: large;
    }

    a:hover {
      text-decoration: underline;
    }
   
  </style>
</head>
<body>
  <div class="inscrire">
    <h2>Inscrire</h2>
    <form action="inscrire.php" method="post">
      <input type="email" placeholder="Email" name="email" required>
      <input type="password" placeholder="Mot de passe" name="password" required >
      <input type="password" placeholder="confirmation Mot de passe" name="copass" required >

      
      <button type="submit">Inscrire</button>
    <p><a href="login.php">I have an account Sign in</a></p>

  </div>
</form>
</body>
</html>

