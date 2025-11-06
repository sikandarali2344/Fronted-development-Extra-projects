<?php
include "db.php";

$name = $_POST['name'];
$roll = $_POST['roll'];
$challan = $_POST['challan_no'];

$sql = "INSERT INTO challan_records (name, roll, challan_no) VALUES ('$name', '$roll', '$challan')";
mysqli_query($conn, $sql);

echo "Challan Submit Successfully ✅";