<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>New Contact Submission</title>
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
                                New Contact Submission
                            </div>
                            <div style="font-size:24px;font-weight:600;color:#fafafa;margin:0;">
                                {{ $contact->subject }}
                            </div>
                        </td>
                    </tr>

                    <!-- From -->
                    <tr>
                        <td style="padding:24px 32px 0 32px;">
                            <div style="font-size:12px;color:#71717a;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">From</div>
                            <div style="font-size:16px;color:#fafafa;font-weight:500;margin-bottom:4px;">
                                {{ $contact->name }}
                            </div>
                            <div style="font-size:14px;color:#a1a1aa;">
                                <a href="mailto:{{ $contact->email }}" style="color:#a1a1aa;text-decoration:none;">
                                    {{ $contact->email }}
                                </a>
                            </div>
                        </td>
                    </tr>

                    <!-- Message -->
                    <tr>
                        <td style="padding:24px 32px 0 32px;">
                            <div style="font-size:12px;color:#71717a;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">Message</div>
                            <div style="font-size:15px;line-height:1.7;color:#d4d4d8;white-space:pre-wrap;background:#09090b;border:1px solid #27272a;border-radius:8px;padding:16px;">
                                {{ $contact->message }}
                            </div>
                        </td>
                    </tr>

                    <!-- Reply CTA -->
                    <tr>
                        <td style="padding:24px 32px 32px 32px;">
                            <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject }}"
                               style="display:inline-block;background:#fafafa;color:#09090b;text-decoration:none;font-weight:600;font-size:14px;padding:12px 24px;border-radius:8px;">
                                Reply to {{ $contact->name }}
                            </a>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding:16px 32px;background:#09090b;border-top:1px solid #3f3f46;font-size:12px;color:#71717a;">
                            Submitted {{ $contact->created_at->format('M j, Y \a\t g:i A T') }} · ID #{{ $contact->id }} · Status: {{ $contact->status }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>