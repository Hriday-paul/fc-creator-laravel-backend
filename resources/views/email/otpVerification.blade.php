
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f6f9; font-family: Arial, Helvetica, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="padding: 40px 15px;">
        <tr>
            <td align="center">

                <table width="100%" cellpadding="0" cellspacing="0"
                    style="max-width: 500px; background-color: #ffffff; border-radius: 12px; overflow: hidden;">

                    <!-- Content -->
                    <tr>
                        <td style="padding: 35px 30px; color: #333333;">

                            <h2 style="margin: 0 0 15px; font-size: 21px;">
                                Hello {{ $name }},
                            </h2>

                            <p style="font-size: 15px; line-height: 1.7; color: #555555;">
                                Thank you for creating an account.
                                Please use the verification code below
                                to verify your email address.
                            </p>

                            <!-- OTP -->
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center" style="padding: 25px 0;">
                                        <div style="
                                            display: inline-block;
                                            padding: 18px 35px;
                                            background-color: #f0f4ff;
                                            border: 1px dashed #003BE2;
                                            border-radius: 8px;
                                            color: #003BE2;
                                            font-size: 32px;
                                            font-weight: bold;
                                            letter-spacing: 10px;
                                        ">
                                            {{ $otp }}
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <p style="text-align: center; color: #777777; font-size: 13px;">
                                This verification code expires in
                                <strong>5 minutes</strong>.
                            </p>

                            <hr style="border: 0; border-top: 1px solid #eeeeee; margin: 25px 0;">

                            <p style="font-size: 14px; line-height: 1.7; color: #777777;">
                                <strong>Security Notice:</strong>
                                Never share this verification code with anyone.
                                Our team will never ask you for this code.
                            </p>

                            <p style="font-size: 14px; line-height: 1.7; color: #777777;">
                                If you didn't request this verification code,
                                you can safely ignore this email.
                            </p>

                            <p style="margin-top: 30px; font-size: 14px; color: #555555;">
                                Best regards,<br>
                                <strong>Team</strong>
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="background-color: #f8f9fc; padding: 20px;">
                            <p style="margin: 0; color: #999999; font-size: 12px;">
                                &copy; {{ date('Y') }}.
                                All rights reserved.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
