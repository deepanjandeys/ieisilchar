<?php
include("includes/connect.php");

$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$subject=$_POST['subject'];
$description=$_POST['description'];

use Phppot\Captcha;
use Phppot\Contact;

require_once "./Model/Captcha.php";
$captcha = new Captcha();
if (count($_POST) > 0) {
    $userCaptcha = filter_var($_POST["captcha_code"], FILTER_SANITIZE_STRING);
    $isValidCaptcha = $captcha->validateCaptcha($userCaptcha);
    if ($isValidCaptcha) {
        
if ($_FILES["attachment"]["size"]!=0)
{
$filenm2 = $_FILES["attachment"]["name"];
$propic2 = "contact/". $_FILES["attachment"]["name"];
move_uploaded_file($_FILES["attachment"]["tmp_name"], $propic2);
}else{$filenm2='';}	
$SQL= "INSERT INTO `contactmaster`(`name`,`email`,`phone`,`subject`,`description`,`attachment`) VALUES ( '$name','$email','$phone','$subject','$description','".$filenm2."')";
$sql_insert=mysqli_query($con, $SQL);
 if($sql_insert)
{	
//echo $sql_insert;			  
echo '<script>alert("Details Sent successfully..");window.location.assign("contact.php");</script>';
}
else
{
//echo $SQL;
echo '<script>alert("Details not Sent. Some error occured..");window.location.assign("contact.php");</script>';
}
    } else {
echo '<script>alert("Incorrect Captcha..");window.location.assign("contact.php");</script>';
    }
}
 
 

 
 ?>