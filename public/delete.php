<?php
require_once __DIR__ . '/../classes/User.php';
$user = new User();
$id = $_GET['id'];
$user->delete($id);
header("Location: index.php");
exit;
