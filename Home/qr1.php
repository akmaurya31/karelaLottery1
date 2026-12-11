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
            line-height: 1.6;
            max-width: 750px;
            margin: 0 auto;
        }
        .payment-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            padding: 30px;
            gap: 35px;
            border: 1px solid #e8e8e8;
        }
        .qr-box {
            background: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            flex-shrink: 0;
            width: 160px;
        }
        .qr-box img {
            width: 140px;
            height: 140px;
            display: block;
            margin: 0 auto;
            border-radius: 8px;
        }
        .qr-label {
            margin-top: 10px;
            font-size: 13px;
            font-weight: bold;
            color: #555;
        }
        .details-box {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .bank-name {
            font-size: 24px;
            font-weight: bold;
            color: #0d47a1;
            margin-bottom: 5px;
        }
        .detail-row {
            font-size: 16px;
            color: #333;
        }
        .detail-row span {
            font-weight: bold;
            color: #111;
            display: inline-block;
            min-width: 140px;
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
            .detail-row span {
                min-width: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Kerala Lottery Payment Options</h1>
            <p>Buy your Kerala Lottery tickets securely using the QR code below. Scan the QR code with your banking app to make instant payment. All details including bank name, account holder, number, and IFSC are provided for your convenience. Enjoy a safe and fast ticket purchase experience!</p>
        </div>

        <div class="payment-card">
            <div class="qr-box">
                <img src="QR.jpeg" alt="QR Code for Payment">
                <div class="qr-label">Scan to Pay</div>
            </div>
            <div class="details-box">
                <div class="bank-name">ICICI Bank</div>
                <div class="detail-row"><span>Account Holder:</span> Kerala Lottery</div>
                <div class="detail-row"><span>Account Number:</span> 3677754400079</div>
                <div class="detail-row"><span>IFSC Code:</span> ICIC3464</div>
            </div>
        </div>
    </div>
</body>
</html>
