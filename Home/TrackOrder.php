<?php include('../db.php'); 

$booking = null;
$error = "";

// Jab form submit (hit) kiya jaye
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ticket_no = trim($_POST['ticket_no']);
    $mobile = trim($_POST['mobile']);

    if (!empty($ticket_no) && !empty($mobile)) {
        // Query to fetch booking details matching phone and ticket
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
    <title>Ticket-Booking Status Check</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #0b1c48 0%, #0056b3 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            background: #ffffff;
            width: 90%;
            max-width: 500px;
            padding: 35px 30px;
            border-radius: 8px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            box-sizing: border-box;
            margin: 20px 0;
        }
        .title {
            text-align: center;
            color: #0066cc;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 30px;
            letter-spacing: 0.5px;
        }
        .form-group {
            display: flex;
            margin-bottom: 20px;
            border: 1px solid #dcdcdc;
            border-radius: 4px;
            overflow: hidden;
        }
        .form-label {
            background-color: #333333;
            color: #ffffff;
            padding: 12px 15px;
            font-size: 14px;
            font-weight: bold;
            width: 100px;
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
            background: linear-gradient(90deg, #07122b 0%, #00aaff 100%);
            color: white;
            border: none;
            padding: 14px 0;
            font-size: 16px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            text-align: center;
            margin-top: 10px;
            transition: opacity 0.3s ease;
        }
        .submit-btn:hover {
            opacity: 0.9;
        }
        .result-box {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }
        .result-title {
            color: #28a745;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .result-row {
            font-size: 14px;
            color: #333;
            margin-bottom: 8px;
        }
        .result-row span {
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
        <div class="title">TICKET-BOOKING STATUS CHECK</div>
        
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
                <div class="result-row"><span>Name:</span> <?php echo htmlspecialchars($booking['name']); ?></div>
                <div class="result-row"><span>Email:</span> <?php echo htmlspecialchars($booking['email']); ?></div>
                <div class="result-row"><span>City:</span> <?php echo htmlspecialchars($booking['city']); ?></div>
                <div class="result-row"><span>State:</span> <?php echo htmlspecialchars($booking['state']); ?></div>
                <div class="result-row"><span>Phone:</span> <?php echo htmlspecialchars($booking['phone']); ?></div>
                <div class="result-row"><span>Ticket:</span> <?php echo htmlspecialchars($booking['ticket']); ?></div>
                <div class="result-row"><span>Tickets:</span> <?php echo htmlspecialchars($booking['ticket_count'] ?? $booking['ticket']); ?></div>
                <div class="result-row"><span>Total Amount:</span> ₹<?php echo htmlspecialchars($booking['amount']); ?></div>
                <div class="result-row"><span>Booking Date:</span> <?php echo htmlspecialchars($booking['created_at']); ?></div>
            </div>
        <?php elseif (!empty($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>
    </div>

</body>
</html>