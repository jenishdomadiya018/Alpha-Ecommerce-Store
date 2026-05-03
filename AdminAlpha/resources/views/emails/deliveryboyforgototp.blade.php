<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Password Reset OTP</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f8; font-family:Arial, Helvetica, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td align="center" style="padding:40px 15px;">

            <table width="500" cellpadding="0" cellspacing="0" 
                   style="background:#ffffff; border-radius:8px; padding:30px;">

                <tr>
                    <td align="center">
                        <h2 style="color:#333;">Password Reset Request</h2>
                    </td>
                </tr>

                <tr>
                    <td style="padding-top:20px; color:#555;">
                        Hello {{ $name }},
                    </td>
                </tr>

                <tr>
                    <td style="padding-top:15px; color:#555;">
                        We received a request to reset your delivery partner account password.
                    </td>
                </tr>

                <tr>
                    <td align="center" style="padding:25px 0;">
                        <div style="font-size:28px; font-weight:bold; letter-spacing:5px; 
                                    background:#f1f3f5; padding:15px; display:inline-block;
                                    border-radius:6px; color:#000;">
                            {{ $otp }}
                        </div>
                    </td>
                </tr>

                <tr>
                    <td style="color:#777;">
                        This OTP is valid for 2 minutes.
                        Please do not share this code with anyone.
                    </td>
                </tr>

                <tr>
                    <td style="padding-top:30px; color:#999; font-size:12px;">
                        If you did not request this, please ignore this email.
                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>
</html>
