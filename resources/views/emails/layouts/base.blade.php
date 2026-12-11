<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <title>{{ trim($__env->yieldContent('title')) ?: $siteName }}</title>
</head>
<body style="margin:0;padding:0;background:#f4f6f8;font-family:Arial,Helvetica,sans-serif;color:#334155;-webkit-font-smoothing:antialiased;">
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;">
        @yield('preheader')
    </div>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%;background:#f4f6f8;">
        <tr>
            <td align="center" style="padding:28px 12px;">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:620px;border-collapse:separate;">
                    <tr>
                        <td align="center" style="padding:24px 28px;background:#173d4d;border-bottom:4px solid #f05264;border-radius:10px 10px 0 0;">
                            @if ($siteLogoIsCustom)
                                <img src="{{ $siteLogoUrl }}" alt="{{ $siteName }}" style="display:block;width:auto;max-width:210px;height:auto;max-height:48px;margin:0 auto;border:0;">
                            @else
                                <table role="presentation" align="center" cellpadding="0" cellspacing="0" border="0">
                                    <tr>
                                        <td valign="middle" style="padding-right:12px;">
                                            <img src="{{ $siteLogoUrl }}" width="42" height="42" alt="" style="display:block;width:42px;height:42px;border:0;">
                                        </td>
                                        <td valign="middle" style="font-family:Georgia,'Times New Roman',serif;color:#ffffff;font-size:20px;font-weight:700;letter-spacing:.2px;">
                                            {{ $siteName }}
                                        </td>
                                    </tr>
                                </table>
                            @endif
                            @if ($siteTagline)
                                <p style="margin:9px 0 0;color:#dbe7eb;font-size:12px;line-height:1.5;letter-spacing:.2px;text-align:center;">{{ $siteTagline }}</p>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:34px 30px;background:#ffffff;font-family:Arial,Helvetica,sans-serif;">
                            @yield('content')
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:19px 28px;background:#f8fafc;border:1px solid #e2e8f0;border-top:0;border-radius:0 0 10px 10px;">
                            <p style="margin:0;color:#64748b;font-size:12px;line-height:1.6;">
                                Sent by <a href="{{ $siteUrl }}" style="color:#173d4d;text-decoration:underline;">{{ $siteName }}</a>.
                                @if ($siteEmail)
                                    Contact us at <a href="mailto:{{ $siteEmail }}" style="color:#173d4d;text-decoration:underline;">{{ $siteEmail }}</a>.
                                @endif
                            </p>
                            <p style="margin:8px 0 0;color:#94a3b8;font-size:11px;line-height:1.5;">
                                This is an automated email related to your interaction with {{ $siteName }}.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
