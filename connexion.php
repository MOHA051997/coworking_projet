<?php
$username = 'root';
$pass = '';
$conn = new PDO('mysql:host=localhost;dbname=coworking;port=3306', $username, $pass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>