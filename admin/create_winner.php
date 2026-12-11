<?php
require __DIR__ . '/../db.php';
session_start();

if(!isset($_SESSION['admin_id'])){
    header("Location: /admin/admin_login.php");
    exit();
}

$msg = "";
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $ticket = trim($_POST['ticket_number']);
    
    $stmt = $conn->prepare("INSERT INTO winners (name, phone, ticket_number, created_date) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("sss", $name, $phone, $ticket);
    if($stmt->execute()){
        $msg = "Winner Entry Created Successfully! ID: " . $conn->insert_id;
    } else {
        $msg = "Error: " . $conn->error;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head><title>Create Winner</title>
<style>input{padding:10px;width:100%;margin:8px 0;box-sizing:border-box} .box{width:400px;margin:40px auto;background:#fff;padding:20px;box-shadow:0 0 10px #ccc}</style>
</head>
<body>
<div class="box">
<h2>Create Winner Entry</h2>
<p><a href="dashboard.php">Dashboard</a> | <a href="view_winners.php">View All</a> | <a href="logout.php">Logout</a></p>
<?php if($msg) echo "<p style='color:green'>$msg</p>"; ?>
<form method="POST">
<input type="text" name="name" placeholder="Winner Name" required>
<input type="text" name="phone" placeholder="Phone Number" required>
<input type="text" name="ticket_number" placeholder="Ticket Number (e.g. AB 123456)" required>
<button type="submit" style="width:100%;padding:10px;background:#0d6efd;color:#fff;border:none;">Save Entry</button>
</form>
</div>
</body>
</html>