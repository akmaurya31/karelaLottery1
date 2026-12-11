<?php
ob_start();
session_start();

ini_set('display_errors', 0);
error_reporting(0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    unset($_SESSION['winner_data']);
    unset($_SESSION['matched_ticket']);
}

if (file_exists(__DIR__ . '/db.php')) {
    include(__DIR__ . '/db.php');
} elseif (file_exists(__DIR__ . '/../db.php')) {
    include(__DIR__ . '/../db.php');
} else {
    $servername = "localhost";
    $username = "sa1793d8_user";
    $password = "sa1793d8_kerala";
    $dbname = "sa1793d8_kerala";
    $conn = new mysqli($servername, $username, $password, $dbname);
}

$showError = false;

if (isset($_POST['submit'])) {
    $ticket_input = trim($_POST['ticket']);
    $cphone = trim($_POST['cphone']);

    // Direct winners table se check
    $stmt = $conn->prepare("SELECT * FROM `winners` WHERE `phone` = ? AND `ticket_number` = ? LIMIT 1");
    
    if($stmt){
        $stmt->bind_param("ss", $cphone, $ticket_input);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            
            unset($_SESSION['winner_data']);
            unset($_SESSION['matched_ticket']);
            
            $_SESSION['winner_data'] = $row;
            $_SESSION['matched_ticket'] = $row['ticket_number'];

            header("Location: congrats.php");
            echo "<script>window.location.href='congrats.php';</script>";
            exit();
        } else {
            unset($_SESSION['winner_data']);
            unset($_SESSION['matched_ticket']);
            $showError = true;
        }
        $stmt->close();
    } else {
        $showError = true;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Check Your Lottery Result</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        *{box-sizing:border-box; margin:0; padding:0;}
        body{font-family: Arial, sans-serif; min-height:100vh; display:flex; align-items:center; justify-content:center; background: linear-gradient(105deg, #070736 0%, #0a0a5c 25%, #10108a 50%, #0a7bbd 85%, #00c2ff 100%); padding:20px;}
        .card{background:#fff; width:100%; max-width:520px; padding:30px 30px 35px; box-shadow:0 10px 40px rgba(0,0,0,0.4);}
        .card h2{text-align:center; color:#0094ff; font-weight:800; font-size:22px; letter-spacing:0.5px; padding-bottom:18px; margin-bottom:22px; border-bottom:1px solid #e9e9e9;}
        .form-group{margin-bottom:18px;}
        .form-group label{display:block; font-size:14px; color:#333; margin-bottom:7px;}
        .form-control{width:100%; padding:12px 12px; border:1px solid #ddd; border-radius:5px; outline:none; font-size:14px;}
        .form-control:focus{border-color:#0094ff;}
        .button-63{width:100%; padding:14px; margin-top:10px; border:none; border-radius:7px; color:#fff; font-size:16px; cursor:pointer; background: linear-gradient(90deg, #060624 0%, #0d0d5e 30%, #0d5fb3 70%, #00c8ff 100%);}
        #failPopup{position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); display:flex; align-items:center; justify-content:center; z-index:9999;}
        .popup-box{background:#fff; padding:30px 20px; border-radius:12px; text-align:center; max-width:340px; width:90%;}
    </style>
</head>
<body>

<div class="card">
    <h2>CHECK YOUR LOTTERY RESULT</h2>
    <form method="post" action="">
      <div class="form-group">
        <label>Ticket Number</label>
        <input type="text" name="ticket" class="form-control" placeholder="Ex. KL854215" required value="<?php echo isset($_POST['ticket']) ? htmlspecialchars($_POST['ticket']) : ''; ?>">
      </div>
      <div class="form-group">
        <label>Mobile Number</label>
        <input type="text" name="cphone" class="form-control" maxlength="10" minlength="10" oninput="this.value=this.value.replace(/[^0-9]/g,'')" placeholder="Ex. 9876543210" required>
      </div>
      <button type="submit" name="submit" class="button-63">Check Now</button>
    </form>
</div>

<?php if ($showError): ?>
<div id="failPopup" onclick="this.style.display='none'">
  <div class="popup-box" onclick="event.stopPropagation()">
    <h3 style="color:red; margin-bottom:10px;">❌ No Record Found</h3>
    <p style="font-size:14px; color:#333;">Is ticket <b><?php echo htmlspecialchars($ticket_input ?? ''); ?></b> aur mobile number se koi booking nahi mili!</p>
    <button onclick="document.getElementById('failPopup').style.display='none'" style="margin-top:15px; padding:10px 25px; background:#000; color:#fff; border:none; border-radius:6px; cursor:pointer;">OK</button>
  </div>
</div>
<?php endif; ?>

</body>
</html>
<?php ob_end_flush(); ?>