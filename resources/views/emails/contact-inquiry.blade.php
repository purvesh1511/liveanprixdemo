<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Inquiry</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333333; background-color: #f4f7f6; margin: 0; padding: 0;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width: 640px; margin: 24px auto; background: #ffffff; border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0;">
        <tr>
            <td style="background: #0f172a; color: #00ffb3; padding: 24px; text-align: center;">
                <h1 style="margin: 0; font-size: 24px; font-weight: 900; letter-spacing: -0.5px;">New Contact Inquiry</h1>
                <p style="margin: 6px 0 0; font-size: 13px; color: #94a3b8;">{{ config('app.name', 'Anprix Solutions') }}</p>
            </td>
        </tr>
        <tr>
            <td style="padding: 28px 32px;">
                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <td style="font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; color: #64748b; padding-bottom: 4px;">Name</td>
                    </tr>
                    <tr>
                        <td style="font-size: 17px; color: #111827; padding-bottom: 20px;">{{ $inquiry->name }}</td>
                    </tr>

                    <tr>
                        <td style="font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; color: #64748b; padding-bottom: 4px;">Email</td>
                    </tr>
                    <tr>
                        <td style="font-size: 17px; color: #111827; padding-bottom: 20px;"><a href="mailto:{{ $inquiry->email }}" style="color: #00ffb3; text-decoration: none;">{{ $inquiry->email }}</a></td>
                    </tr>

                    @if($inquiry->phone)
                    <tr>
                        <td style="font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; color: #64748b; padding-bottom: 4px;">Phone</td>
                    </tr>
                    <tr>
                        <td style="font-size: 17px; color: #111827; padding-bottom: 20px;"><a href="tel:{{ $inquiry->phone }}" style="color: #00b7ff; text-decoration: none;">{{ $inquiry->phone }}</a></td>
                    </tr>
                    @endif

                    @if($inquiry->service)
                    <tr>
                        <td style="font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; color: #64748b; padding-bottom: 4px;">Service Interested In</td>
                    </tr>
                    <tr>
                        <td style="font-size: 17px; color: #111827; padding-bottom: 20px;">{{ $inquiry->service }}</td>
                    </tr>
                    @endif

                    @if($inquiry->budget)
                    <tr>
                        <td style="font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; color: #64748b; padding-bottom: 4px;">Budget</td>
                    </tr>
                    <tr>
                        <td style="font-size: 17px; color: #111827; padding-bottom: 20px;">{{ $inquiry->budget }}</td>
                    </tr>
                    @endif

                    <tr>
                        <td style="font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; color: #64748b; padding-bottom: 4px;">Message</td>
                    </tr>
                    <tr>
                        <td style="background: #f8fafc; border-left: 4px solid #00ffb3; padding: 16px; border-radius: 6px; color: #1f2937;">{{ nl2br(e($inquiry->message)) }}</td>
                    </tr>

                    <tr>
                        <td style="padding-top: 24px; font-size: 12px; color: #94a3b8;">
                            <p style="margin: 0 0 4px;">IP Address: {{ $inquiry->ip_address }}</p>
                            <p style="margin: 0;">Submitted At: {{ $inquiry->created_at ?? now() }}</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="background: #f1f5f9; padding: 16px 24px; text-align: center;">
                <p style="margin: 0; font-size: 11px; color: #64748b;">© {{ date('Y') }} {{ config('app.name', 'Anprix Solutions') }}. All rights reserved.</p>
            </td>
        </tr>
    </table>
</body>
</html>
