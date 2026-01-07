<?php

session_start();
setcookie('consentement', '', time()-(3600));
setcookie('email', '', time()-(3600));
setcookie('password', '', time()-(3600));
session_unset();
session_destroy();
header("Location: index.php");
exit();

?>