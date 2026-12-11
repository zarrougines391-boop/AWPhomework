<?php

// Connect to database
$conn = new mysqli("localhost", "root", "", "attendance");

if ($conn->connect_error) {
    die("Connection failed");
}

// Get form data
$username = $_POST["username"];
$password = $_POST["password"];

// Search for user
$stmt = $conn->prepare(
    "SELECT * FROM user_account WHERE username = ?"
);

$stmt->bind_param("s", $username);

$stmt->execute();

$result = $stmt->get_result();


// Check if user exists
if ($result->num_rows == 1) {

    $user = $result->fetch_assoc();

    // Verify password
    if (password_verify($password, $user["password"])) {

        // Start session
        session_start();

        // Regenerate session ID
        session_regenerate_id(true);

        // Store user information
        $_SESSION["user_id"] = $user["user_id"];

        $_SESSION["username"] = $user["username"];

        $_SESSION["role"] = $user["role"];


        // Redirect according to role
        if ($user["role"] == "student") {

            header("Location: student.php");

        } elseif ($user["role"] == "prof") {

            header("Location: professor.php");

        } elseif ($user["role"] == "admin") {

            header("Location: admin.php");

        }

        exit();

    } else {

        echo "Incorrect password!";

    }

} else {

    echo "Username does not exist!";

}

$conn->close();

?>
