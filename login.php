<?php
session_start();
include('connexion.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stm = $conn->prepare('SELECT * FROM utilisateur WHERE email = ?');
    $stm->execute([$email]);
    $res = $stm->fetch(PDO::FETCH_ASSOC);

    if ($res && password_verify($password, $res['password'])) {
        $_SESSION['id'] = $res['id'];  
        $_SESSION['email'] = $res['email']; 
        $_SESSION['password'] = $res['password']; 
        header('Location: home.php');
        exit();
    }else{
      echo"<script>alert('Email ou mot de passe incorrect');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Login Space</title>
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f0f2f5;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login {
      background: #fff;
      padding: 2em;
      border-radius: 10px;
      box-shadow: 0.1rem 0 1.5rem 0.5rem rgb(11, 214, 214);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }

    h2 {
      margin-bottom: 20px;
    }

    input {
      width: 100%;
      padding: 0.8em;
      margin-top: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: medium;
    }

    button {
      width: 50%;
      padding: 10px;
      background-color: #333;
      color: white;
      font-size: large;
      border-radius: 5px;
      margin-top: 10px;
    }

    a {
      display: block;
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
  <div class="login">
    <h2>Login</h2>

    <form method="post">
      <input type="email" placeholder="Email" name="email" required>
      <input type="password" placeholder="Mot de Passe" name="password" required>
      <button type="submit">Log In</button>
    </form>

    <p><a href="inscrire.php">Don't have an account? Sign up</a></p>
  </div>
</body>
</html>
