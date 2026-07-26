<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify Your VolunTrack Email</title>
    <style>
        a.button {
            background-color: #A01F1F;
            color: #ffffff !important;
            padding: 12px 22px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            display: inline-block;
        }
        .footer {
            font-size: 12px;
            color: #777;
            margin-top: 25px;
        }
    </style>
</head>
<body style="font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px;">

<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td align="center">
            <table cellpadding="0" cellspacing="0"
                   style="background:white; padding:25px; border-radius:10px;
                          max-width:480px; width:100%;
                          box-shadow:0 4px 14px rgba(0,0,0,0.15);">
                
                <!-- Logo -->
                <tr>
                    <td align="center" style="padding-bottom: 15px;">
                        <img src="{{ asset('images/redcross_logo.png') }}" 
                             alt="VolunTrack Logo" width="100" height="80"
                             style="display:block;">
                    </td>
                </tr>

                <!-- Greeting -->
                <tr>
                    <td>
                        <h2 style="color:#A01F1F; margin-bottom: 10px;">Hello {{ $user->first_name }},</h2>
                        <p style="font-size:15px; color:#333; margin:0;">
                            Welcome to VolunTrack! Please confirm your email address to activate your account.
                        </p>
                    </td>
                </tr>

                <!-- Button -->
                <tr>
                    <td align="center" style="padding: 25px 0;">
                        <a href="{{ $url }}" class="button">Verify Email</a>
                    </td>
                </tr>

                <!-- Fallback URL -->
                <tr>
                    <td>
                        <p style="font-size:13px; color:#555;">
                            Not working? Copy and paste this link into your browser:
                        </p>
                        <p style="font-size:12px; word-break: break-all; color:#A01F1F;">
                            {{ $url }}
                        </p>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td class="footer" align="center">
                        This is an automated message. Please do not reply.
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>

</body>
</html>
