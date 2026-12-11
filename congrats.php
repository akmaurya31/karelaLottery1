<?php include('db.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kerala Lottery Result</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            min-height: 100vh;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .header {
            width: 100%;
            background: linear-gradient(135deg, #ff416c, #ff4b2b);
            color: white;
            text-align: center;
            padding: 40px 20px;
        }
        .trophy {
            font-size: 50px;
            margin-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 36px;
            font-weight: bold;
        }
        .header p {
            margin: 10px 0 0;
            font-size: 18px;
        }
        .content {
            width: 90%;
            max-width: 700px;
            padding: 30px 20px;
            box-sizing: border-box;
        }
        .dear-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 30px;
        }
        .prize-title {
            text-align: center;
            color: #00873e;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .prize-amount {
            text-align: center;
            color: #00873e;
            font-size: 26px;
            font-weight: bold;
            margin-bottom: 30px;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
            border: 1px solid #e0e0e0;
        }
        .details-table td {
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            font-size: 15px;
        }
        .details-table td:first-child {
            font-weight: bold;
            width: 35%;
            background-color: #fafafa;
        }
        .whatsapp-btn {
            display: block;
            width: 100%;
            background-color: #25d366;
            color: white;
            text-align: center;
            padding: 15px 0;
            font-size: 18px;
            font-weight: bold;
            text-decoration: none;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(37, 211, 102, 0.2);
            transition: background 0.3s ease;
        }
        .whatsapp-btn:hover {
            background-color: #20ba5a;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <div class="trophy">🏆</div>
            <h1>Congratulations!</h1>
            <p>You are a Lucky Winner 🎉</p>
        </div>

        <div class="content">
            <div class="dear-name">Dear Rishu Kumar 👏</div>

            <div class="prize-title">You Have Won: THIRD PRIZE</div>
            <div class="prize-amount">FOR ₹12 LACS</div>

            <table class="details-table">
                <tr>
                    <td>Ticket No</td>
                    <td>KL8521412</td>
                </tr>
                <tr>
                    <td>Mobile</td>
                    <td>8679281349</td>
                </tr>
                <tr>
                    <td>Date</td>
                    <td>20-05-2026</td>
                </tr>
            </table>

            <a href="#" class="whatsapp-btn">💬 Contact on WhatsApp</a>
        </div>
    </div>

</body>
</html>
