<?php
include_once "User.php";

$user = new User("localhost", "root", "", "authoop58");

$data = $user->getAll();

foreach ($data as $row) {
    $parts = [];
    foreach ($row as $key => $value) {
        $parts[] = "[$key: $value]";
    }
    echo implode(", ", $parts) . "<br>";
}

echo"Hi";
?>
