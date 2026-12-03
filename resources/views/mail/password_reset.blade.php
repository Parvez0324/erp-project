<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your Password - KAN Infocom ERP</title>
</head>
<body style="margin:0;padding:0;background-color:#F1F5F9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;-webkit-font-smoothing:antialiased;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#F1F5F9;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="540" cellspacing="0" cellpadding="0" border="0" style="max-width:540px;width:100%;background-color:#FFFFFF;border-radius:14px;overflow:hidden;border:1px solid #E2E8F0;box-shadow:0 10px 25px rgba(15,23,42,0.06);">
                    <!-- Header Banner -->
                    <tr>
                        <td style="background:linear-gradient(135deg,#07122B 0%,#12285A 60%,#2563EB 100%);background-color:#091530;padding:24px 32px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td align="left" style="vertical-align:middle;">
                                        <span style="display:inline-block;font-size:18px;font-weight:800;letter-spacing:0.4px;color:#FFFFFF;">KAN INFOCOM</span>
                                        <span style="display:inline-block;margin-left:8px;padding:2px 8px;border-radius:999px;background-color:rgba(56,189,248,0.18);border:1px solid rgba(56,189,248,0.35);color:#7DD3FC;font-size:10px;font-weight:700;letter-spacing:0.8px;text-transform:uppercase;">ERP</span>
                                    </td>
                                    <td align="right" style="vertical-align:middle;color:#CBD5E1;font-size:11px;font-weight:600;">
                                        Account Security
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding:30px 32px 24px 32px;color:#334155;">
                            <h1 style="margin:0 0 12px 0;font-size:20px;font-weight:700;color:#0F172A;line-height:1.3;">
                                Hello {{ $userName ?? 'there' }},
                            </h1>
                            <p style="margin:0 0 16px 0;font-size:14px;line-height:1.6;color:#475569;">
                                We received a request to reset the password for your <strong>KAN Infocom ERP</strong> account (<span style="color:#0F172A;">{{ $userEmail ?? '' }}</span>). Click the button below to choose a new password:
                            </p>

                            <!-- Primary CTA Button -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin:24px 0;">
                                <tr>
                                    <td align="center" bgcolor="#2563EB" style="border-radius:8px;">
                                        <a href="{{ $resetUrl }}" target="_blank" style="display:inline-block;padding:13px 28px;font-size:14px;font-weight:600;color:#FFFFFF;text-decoration:none;border-radius:8px;background-color:#2563EB;">
                                            Reset Password &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 10px 0;font-size:13px;line-height:1.55;color:#64748B;">
                                This password reset link will expire in <strong style="color:#0F172A;">60 minutes</strong> for your security.
                            </p>
                            <p style="margin:0 0 22px 0;font-size:13px;line-height:1.55;color:#64748B;">
                                If you did not request a password reset, no further action is required and your account remains secure.
                            </p>

                            <!-- Fallback URL Box -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#F8FAFC;border:1px solid #E2E8F0;border-radius:8px;">
                                <tr>
                                    <td style="padding:14px 16px;">
                                        <div style="font-size:11px;font-weight:600;color:#64748B;margin-bottom:6px;">
                                            Having trouble clicking the button? Copy and paste this URL into your browser:
                                        </div>
                                        <a href="{{ $resetUrl }}" target="_blank" style="font-size:11.5px;color:#2563EB;word-break:break-all;text-decoration:none;">
                                            {{ $resetUrl }}
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color:#F8FAFC;border-top:1px solid #E2E8F0;padding:16px 32px;text-align:center;">
                            <div style="font-size:11.5px;color:#64748B;line-height:1.5;">
                                &copy; {{ date('Y') }} <strong>KAN Infocom</strong>. All rights reserved.
                            </div>
                            <div style="font-size:10.5px;color:#94A3B8;margin-top:3px;">
                                Automated security message &bull; Enterprise Resource Planning Platform
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
