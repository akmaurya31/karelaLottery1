<?php 
include('db.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kerala Lottery Payment Options</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            color: #333;
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #1a73e8;
            font-size: 28px;
            margin-bottom: 15px;
        }
        .header p {
            color: #555;
            font-size: 14px;
            line-height: 1.5;
            max-width: 750px;
            margin: 0 auto;
        }
        .payment-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            padding: 25px;
            gap: 30px;
        }
        .qr-box {
            background: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            padding: 12px;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
            flex-shrink: 0;
            width: 140px;
        }
        .qr-placeholder {
            width: 120px;
            height: 140px;
            background: #f0f0f0;
            border: 2px dashed #ccc;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            color: #666;
            margin: 0 auto;
            text-align: center;
            border-radius: 6px;
        }
        .details-box {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .bank-name {
            font-size: 20px;
            font-weight: bold;
            color: #000000;
            margin-bottom: 4px;
        }
        .detail-row {
            font-size: 15px;
            color: #333;
        }
        .detail-row span {
            font-weight: bold;
            color: #111;
        }

        @media (max-width: 600px) {
            .payment-card {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
            .details-box {
                align-items: center;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>Kerala Lottery Payment Options</h1>
            <p>Buy your Kerala Lottery tickets securely using the QR codes below. Scan the QR code with your banking app to make instant payment. All details including bank name, account holder, number, and IFSC are provided for your convenience. Enjoy a safe and fast ticket purchase experience!</p>
        </div>

        <div class="payment-card">
            <div class="qr-box">
                <!-- Replace with your actual QR code image using <img src="qr-code.png" alt="QR Code" width="120"> -->
                <div class="qr-placeholder">
                    [ Insert QR Code Image ]
                </div>
            </div>
            <div class="details-box">
                <div class="bank-name">ICICI Bank</div>
                <div class="detail-row"><span>Account Holder:</span> Kerala Lottery</div>
                <div class="detail-row"><span>Number:</span> 3677754400079</div>
                <div class="detail-row"><span>IFSC:</span> ICIC3464</div>
            </div>
        </div>
    </div>

</body>
</html>
