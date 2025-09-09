<?php
session_start();
session_unset();
session_destroy();
header("Location: ../login.php" , "you are logged out");
exit();



?>