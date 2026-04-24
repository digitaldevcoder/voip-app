<?php
session_start();
include("database-connect.php");
include("core.php");


$query = mysqli_query($conn, "DELETE FROM users");
echo "success";


?>
