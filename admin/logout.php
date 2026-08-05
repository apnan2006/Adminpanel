<?php
session_start();
$_SESSION["login"] = "false";
// session_destroy();

header("Location:login.php");
exit();
echo  "logout page";

?>