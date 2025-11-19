<?php<?php
session_start();

// End all session data
session_unset();
session_destroy();

// Redirect to homepage
header("Location: ../index.php");
exit;
?>
