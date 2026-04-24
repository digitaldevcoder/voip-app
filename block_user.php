<?php
include("database-connect.php");
include("core.php");

if(isset($_REQUEST['email']) OR isset($_REQUEST['ip'])){
	
	$email = $_REQUEST['email'];
	$ip = $_REQUEST['ip'];

	if(strlen($email) < 1){
		$email = "Not available";
	}
	if(strlen($ip) < 1){
		$ip = "Not available";
	}

	if($sql = mysqli_query($conn, "INSERT INTO blocked (email, ip) VALUES ('$email', '$ip')")){
		echo "success";
	}
	else{
		echo "Error blocking user: " . mysqli_error($conn);
	}
	
}
?>  