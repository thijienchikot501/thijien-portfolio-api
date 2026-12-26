<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Thanks for reaching out</title>
</head>
<body style="margin:0;padding:0;background:#09090b;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;color:#fafafa;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#09090b;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#18181b;border:1px solid #3f3f46;border-radius:12px;overflow:hidden;">
                    <!-- Header -->
                    <tr>
                        <td style="padding:32px 32px 24px 32px;border-bottom:1px solid #3f3f46;">
                            <div style="font-size:12px;color:#a1a1aa;text-transform:uppercase;letter-spacing:2px;margin-bottom:8px;">
                                Message Received
                            </div>
                            <div style="font-size:24px;font-weight:600;color:#fafafa;margin:0;">
                                Thanks for reaching out, {{ $contact->name }}
                            </div>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:24px 32px;">
                            <p style="font-size:15px;line-height:1.7;color:#d4d4d8;margin:0 0 16px 0;">
                                Your message has been received. I'll review it and get back to you as soon as possible — usually within 24–48 hours.
                            </p>
                            <p style="font-size:15px;line-height:1.7;color:#d4d4d8;margin:0 0 16px 0;">
                                For reference, here's what you sent:
                            </p>
                        </td>
                    </tr>

                    <!-- Original message recap -->
                    <tr>
                        <td style="padding:0 32px;">
                            <div style="background:#09090b;border:1px solid #27272a;border-radius:8px;padding:16px;">
                                <div style="font-size:12px;color:#71717a;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Subject</div>
                                <div style="font-size:14px;color:#fafafa;font-weight:500;margin-bottom:16px;">
                                    {{ $contact->subject }}
                                </div>
                                <div style="font-size:12px;color:#71717a;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">Your message</div>
                                <div style="font-size:14px;line-height:1.7;color:#d4d4d8;white-space:pre-wrap;">
                                    {{ $contact->message }}
                                </div>
                            </div>
                        </td>
                    </tr>

                    <!-- Sign off -->
                    <tr>
                        <td style="padding:24px 32px;">
                            <p style="font-size:15px;line-height:1.7;color:#d4d4d8;margin:0 0 8px 0;">
                                If you need to add anything, just reply to this email.
                            </p>
                            <p style="font-size:15px;line-height:1.7;color:#fafafa;margin:0;">
                                — Thijien Chikot
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding:16px 32px;background:#09090b;border-top:1px solid #3f3f46;font-size:12px;color:#71717a;">
                            This is an automated acknowledgement — you don't need to reply unless you want to add more context.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>