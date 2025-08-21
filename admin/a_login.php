
<?php
  session_start();
  if (isset($_SESSION['username'])) {
    header("Location: admin_dashboard.php");
    exit();
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $username = $_POST['username'];
  $password = $_POST['password'];

  if ($username == "admin" && $password == "admin123") {
    $_SESSION['username'] = $username;
        
        // Vérifier si l'option "Remember Me" est cochée
        if (isset($_POST['remember'])) {
            // Créer un cookie pour "Remember Me"
            setcookie('remember_me', $username, time() + (86400 * 30), '/');
        }
        

    header('Location: admin_dashboard.php');
    exit();
  } else {

    echo '<script>alert("Invalid username or password");</script>';
  }
}
?>
