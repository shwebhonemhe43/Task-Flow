<?php
session_start();

require_once __DIR__ . '/../../config/database_connector.php';
$message = "";

if (isset($_POST["btnRegister"])) {

    $uname = $_POST["name"];
    $uemail = $_POST["email"];
    $uage = $_POST["age"];
    $ugender = $_POST["gender"];
    $uregion = $_POST["region"];
    $pass = $_POST["password"];
    $cpass = $_POST["cpassword"];

    if ($pass != $cpass) {

        $message = "Password does not match! Try again.";

    } 
    else{

        $pass = password_hash($pass, PASSWORD_DEFAULT);
        $q = "insert into users(u_name, u_email, u_password, u_age, u_gender, u_region) values (?, ?, ?, ?, ?, ?)";
        $stmt = $con->prepare($q);
        $stmt->bind_param("sssiss",$uname,$uemail,$pass,$uage,$ugender,$uregion);
        if ($stmt->execute()) {

            $message = "Registration Successful!";

        } 
        else{

            $message = "Registration Failed! Try Again.";

        }
    }
}
?>
