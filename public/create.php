<?php
require_once __DIR__ . '/../classes/User.php';
$user = new User();

if($_POST) {
    $user->create($_POST['name'], $_POST['email']);
    header("Location: index.php");
    exit;
}
?>
<h2>Add User</h2>
<form method="POST">
    Name: <input type="text" name="name" required><br>
    Email: <input type="email" name="email" required><br>
    <button type="submit">Add</button>
</form>
<a href="index.php">Back to List</a>
