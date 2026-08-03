<?php
// Admin logout — standalone page so the redirect never collides with HTML output.
session_start();
session_unset();
session_destroy();
header('location: login_admin.php');
exit;
