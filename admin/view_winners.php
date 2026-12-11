<?php
require '../db.php';
session_start();
if(!isset($_SESSION['admin_id'])){ header("Location: admin_login.php"); exit(); }

if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM winners WHERE id=$id");
    header("Location: view_winners.php");
    exit();
}

$result = $conn->query("SELECT * FROM winners ORDER BY created_date DESC");
?>
<!DOCTYPE html>
<html>
<head><title>View Winners</title>
<style>table{width:90%;margin:20px auto;border-collapse:collapse} th,td{border:1px solid #ccc;padding:8px} th{background:#eee}</style>
</head>
<body>
<h2 style="text-align:center">All Created Tickets</h2>
<p style="text-align:center"><a href="create_winner.php">Create New</a> | <a href="logout.php">Logout</a></p>
<table>
<tr><th>ID</th><th>Name</th><th>Phone</th><th>Ticket No</th><th>Created Date</th><th>Action</th></tr>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><?php echo htmlspecialchars($row['phone']); ?></td>
<td><?php echo htmlspecialchars($row['ticket_number']); ?></td>
<td><?php echo $row['created_date']; ?></td>
<td><a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete karna hai?')">Delete</a></td>
</tr>
<?php } ?>
</table>
</body>
</html>