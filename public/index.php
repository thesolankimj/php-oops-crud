<?php
require_once __DIR__ . '/../classes/User.php';
$user = new User();
$users = $user->read();
?>
<h2>Users List</h2>
<a href="create.php">Add New User</a>
<table border="1" cellpadding="10">
<tr>
    <th>ID</th><th>Name</th><th>Email</th><th>Actions</th>
</tr>
<?php foreach($users as $u): ?>
<tr>
    <td><?= $u['id'] ?></td>
    <td><?= $u['name'] ?></td>
    <td><?= $u['email'] ?></td>
    <td>
        <a href="edit.php?id=<?= $u['id'] ?>">Edit</a> |
        <a href="delete.php?id=<?= $u['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
