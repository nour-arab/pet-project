update.php for projet
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit reservations</title>
</head>
<body>
    <?php
    // Inclure votre fichier de connexion à la base de données ici
    require_once 'connection.php';

    // Vérifier si le paramètre 'reservation_id' est présent dans l'URL
    if (isset($_GET['reservation_id']) && !empty($_GET['reservation_id'])) {
        $reservation_id = $_GET['reservation_id'];

        // Récupérer les informations du professeur à partir de la base de données
        $query = "SELECT reservation_time,reservation_date,service_id FROM reservations WHERE reservation_id = '$reservation_id'";
        $result = mysqli_query($conn, $query);
        $reservation = mysqli_fetch_assoc($result);

        if ($reservation) {
            // Si le formulaire est soumis
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $service_id = $_POST['service'];
                $reservation_time= $_POST['time'];
                $reservation_date = $_POST['date'];

                // Mettre à jour les informations du professeur dans la base de données
                $updateQuery = "UPDATE reservations SET service_id = '$service_id', reservation_time = '$reservation_time', reservation_date = '$reservation_date' WHERE reservation_id = '$reservation_id'";
                $updateResult = mysqli_query($conn, $updateQuery);

                if ($updateResult) {
                    // Rediriger vers admin dashboard.php après la mise à jour
                    header('Location: admin_dashboard.php');
                    exit;
                } else {
                    echo "Erreur lors de la mise à jour. Veuillez réessayer.";
                }
            }

            // Afficher le formulaire d'édition avec les valeurs existantes
            ?>
            <h1>Edit reservation</h1>
            <form action="" method="post">

                <input type="hidden" name="reservation_id" value="<?php echo $reservation_id; ?>">
                <input type="date"  id="date" name="date" />
                <br><br>
                <input type="text"  id="time" name="time" placeholder="Reservation Time" data-target="#time" data-toggle="datetimepicker"/>
                <br><br>
                <select name="service" id="service" style="height: 47px;">
                                    <option selected>Select a Service</option>
                                    <option value="1">Service 1 : Basic    </option>
                                    <option value="2">Service 2 : Standard </option>
                                    <option value="3">Service 3 : Premium  </option>
                                </select>
                                <br>
                                <br>
                <input type="submit" value="Update">
            </form>
            <?php
        } else {
            echo "reservation not found.";
        }
    } else {
        echo "Invalid request. Please provide a valid professor SSN.";
    }
    ?>

</body>
</html>



<?php/*
require_once 'connection.php';
if(isset($_GET['ssn']) && ($_GET['ssn']!="")
        && isset($_GET['pname']) && ($_GET['pname']!="")
        && isset($_GET['status']) && ($_GET['status']!="")
        &&  isset($_GET['salary']) && ($_GET['salary']!=""))
{
    $ssn=$_GET['ssn'];
    $pname=$_GET['pname'];
    $status=$_GET['status'];
    $salary=$_GET['salary'];
    
    $query="UPDATE proff set pname='$pname', status='$status', salary='$salary' where ssn ='$ssn'";
    $result= mysqli_query($conn, $query);
    if($result)
    {
        header("location:viewproff.php");
    }
    else
    {
        header("location:editproff.php?ssn=$ssn");
    }

}
?>