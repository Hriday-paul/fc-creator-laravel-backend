
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your Password</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f6f9; font-family: Arial, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="padding: 40px 15px;">
        <tr>
            <td align="center">

                <table width="100%" cellpadding="0" cellspacing="0"
                    style="max-width: 500px; background-color: #ffffff; border-radius: 12px; overflow: hidden;">

                    <!-- Header -->
                    <tr>
                        <td align="center" style="background-color: #003BE2; padding: 25px;">
                            <h2 style="color: #ffffff; margin: 0; font-size: 24px;">
                                Password Reset
                            </h2>
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding: 35px 30px; color: #333333;">

                            <h2 style="margin-top: 0; font-size: 20px;">
                                Hello {{ $name }},
                            </h2>

                            <p style="font-size: 15px; line-height: 1.6; color: #555555;">
                                We received a request to reset your password.
                                Use the verification code below to continue.
                            </p>

                            <!-- OTP -->
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center"
                                        style="background-color: #f1f5ff; border: 1px dashed #003BE2; border-radius: 8px; padding: 20px;">
                                        <h1 style="margin: 0; color: #003BE2; font-size: 32px; letter-spacing: 8px;">
                                            {{ $otp }}
                                        </h1>
                                    </td>
                                </tr>
                            </table>

                            <p style="font-size: 14px; color: #777777; text-align: center; margin-top: 15px;">
                                This OTP is valid for <strong>5 minutes</strong>.
                            </p>

                            <p style="font-size: 14px; line-height: 1.6; color: #555555; margin-top: 25px;">
                                If you didn't request a password reset, you can safely ignore this email.
                                Please do not share this code with anyone.
                            </p>

                            <p style="font-size: 15px; color: #333333; margin-bottom: 0;">
                                Best regards,<br>
                                <strong>Support Team</strong>
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="background-color: #f8f9fc; padding: 18px;">
                            <p style="margin: 0; font-size: 12px; color: #999999;">
                                &copy; {{ date('Y') }} All rights reserved.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
