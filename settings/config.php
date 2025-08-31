<?php
$conn = new mysqli("localhost", "root", "", "tina_eatery");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
