<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>New enquiry</title>
</head>
<body style="font-family:Arial,Helvetica,sans-serif;color:#1a1a1a;line-height:1.5">

    <h2 style="color:#0b2545;margin:0 0 16px">New enquiry from {{ $enquiry->name }}</h2>

    <table cellpadding="8" cellspacing="0" border="0" style="border-collapse:collapse;width:100%;max-width:640px">
        <tr>
            <td style="width:200px;background:#f4f6f9;font-weight:bold">Name</td>
            <td>{{ $enquiry->name }}</td>
        </tr>
        <tr>
            <td style="background:#f4f6f9;font-weight:bold">Telephone</td>
            <td>{{ $enquiry->phone }}</td>
        </tr>
        <tr>
            <td style="background:#f4f6f9;font-weight:bold">Email</td>
            <td>{{ $enquiry->email ?: '—' }}</td>
        </tr>
        <tr>
            <td style="background:#f4f6f9;font-weight:bold">Enquiry for</td>
            <td>{{ $enquiry->subject === 'myself' ? 'Myself' : 'A relative or friend' }}</td>
        </tr>
        <tr>
            <td style="background:#f4f6f9;font-weight:bold">Area / postcode</td>
            <td>{{ $enquiry->area ?: '—' }}</td>
        </tr>
        <tr>
            <td style="background:#f4f6f9;font-weight:bold">Companionship type</td>
            <td>{{ $enquiry->type ?: '—' }}</td>
        </tr>
        <tr>
            <td style="background:#f4f6f9;font-weight:bold">Preferred contact</td>
            <td>{{ $enquiry->method ?: '—' }}</td>
        </tr>
        <tr>
            <td style="background:#f4f6f9;font-weight:bold">Preferred times</td>
            <td>{{ $enquiry->times ?: '—' }}</td>
        </tr>
        <tr>
            <td style="background:#f4f6f9;font-weight:bold;vertical-align:top">Notes</td>
            <td>{!! nl2br(e($enquiry->notes ?: '—')) !!}</td>
        </tr>
    </table>

    <p style="margin-top:24px;font-size:13px;color:#666">
        Submitted {{ $enquiry->created_at->format('j M Y, H:i') }} &middot; Ref #{{ $enquiry->id }}
    </p>
</body>
</html>