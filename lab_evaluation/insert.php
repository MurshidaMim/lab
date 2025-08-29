<?php
include 'db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$gender = $_POST['gender'];

$sql = "INSERT INTO users (name, email, gender) VALUES ('$name', '$email', '$gender')";
$conn->query($sql);

header("Location: index.php");
?>
