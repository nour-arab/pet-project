<?php
// Inclure le fichier de connexion à la base de données
require_once 'connection.php'; 

// Afficher les erreurs PHP sur la page
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Vérifier si toutes les valeurs sont définies
if ( isset($_POST['name']) && isset($_POST['email']) && isset($_POST['petname']) && isset($_POST['species']) && isset($_POST['date']) && isset($_POST['time']) && isset($_POST['service']))
{
    // Récupération des valeurs du formulaire
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pet_name = $_POST['petname'];
    $species = $_POST['species'];
    $reservation_date = $_POST['date'];
    $reservation_time = $_POST['time'];
    $service_id=$_POST['service'];

    // Start transaction
    mysqli_begin_transaction($conn);

    // Insert into owners table
    $query = "INSERT INTO owners (name, email) VALUES (?,?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ss", $name, $email);
    mysqli_stmt_execute($stmt);

    // Get the owner_id
    $query = "SELECT owner_id FROM owners WHERE name =? AND email =?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ss", $name, $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt); // Store the result
    mysqli_stmt_bind_result($stmt, $owner_id);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt); // Close the statement

    // Insert into pets table
    $query = "INSERT INTO pets (pet_name, species, owner_id) VALUES (?,?,?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssi", $pet_name, $species, $owner_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt); // Close the statement

    // Get the pet_id
    $query = "SELECT pet_id FROM pets WHERE pet_name =? AND species =? AND owner_id =?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssi", $pet_name, $species, $owner_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt); // Store the result
    mysqli_stmt_bind_result($stmt, $pet_id);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt); // Close the statement

    
    
    // Insert into services table and get ID
    /*
    if (!empty($service_name)) {
        $query = "INSERT INTO services (service_name) VALUES (?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $service_name);
        mysqli_stmt_execute($stmt);
        $service_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt); // Close the statement
    
        }*/

    // Insert into reservations table
    
    $query = "INSERT INTO reservations (reservation_date, reservation_time, owner_id, pet_id, service_id) VALUES (?,?,?,?,?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssiii", $reservation_date, $reservation_time, $owner_id, $pet_id, $service_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt); // Close the statement

    // Commit transaction
    mysqli_commit($conn);

    mysqli_close($conn);
    
}
   ?>


<?php
session_start(); // Start the session

if (isset($_POST['name'])) {
    $_SESSION['name'] = $_POST['name']; // Set the session variable
}

if (!isset($_SESSION['name'])) {
    header("Location: booking.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <h1>Thank you for your subscription, <?php echo $_SESSION['name'];?>!</h1>
    <a href="index.html">Back to home</a>
</body>
</html>