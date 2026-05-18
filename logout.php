<?php
session_start();

// Clear all session variables
session_unset();

// Destroy the session
session_destroy();

// Redirect to index (not login, so they can browse products)
header("Location: index.php");
exit();
?>