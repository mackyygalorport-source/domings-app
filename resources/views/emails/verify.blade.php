<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body style="margin:0;padding:0;background-color:#e8f4f4;font-family:Arial,sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#e8f4f4;padding:40px 16px;">
        <tr>
            <td align="center">

                <table width="600" cellpadding="0" cellspacing="0"
                    style="max-width:600px;width:100%;border-radius:24px;overflow:hidden;box-shadow:0 16px 56px rgba(0,128,128,0.13);">

                    <!-- Top bar -->
                    <tr>
                        <td style="background-color:#008080;height:6px;font-size:0;line-height:0;">&nbsp;</td>
                    </tr>

                    <!-- White body -->
                    <tr>
                        <td style="background-color:#ffffff;padding:52px 56px 40px;">

                            <!-- Brand (NO asset(), NO Tailwind classes) -->
                            <p style="margin:0 0 32px;font-size:0;">
                                <span
                                    style="font-size:13px;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:#008080;">
                                    &#9670; DOMINGS HUB
                                </span>
                            </p>

                            <!-- Heading -->
                            <h1
                                style="margin:0 0 8px;font-size:28px;font-weight:700;color:#008080;letter-spacing:-0.5px;">
                                Email Verification
                            </h1>
                            <p style="margin:0 0 36px;font-size:14px;color:#b2d8d8;line-height:1.6;">
                                Verify your identity to continue.
                            </p>

                            <!-- Divider -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:36px;">
                                <tr>
                                    <td style="height:2px;background-color:#b2d8d8;font-size:0;line-height:0;">&nbsp;
                                    </td>
                                </tr>
                            </table>

                            <!-- Greeting -->
                            <p style="margin:0 0 28px;font-size:15px;color:#66b2b2;line-height:1.7;">
                                Hi <strong style="color:#008080;">{{ $email }}</strong>,<br>
                                Welcome to Tagoloan the 6-digit code below to verify your account. This code expires in
                                <strong style="color:#008080;">10 minutes</strong>.
                            </p>

                            <!-- OTP Digits — table-based, Gmail safe -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:40px;">
                                <tr>
                                    <td align="center">
                                        <table cellpadding="0" cellspacing="0">
                                            <tr>
                                                @foreach(str_split($otp) as $digit)
                                                    <td style="padding:0 5px;">
                                                        <table cellpadding="0" cellspacing="0">
                                                            <tr>
                                                                <td align="center" valign="middle"
                                                                    style="width:56px;height:64px;border:2px solid #66b2b2;border-radius:12px;background-color:#ffffff;box-shadow:0 4px 12px rgba(0,128,128,0.08);">
                                                                    <span
                                                                        style="font-size:28px;font-weight:700;color:#008080;line-height:1;">{{ $digit }}</span>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                @endforeach
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Warning -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:36px;">
                                <tr>
                                    <td
                                        style="background-color:#f0faf8;border-left:3px solid #66b2b2;border-radius:8px;padding:14px 18px;">
                                        <p style="margin:0;font-size:12px;color:#66b2b2;line-height:1.6;">
                                            &#9888; If you did not request this code, please ignore this email or
                                            contact support immediately.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- Divider -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:28px;">
                                <tr>
                                    <td style="height:1px;background-color:#b2d8d8;font-size:0;line-height:0;">&nbsp;
                                    </td>
                                </tr>
                            </table>

                            <!-- Footer note -->
                            <p style="margin:0;font-size:12px;color:#b2d8d8;line-height:1.7;text-align:center;">
                                This email was sent by <strong style="color:#66b2b2;">DomingsHub</strong>.
                            </p>

                        </td>
                    </tr>

                    <!-- Bottom teal panel -->
                    <tr>
                        <td style="background-color:#66b2b2;padding:28px 56px;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td>
                                        <p style="margin:0 0 4px;font-size:13px;font-weight:700;color:#ffffff;">
                                            DomingsHub Security Team</p>
                                        <p style="margin:0;font-size:12px;color:rgba(255,255,255,0.75);">We never ask
                                            for your password via email.</p>
                                    </td>
                                    <td align="right">
                                        <table cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td
                                                    style="background-color:rgba(255,255,255,0.18);border-radius:8px;padding:10px 18px;">
                                                    <span
                                                        style="font-size:12px;font-weight:700;color:#ffffff;letter-spacing:1px;">SECURE
                                                        MAIL</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Bottom bar -->
                    <tr>
                        <td style="background-color:#008080;height:6px;font-size:0;line-height:0;">&nbsp;</td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>