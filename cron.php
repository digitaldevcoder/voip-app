<?php
session_start();
include("database-connect.php");
include("core.php");
error_reporting(1);

//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';


//get smtp settings
$host = $username = $password = $port = $subject = "";
$sql = "SELECT * FROM smtp WHERE status='active'";
$result = $conn->query($sql);
if($result->num_rows == 1)
{
	$data = $result->fetch_assoc();
	$host = $data['host'];
	$username = $data['username'];
	$password = $data['password'];
	$port = $data['port'];

}



function replace_temaplates($data, $recipient='test-email@example.com'){
	date_default_timezone_set('america/jamaica');
	$result = str_replace("{EMAIL}", $recipient, $data);
	$result = str_replace("{BASE64_EMAIL}", base64_encode($recipient), $result);
	$result = str_replace("{DATE}", date('Y-m-d'), $result);
	$result = str_replace("{TIME}", date('h:i:s'), $result);
	$result = str_replace("{RAN_NUM}", rand(100, 10000), $result);

	return $result;

}



function SendMail($recipient, $subject, $message, $senderName, $senderEmail){
	

	GLOBAL $mailError;
	GLOBAL $host;
	GLOBAL $port;
	GLOBAL $username;
	GLOBAL $password;
	GLOBAL $conn;
	//Create an instance; passing `true` enables exceptions
	$mail = new PHPMailer(true);
	try{
		//Server settings
		//$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
		$mail->isSMTP();                                            //Send using SMTP
		$mail->Host       = $host;                     //Set the SMTP server to send through
		$mail->SMTPAuth   = true;                                   //Enable SMTP authentication
		$mail->Username   = $username;                     //SMTP username
		$mail->Password   = $password;                               //SMTP password
		$mail->Timeout  =20; 

		if($port==465)
		{
			$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
			$mail->Port       = $port;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
		}
		else{
			$mail->SMTPSecure =  PHPMailer::ENCRYPTION_STARTTLS;         //Enable implicit TLS encryption
			$mail->Port       = $port;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
		}

		//Recipients
		$mail->setFrom($senderEmail, $senderName);
		$mail->addAddress($recipient);               //Name is optional

		//Content
		$mail->isHTML(true);                                  //Set email format to HTML
		$mail->Subject = $subject;
		$mail->Body    = $message;
        
		$mail->AltBody = '';

		$mail->send();

		$message = mysqli_real_escape_string($conn, $message);
		$query = mysqli_query($conn, "INSERT INTO email_campaign (recipient, subject, sender_name, sender_email, content) VALUES ('$recipient', '$subject', '$senderName', '$senderEmail','$message')");
		return True;
		
	} catch (Exception $e) {
		$mailError = $mail->ErrorInfo;


        return false;
	}
}










$result = mysqli_query($conn, "SELECT * FROM schedule_campaign");
if (mysqli_num_rows($result) > 0) {
    // output data of each row
     $row = mysqli_fetch_assoc($result);
     $current_id = $row['id'];
     $senderName =  $row['sender_name'];
     $senderEmail = $row['sender_email'];
     $recipient =  $row['recipient'];
     $message =  $row['content'];
     $subject =  $row['subject'];
     


	 $message = replace_temaplates($message, $recipient );
	 $subject = replace_temaplates($subject, $recipient );
	 $senderEmail = replace_temaplates($senderEmail, $recipient );
 
     if(SendMail($recipient, $subject, $message, $senderName, $senderEmail)){
     	mysqli_query($conn, "DELETE FROM schedule_campaign WHERE id='$current_id'");
	 }
	 else{
		logEvent("CRON USER", "Denied" , "Error sending schedule email.","Email");
	 }
    
    
}
else 
{

}
