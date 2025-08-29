<?php
include 'db.php';

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $conn->query("UPDATE users SET name='$name', email='$email', gender='$gender' WHERE id=$id");
    header("Location: index.php");
    exit;
}

$result = $conn->query("SELECT * FROM users WHERE id=$id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Edit User</h2>
    <form method="POST">
        <input type="text" name="name" value="<?= $row['name'] ?>" required>
        <input type="email" name="email" value="<?= $row['email'] ?>" required>
        <select name="gender" required>
            <option value="Male" <?= $row['gender']=='Male'?'selected':'' ?>>Male</option>
            <option value="Female" <?= $row['gender']=='Female'?'selected':'' ?>>Female</option>
        </select>
        <button type="submit">Update</button>
    </form>
</div>
</body>
</html>
