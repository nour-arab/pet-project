<?php
// connection.php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pet";

// Créez la connexion
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérifiez la connexion
if ($conn->connect_error) {  //el -> affectation (egale)
    die("La connexion a échoué : " . $conn->connect_error);
}
echo("connection successfully");
?>