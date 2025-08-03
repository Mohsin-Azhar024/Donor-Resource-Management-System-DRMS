<!-- resources/views/payment_email.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Received</title>
</head>
<body>
    <h2>Payment Received</h2>

    <p>Dear {{ $name }},</p>

    <p>We are writing to inform you that we have received your payment of Rs.{{ $amount }}.</p>

    <p>Payment Details:</p>
    <ul>
        <li><strong>Amount:</strong> Rs.{{ $amount }}</li>
        <li><strong>Received On:</strong> {{ $added_on }}</li>
    </ul>

    <p>Thank you for your contribution.</p>
</body>
</html>
