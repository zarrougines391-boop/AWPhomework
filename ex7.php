<?php

$id = $_GET['id'];

$students = [
    1 => [
        "name" => "Ali",
        "email" => "ali@gmail.com"
    ],

    2 => [
        "name" => "Sara",
        "email" => "sara@gmail.com"
    ]
];

if (isset($students[$id])) {

    echo "Name: " . htmlspecialchars($students[$id]["name"]);
    echo "<br>";

    echo "Email: " . htmlspecialchars($students[$id]["email"]);

} else {

    echo "Student not found";

}

?>