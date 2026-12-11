NEW {{ strtoupper($formName) }} | {{ $siteName }}

A visitor submitted a form on your website.

Submission details
------------------
@foreach ($details as $label => $value)
{{ $label }}: {{ $value }}
@endforeach

Received: {{ now()->format('M j, Y \a\t g:i A') }}
Please follow up with the customer when convenient.
Site: {{ $siteUrl }}
