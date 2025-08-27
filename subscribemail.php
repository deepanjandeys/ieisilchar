<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'inc/PHPMailer/src/Exception.php';
require 'inc/PHPMailer/src/PHPMailer.php';
require 'inc/PHPMailer/src/SMTP.php';

if(isset($_POST['submit']))
{
    $to = "info.naturecrafts@gmail.com"; 		// this is your Email address
	$from = "no-reply@webserve360.com"; 
	
	//Getting Input from HTML Contact Page
	/* $fnm= $_POST['name']; */
	$from = $_POST['email']; 				
	/* $desg= $_POST['desig'];
    $message= $_POST['message']; */
	
	// Configuring SMTP server settings
	$mail = new PHPMailer;
	$mail->isSMTP();
	$mail->Host = 'mail.webserve360.com';
	$mail->Port = '25';
	$mail->SMTPAuth = true;
 	$mail->Username = 'no-reply@webserve360.com';
    $mail->Password = 'bipr0jit007';
	
	// Structuring Email Sending Details
	$mail->addAddress($to);
	$mail->setFrom($from);
	$subject = "Subscribe";
	$message2 = "\n" . "New Subscription". $from . "";
	$mail->addReplyTo($from);
	
	//Send mail
	$mail->addAddress($_POST['email']);
	$mail->setFrom($from);
	$mail->Subject = $subject;
	$mail->Body = $message2;
	$mail->addReplyTo($from);
    
    if(!$mail->Send()) 
    {
    echo "Mailer Error: " . $mail->ErrorInfo;
    } 
    else 
    {
    echo "Subscribe Successfully";
    header("refresh:1; https://teatrackindia.com/index.html");    
    }
    
    }
?>