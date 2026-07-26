<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Temporary Password</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6;">
    <h2>Hello {{ $user->first_name }},</h2>

    <p>We received a request to reset your VolunTrack password. Here’s your temporary password:</p>

    <p style="font-size: 20px; font-weight: bold; background: #f0f0f0; padding: 10px; display: inline-block;">
        {{ $tempPassword }}
    </p>

    <p>Please use this password to log in, then change it immediately in your profile for security.</p>

    <p>If you didn’t request this, you can safely ignore this email.</p>

    <p>Thanks,<br>VolunTrack Team</p>
</body>
</html>
