<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Report</title>
</head>
<body>
    <h2>Monthly Report for {{ $name }}</h2>

    <p>Dear Parent,</p>

    <p>Here is the monthly report for your child:</p>

    <ul>
        <li><strong>Name:</strong> {{ $name }}</li>
        <li><strong>Attendance:</strong> {{ $attendance }}</li>
        <li><strong>Test Results:</strong> {{ $test_result }}</li>
    </ul>

    <p>Please review the information and feel free to contact us if you have any questions.</p>

    <p>Thank you.</p>
</body>
</html>
