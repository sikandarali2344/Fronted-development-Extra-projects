<?php
include "db.php";

$result = mysqli_query($conn, "SELECT * FROM challan_records");
echo "<h2>Challan Submission List</h2>";
while($row = mysqli_fetch_assoc($result)){
    echo $row['name']." - ".$row['roll']." - ".$row['challan_no']."<br>";
}
?>