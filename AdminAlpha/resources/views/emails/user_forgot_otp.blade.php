<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>OTP Verification</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f8; font-family:Arial, Helvetica, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td align="center" style="padding:40px 15px;">

            <!-- Card -->
            <table width="100%" max-width="520" cellpadding="0" cellspacing="0"
                   style="max-width:520px; background:#ffffff; border-radius:10px; box-shadow:0 6px 18px rgba(0,0,0,0.08); padding:30px;">

                <!-- Header -->
                <tr>
                    <td align="center" style="padding-bottom:20px;">
                        <h2 style="margin:0; color:#1f2937;">🔐 OTP Verification</h2>
                        <p style="margin:6px 0 0; color:#6b7280; font-size:14px;">
                            Secure access confirmation
                        </p>
                    </td>
                </tr>

                <!-- Body -->
                <tr>
                    <td style="color:#374151; font-size:15px; line-height:22px;">
                        <p>Hello <strong>{{ $name ?? 'User' }}</strong>,</p>


                        <p>
                            We received a request to reset your password.
                            Please use the OTP below to continue.
                        </p>

                        <!-- OTP -->
                        <div style="text-align:center; margin:30px 0;">
                            <span style="
                                display:inline-block;
                                font-size:32px;
                                letter-spacing:6px;
                                font-weight:bold;
                                color:#2563eb;
                                background:#eff6ff;
                                padding:14px 26px;
                                border-radius:8px;">
                                {{ $otp }}
                            </span>
                        </div>

                        <!-- Countdown -->
                        <p style="margin-bottom:8px; font-size:14px; color:#6b7280;">
                            ⏳ OTP expires in <strong>2 minutes</strong>
                        </p>

                        <!-- Progress Bar -->
                        <div style="width:100%; background:#e5e7eb; border-radius:10px; overflow:hidden;">
                            <div style="
                                height:10px;
                                width:100%;
                                background:#2563eb;
                                animation: countdown 120s linear forwards;">
                            </div>
                        </div>

                        <!-- Animation -->
                        <style>
                            @keyframes countdown {
                                from { width:100%; }
                                to { width:0%; }
                            }
                        </style>

                        <p style="margin-top:20px; font-size:14px; color:#6b7280;">
                            If you did not request this password reset, please ignore this email.
                        </p>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="padding-top:30px; border-top:1px solid #e5e7eb; font-size:13px; color:#9ca3af;">
                        <p style="margin:0;">
                            Regards,<br>
                            <strong style="color:#374151;">Team Alpha</strong>
                        </p>
                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>
</html>
