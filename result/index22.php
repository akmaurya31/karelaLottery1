<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
ini_set('display_errors', 1);
error_reporting(E_ALL);
// db.php same folder me hai to ye likho
require '../db.php';

$showError = false;
$ticket_input = "";

if (isset($_POST['submit'])) {
    $ticket_input = trim($_POST['ticket']);
    $cphone = trim($_POST['cphone']);

    // Winners table me ek hi ticket hota hai, comma wala logic hatana hai
    $stmt = $conn->prepare("SELECT * FROM `winners` WHERE `phone` = ? AND UPPER(`ticket_number`) = UPPER(?) LIMIT 1");
    if($stmt){
        $stmt->bind_param("ss", $cphone, $ticket_input);
        $stmt->execute();
        $result = $stmt->get_result();

        if($row = $result->fetch_assoc()){
            // Match mil gaya
            $_SESSION['winner_data'] = $row;
            $_SESSION['matched_ticket'] = strtoupper($ticket_input);
            
            $stmt->close();
            header("Location: congrats.php");
            exit(); // JS redirect ki zarurat nahi, ek hi redirect kaafi hai
        } else {
            $showError = true;
        }
        $stmt->close();
    } else {
        $showError = true;
    }
}

// Agar GET request hai to purana session clear
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    unset($_SESSION['winner_data']);
    unset($_SESSION['matched_ticket']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Check Dummy Result</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        *{box-sizing:border-box; margin:0; padding:0;}
        body{font-family: Arial, sans-serif; min-height:100vh; display:flex; align-items:center; justify-content:center; background:#f0f2f5; padding:20px;}
        .card{background:#fff; width:100%; max-width:520px; padding:30px; box-shadow:0 10px 40px rgba(0,0,0,0.2);}
        .form-group{margin-bottom:15px;}
        .form-control{width:100%; padding:12px; border:1px solid #ddd; border-radius:5px;}
        .button-63{width:100%; padding:14px; border:none; border-radius:7px; color:#fff; font-size:16px; cursor:pointer; background:#0d6efd;}
    </style>
</head>
<body>
<div class="card">
    <h2 style="text-align:center; margin-bottom:15px;">CHECK DUMMY RESULT [LOCAL TEST ONLY]</h2>
    <form method="post" action="">
      <div class="form-group">
        <label>Ticket Number</label>
        <input type="text" name="ticket" class="form-control" required value="<?php echo htmlspecialchars($ticket_input); ?>">
      </div>
      <div class="form-group">
        <label>Mobile Number</label>
        <input type="text" name="cphone" class="form-control" maxlength="10" required>
      </div>
      <button type="submit" name="submit" class="button-63">Check Now</button>
    </form>
</div>

<?php if ($showError): ?>
<div style="position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); display:flex; align-items:center; justify-content:center;">
  <div style="background:#fff; padding:30px 20px; border-radius:12px; text-align:center;">
    <h3 style="color:red;">❌ No Record Found</h3>
    <p>Ticket <b><?php echo htmlspecialchars($ticket_input); ?></b> nahi mila winners table me.</p>
    <button onclick="this.parentElement.parentElement.style.display='none'" style="margin-top:15px; padding:10px 25px;">OK</button>
  </div>
</div>
<?php endif; ?>

</body>
</html>
<?php ob_end_flush(); ?>