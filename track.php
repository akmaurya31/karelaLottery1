<?php
// Database connection details
include('db.php');

$booking = null;
$error = "";

// Form submit hone par
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ticket_no = trim($_POST['ticket_no']);
    $mobile = trim($_POST['mobile']);

    if (!empty($ticket_no) && !empty($mobile)) {
        // SQL query to find booking matching ticket and phone
        // Note: Agar tickets column ka naam kuch aur hai toh table structure ke hisaab se badal lein
        $sql = "SELECT * FROM bookings WHERE phone = ? AND (ticket LIKE ? OR ticket_count LIKE ?) LIMIT 1";
        $stmt = $conn->prepare($sql);
        $search_ticket = "%" . $ticket_no . "%";
        $stmt->bind_param("sss", $mobile, $search_ticket, $search_ticket);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $booking = $result->fetch_assoc();
        } else {
            $error = "No booking found with this Ticket No. and Mobile number.";
        }
        $stmt->close();
    } else {
        $error = "Please enter both Ticket No. and Mobile number.";
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Lottery Ticket</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #1a1a2e;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: #ffffff;
            width: 100%;
            max-width: 480px;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            box-sizing: border-box;
            margin: 20px;
        }
        .header-title {
            text-align: center;
            color: #333;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .form-group {
            display: flex;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            overflow: hidden;
        }
        .form-label {
            background-color: #222;
            color: #fff;
            padding: 12px 15px;
            font-size: 14px;
            font-weight: bold;
            width: 90px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .form-input {
            flex-grow: 1;
            border: none;
            padding: 12px 15px;
            font-size: 14px;
            outline: none;
            color: #333;
        }
        .form-input::placeholder {
            color: #999;
        }
        .submit-btn {
            display: block;
            width: 100%;
            background-color: #28a745;
            color: white;
            border: none;
            padding: 14px 0;
            font-size: 16px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            text-align: center;
            margin-top: 10px;
            transition: background 0.3s;
        }
        .submit-btn:hover {
            background-color: #218838;
        }
        .result-box {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .result-title {
            color: #28a745;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .result-item {
            font-size: 14px;
            color: #333;
            margin-bottom: 8px;
        }
        .result-item span {
            font-weight: bold;
        }
        .error-msg {
            color: #dc3545;
            margin-top: 15px;
            font-size: 14px;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header-title">
            <span>🎫</span> Track Lottery Ticket
        </div>
        
        <form method="POST" action="">
            <div class="form-group">
                <div class="form-label">Ticket No.</div>
                <input type="text" name="ticket_no" class="form-input" placeholder="Ex. KL854215" value="<?php echo isset($_POST['ticket_no']) ? htmlspecialchars($_POST['ticket_no']) : ''; ?>" required>
            </div>

            <div class="form-group">
                <div class="form-label">Mobile</div>
                <input type="text" name="mobile" class="form-input" placeholder="Ex. 9874563210" value="<?php echo isset($_POST['mobile']) ? htmlspecialchars($_POST['mobile']) : ''; ?>" required>
            </div>

            <button type="submit" class="submit-btn">Check Now</button>
        </form>

        <?php if ($booking): ?>
            <div class="result-box">
                <div class="result-title">Booking Found</div>
                <div class="result-item"><span>Name:</span> <?php echo htmlspecialchars($booking['name']); ?></div>
                <div class="result-item"><span>Email:</span> <?php echo htmlspecialchars($booking['email']); ?></div>
                <div class="result-item"><span>City:</span> <?php echo htmlspecialchars($booking['city']); ?></div>
                <div class="result-item"><span>State:</span> <?php echo htmlspecialchars($booking['state']); ?></div>
                <div class="result-item"><span>Phone:</span> <?php echo htmlspecialchars($booking['phone']); ?></div>
                <div class="result-item"><span>Tickets:</span> <?php echo htmlspecialchars($booking['ticket_count'] ?? $booking['ticket']); ?></div>
                <div class="result-item"><span>Total Amount:</span> ₹<?php echo htmlspecialchars($booking['amount']); ?></div>
                <div class="result-item"><span>Booking Date:</span> <?php echo htmlspecialchars($booking['created_at']); ?></div>
            </div>
        <?php elseif (!empty($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>
    </div>

</body>
</html>