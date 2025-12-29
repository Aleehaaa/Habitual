
<?php
require_once 'config.php';

// Destroy all session data
session_destroy();

// Redirect to login page
header("Location: auth.html?message=You have been logged out&type=success");
exit();
?>


/* ==================================================
   FILE 5: get_user_info.php
   Get logged-in user information
   ================================================== */
