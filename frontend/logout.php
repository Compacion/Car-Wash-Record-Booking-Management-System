<?php
include '../backend/config.php';
include '../backend/classes/User.php';

$user = new User($conn);
$user->logout();

header('Location: index.php');
exit;
?>
