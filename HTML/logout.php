<?php
session_start();
session_destroy();
header("Location: homemain.php");
exit();
?>
