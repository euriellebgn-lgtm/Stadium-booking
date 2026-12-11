<?php
require_once 'config.php';

session_destroy();
setcookie('connecte', '', time() - 3600, '/');
setcookie('admin', '', time() - 3600, '/');
header('Location: login.html');
exit();
?>
