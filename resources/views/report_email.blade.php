<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Monthly Report</title></head>
<body style="margin:0;padding:24px;background:#f3f6f4;color:#16261f;font:16px/1.6 Arial,sans-serif">
<table role="presentation" align="center" width="100%" style="max-width:560px;background:#ffffff;border-radius:12px;border-top:6px solid #0e5a4b"><tr><td style="padding:28px">
<h1 style="margin:0 0 16px;font-size:24px">Monthly report for {{ $name }}</h1>
<p>Dear parent or guardian,</p>
<p>here is the monthly report for your child:</p>
<table role="presentation" width="100%" style="border-top:1px solid #dde5e0"><tr><td style="padding:8px 0;color:#56685f">Attendance</td><td align="right" style="padding:8px 0"><b>{{ $attendance ?: 'not recorded' }}</b></td></tr><tr><td style="padding:8px 0;color:#56685f">Test result</td><td align="right" style="padding:8px 0"><b>{{ $test_result ?: 'not recorded' }}</b></td></tr></table>
<p>If you have any questions, please contact us.</p>
<p style="margin:24px 0 0">{{ config('drms.org_name') }}</p>
</td></tr></table>
</body>
</html>
