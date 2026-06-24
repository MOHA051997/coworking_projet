<?php 
session_start();
include('connexion.php');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $number = $_POST['number'];
    $name = $_POST['name'];
    $date = $_POST['date'];
    $cvv = $_POST['cvv'];
    $montant = $_POST['amount'];
    if (!preg_match('/^[0-9]{16}$/', $number)) {
    die("Numéro de carte invalide.");
}

if (!preg_match('/^[0-9]{3,4}$/', $cvv)) {
    die("CVV invalide.");
}
 if (!preg_match('/^(0[1-9]|1[0-2])\/[0-9]{2}$/', $date)) {
        die("Date d'expiration invalide (format MM/AA).");
    }

    if (!is_numeric($montant) || $montant <= 0) {
        die("Montant invalide.");
    }
    $stm = $conn->prepare('INSERT INTO paiment(numbre, name,date,cvv,montant) VALUES(?,?,?,?,?)');
    $stm->execute([$number, $name,$date,$cvv,$montant]);

     $_SESSION['payment_info'] = [
        'name' => $name,
        'montant' => $montant,
        'date' => date('d/m/Y H:i')
    ];

   header('Location: success.php');
  exit();
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de Paiement</title>
    <style>
    body {
    font-family: 'Arial', sans-serif;
    background-color: #f5f5f5;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
    background-image: url('coworking2.avif');
}

.payment-container {
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    padding: 30px;
    width: 100%;
    max-width: 400px;
    margin-top: 4%;
    margin-bottom:4% ;
}

h1 {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
    font-size: 24px;
}

.payment-form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

label {
    margin-bottom: 5px;
    font-weight: bold;
    color: #555;
}

input {
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
}

input:focus {
    border-color: #007bff;
    outline: none;
}

.form-row {
    display: flex;
    gap: 7px;
}

.form-row .form-group {
    flex: 1;
    width: 50%;
}

.pay-button {
    background-color: #007bff;
    color: white;
    border: none;
    padding: 12px;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.pay-button:hover {
    background-color: #0056b3;
}

.payment-methods {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 20px;
}

.payment-methods img {
    height: 30px;
    opacity: 0.7;
    transition: opacity 0.3s;
}

.payment-methods img:hover {
    opacity: 1;
}
    </style>
</head>
<body>
    <div class="payment-container">
        <h1>Paiement Sécurisé</h1>
        <form class="payment-form" method="post">
            <div class="form-group">
                <label for="card-number">Numéro de Carte</label>
                <input type="text" name="number" placeholder="1234 5678 9012 3456" required>
            </div>
            
            <div class="form-group">
                <label for="card-name">Nom sur la Carte</label>
                <input type="text" name="name" placeholder="John Doe" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="expiry-date">Date d'Expiration</label>
                    <input type="text" name="date" placeholder="MM/AA" required>
                </div>
                
                <div class="form-group">
                    <label for="cvv">CVV</label>
                    <input type="text" name="cvv" placeholder="123" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="amount">Montant (MAD)</label>
                <input type="number" name="amount" placeholder="100.00" required>
            </div>
            
            <button type="submit" class="pay-button">Payer Maintenant</button>
        </form>
        
        <div class="payment-methods">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b7/MasterCard_Logo.svg/1200px-MasterCard_Logo.svg.png" alt="MasterCard">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/Visa_Inc._logo.svg/1200px-Visa_Inc._logo.svg.png" alt="Visa">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a4/Paypal_2014_logo.png/1200px-Paypal_2014_logo.png" alt="PayPal">
        </div>
    </div>
</body>
</html>