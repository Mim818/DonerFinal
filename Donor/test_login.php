<?php
// ONLY FOR TESTING. Delete this file after the group's login page is added.
session_start();
$_SESSION["user_id"] = 1;
$_SESSION["role"] = "donor";
header("Location: view/donor_dashboard.php");
exit();
?>
