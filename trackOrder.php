<?php include('db.php'); ?>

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
            height: 100vh;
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
    </style>
</head>
<body>

    <div class="container">
        <div class="title">TICKET-BOOKING STATUS CHECK</div>
        
        <form>
            <div class="form-group">
                <div class="form-label">Ticket No.</div>
                <input type="text" class="form-input" placeholder="Ex. KL854215">
            </div>

            <div class="form-group">
                <div class="form-label">Mobile</div>
                <input type="text" class="form-input" placeholder="Ex. 9874563210">
            </div>

            <button type="submit" class="submit-btn">Check Now</button>
        </form>
    </div>

</body>
</html>
