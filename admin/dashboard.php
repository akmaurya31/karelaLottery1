<?php
require '../db.php';
// Session ko bar bar start karne se rokne ke liye
if (session_status() === PHP_SESSION_NONE) {
    // Domain ke liye cookie sahi set ho
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '', // khali rakho, auto le lega
        'secure' => isset($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}
ob_start();

if(!isset($_SESSION['admin_id'])){
    // Absolute path se redirect karo
    header("Location: /admin/admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>
<h2>Welcome <?php echo htmlspecialchars($_SESSION['admin_username']); ?></h2>
<a href="create_winner.php">+ Create Winner Entry</a> | 
<a href="view_winners.php">View All Tickets</a> | 
<a href="logout.php">Logout</a>
</body>
</html>