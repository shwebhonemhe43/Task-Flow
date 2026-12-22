<?php

session_start();

require_once __DIR__ . '/../../config/database_connector.php';

$redirect = "dashboard.php";

if (isset($_GET["redirect"]))
    {
        $redirect = $_GET["redirect"];
    }

$loginError = false;
$lockError = false;

if (!isset($_SESSION["login_count"])) {
    $_SESSION["login_count"] = 0;
}

if (isset($_POST["btnLogin"])) {

    $uemail = $_POST["email"];
    $pass = $_POST["password"];

    $q = "select uID,u_password from users where u_email=?";
    $stmt = $con->prepare($q);
    $stmt->bind_param("s", $uemail);
    $stmt->execute();

    $ans = $stmt->get_result();

    $uid = -1;

    while ($row = mysqli_fetch_assoc($ans)) {

        $password = $row["u_password"];

        if (password_verify($pass, $password)) {

            $uid = $row["uID"];
            $_SESSION["user_id"] = $uid;

            break;
        }
    }

    if ($uid == -1) {
        $loginError = true;
        $_SESSION["login_count"]++;
        if ($_SESSION["login_count"] == 3) {
            $lockError = true;
            sleep(180);
            $_SESSION["login_count"] = 0;
        }

    } 
    else{
        $_SESSION["login_count"] = 0;
        header("Location: " . $redirect);
        exit;
    }
}
?>
