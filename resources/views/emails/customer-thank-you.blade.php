@extends('emails.layouts.base')

@section('preheader', $thanksMessage)

@section('content')
    <p style="margin:0 0 8px;color:#c04c3f;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;">{{ $formName }}</p>
    <h1 style="margin:0 0 18px;color:#173d4d;font-family:Georgia,'Times New Roman',serif;font-size:27px;font-weight:700;line-height:1.3;">{{ $customerHeading }}</h1>
    <p style="margin:0 0 16px;color:#334155;font-size:16px;line-height:1.6;">Hello {{ $customerName ?: 'there' }},</p>
    <p style="margin:0 0 18px;color:#475569;font-size:15px;line-height:1.7;">{{ $thanksMessage }}</p>
    <p style="margin:0 0 24px;color:#475569;font-size:15px;line-height:1.7;">
        We appreciate you choosing {{ $siteName }}. If you have any questions, contact our team using the details below.
    </p>

    <table role="presentation" cellpadding="0" cellspacing="0" border="0">
        <tr>
            <td style="border-radius:6px;background:#c04c3f;">
                <a href="{{ $siteUrl }}" style="display:inline-block;padding:12px 20px;color:#ffffff;font-size:14px;font-weight:600;text-decoration:none;">Visit {{ $siteName }}</a>
            </td>
        </tr>
    </table>
@endsection
