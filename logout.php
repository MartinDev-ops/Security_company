<?php
require_once ".gitignore/config.php";


$_SESSION = array();


session_destroy();


header("Location: index.php");
exit();
?>