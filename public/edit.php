<?php
require_once __DIR__ . '/../classes/User.php';
$user = new User();
$id = $_GET['id'];
$data = $user->readOne($id);

if($_POST) {
    $user->update($id, $_POST['name'], $_POST['email']);
    header("Location: index.php");
    exit;
}
?>
<h2>Edit User</h2>
<form method="POST">
    Name: <input type="text" name="name" value="<?= $data['name'] ?>" required><br>
    Email: <input type="email" name="email" value="<?= $data['email'] ?>" required><br>
    <button type="submit">Update</button>
</form>
<a href="index.php">Back to List</a>
