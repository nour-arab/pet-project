<?php
require_once 'connection.php';
echo "<h5>VIEW ALL owers details</h5>";

$query1="Select * FROM reservations";
$result1= mysqli_query($conn, $query1);
$nbr= mysqli_num_rows($result1);

?>
<table border='5'>
    <tr>
        <th>owner_id</th>
        <th>pet_id</th>
        <th>service_id</th>
        <th>reservation_id</th>
        <th>reservation_date</th>
        <th>reservation_time</th>
        <th>UPDATE</th>
        <th>DELETE</th>
    </tr>
    
    <?php
    for($i=0; $i<$nbr; $i++)
    {
        $row= mysqli_fetch_assoc($result1);
        echo"<tr>";
        echo "<td>$row[owner_id]</td>";
        echo "<td>$row[pet_id]</td>";
        echo "<td>$row[service_id]</td>";
        echo "<td>$row[reservation_id]</td>";
        echo "<td>$row[reservation_date]</td>";
        echo "<td>$row[reservation_time]</td>";
        echo "<td><a href='edit.php?reservation_id=$row[reservation_id]'><img width='20' height='20' src='edit.jpeg' alt='edit'/></a></td>";
        echo "<td><a href='delete.php?reservation_id=$row[reservation_id]&owner_id=$row[owner_id]&pet_id=$row[pet_id]'><img width='20' height='20' src='delete.jpeg' alt='edit'/></a></td>";
        echo"</tr>";
    }
echo"</table>";

?>