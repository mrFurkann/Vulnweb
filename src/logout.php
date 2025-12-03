<?php
require 'includes/config.php';
require 'includes/auth.php';
$current_user=getUser();
session_destroy();
setcookie("user_id",$current_user['id'],time()-3600);
header("Location: index.php");