@extends('emails.layouts.base')

@section('preheader', 'A new '.$formName.' has been submitted to '.$siteName.'.')

@section('content')
    <p style="margin:0 0 8px;color:#c04c3f;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;">New website submission</p>
    <h1 style="margin:0 0 16px;color:#173d4d;font-family:Georgia,'Times New Roman',serif;font-size:27px;font-weight:700;line-height:1.3;">{{ $formName }}</h1>
    <p style="margin:0 0 24px;color:#475569;font-size:15px;line-height:1.6;">
        A visitor has submitted a form on your website. The information is listed below for your review.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%;border:1px solid #e2e8f0;border-collapse:collapse;">
        @foreach ($details as $label => $value)
            <tr>
                <th scope="row" align="left" valign="top" style="width:34%;padding:11px 12px;border-bottom:1px solid #e2e8f0;background:#f8fafc;color:#334155;font-size:13px;font-weight:600;">{{ $label }}</th>
                <td valign="top" style="padding:11px 12px;border-bottom:1px solid #e2e8f0;color:#334155;font-size:14px;line-height:1.5;white-space:pre-wrap;word-break:break-word;">{{ $value }}</td>
            </tr>
        @endforeach
    </table>

    <p style="margin:22px 0 0;color:#64748b;font-size:13px;line-height:1.6;">
        Submitted {{ now()->format('M j, Y \a\t g:i A') }}. Please follow up with the customer when convenient.
    </p>
    @if (! empty($details['Email']))
        <p style="margin:18px 0 0;">
            <a href="mailto:{{ $details['Email'] }}" style="display:inline-block;padding:11px 18px;border-radius:6px;background:#c04c3f;color:#ffffff;font-size:14px;font-weight:600;text-decoration:none;">Reply to customer</a>
        </p>
    @endif
@endsection
