<?php
session_start();
session_unset();   // remove all session variables
session_destroy(); // destroy session

header("Location: index.html"); // redirect to homepage
exit();
?>
<?php include("navbar.php"); ?>
