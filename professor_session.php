<?php

// Start session
session_start();


// Check if user is authenticated
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["username"]) ||
    !isset($_SESSION["role"])
) {

    // Redirect to login
    header("Location: login.php");

    exit();

}


// Check user role
if ($_SESSION["role"] !== "prof") {

    // Redirect according to role

    if ($_SESSION["role"] == "student") {

        header("Location: student.php");

    } elseif ($_SESSION["role"] == "admin") {

        header("Location: admin.php");

    } else {

        header("Location: login.php");

    }

    exit();

}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Professor Session</title>
</head>

<body>

<h1>Welcome Professor!</h1>

<p>You have access to the session management page.</p>

</body>
</html>