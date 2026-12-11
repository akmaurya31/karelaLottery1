<?php
require '../db.php';

session_start();
ob_start();

if(isset($_SESSION['admin_id'])){
    header("Location: dashboard.php");
    exit();
}
$error = "";
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password_hash FROM admins WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    
    if($stmt->num_rows == 1){
        $stmt->bind_result($id, $hash);
        $stmt->fetch();
        if(password_verify($password, $hash)){
            $_SESSION['admin_id'] = $id;
            $_SESSION['admin_username'] = $username;
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Galat password!";
        }
    } else {
        $error = "Username nahi mila!";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Admin Login - Kerala Lottery</title>
<style>
body{font-family:Arial;background:#f4f4f4;display:flex;justify-content:center;align-items:center;height:100vh}
.box{background:#fff;padding:30px;border-radius:10px;width:320px;box-shadow:0 0 10px rgba(0,0,0,0.1)}
input{width:100%;padding:10px;margin:8px 0;box-sizing:border-box}
button{width:100%;padding:10px;background:#0d6efd;color:#fff;border:none;border-radius:5px;cursor:pointer}
</style>
</head>
<body>
<div class="box">
<h2>Admin Login</h2>
<?php if($error) echo "<p style='color:red'>$error</p>"; ?>
<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>
</div>
</body>
</html>