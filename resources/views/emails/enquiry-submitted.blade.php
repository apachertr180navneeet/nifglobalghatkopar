<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $formTitle }} – NIF Global Ghatkopar</title>
</head>
<body style="margin:0;padding:24px;background:#fcf6f4;font-family:Arial,Helvetica,sans-serif;color:#2e0914;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;margin:0 auto;background:#ffffff;border:1px solid #eadcd8;border-radius:14px;overflow:hidden;">
        <tr>
            <td style="background:#4b081b;padding:22px 26px;color:#ffffff;">
                <p style="margin:0 0 6px;font-size:12px;letter-spacing:1.4px;text-transform:uppercase;color:#f3c4b8;">NIF Global Ghatkopar</p>
                <h1 style="margin:0;font-size:21px;line-height:1.3;">New Submission: {{ $formTitle }}</h1>
            </td>
        </tr>
        <tr>
            <td style="padding:24px 26px;">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="8" style="border-collapse:collapse;font-size:14px;">
                    <tr>
                        <td style="width:140px;font-weight:bold;color:#6b4952;border-bottom:1px solid #f0e3df;">Form Source</td>
                        <td style="border-bottom:1px solid #f0e3df;"><strong>{{ $formTitle }}</strong> (<code>{{ $enquiry->source }}</code>)</td>
                    </tr>
                    <tr>
                        <td style="font-weight:bold;color:#6b4952;border-bottom:1px solid #f0e3df;">Name</td>
                        <td style="border-bottom:1px solid #f0e3df;">{{ $enquiry->name }}</td>
                    </tr>
                    @if(!empty($enquiry->email))
                    <tr>
                        <td style="font-weight:bold;color:#6b4952;border-bottom:1px solid #f0e3df;">Email</td>
                        <td style="border-bottom:1px solid #f0e3df;"><a href="mailto:{{ $enquiry->email }}" style="color:#8b0d29;">{{ $enquiry->email }}</a></td>
                    </tr>
                    @endif
                    @if(!empty($enquiry->phone) && $enquiry->phone !== 'N/A')
                    <tr>
                        <td style="font-weight:bold;color:#6b4952;border-bottom:1px solid #f0e3df;">Phone</td>
                        <td style="border-bottom:1px solid #f0e3df;"><a href="tel:{{ $enquiry->phone }}" style="color:#8b0d29;">{{ $enquiry->phone }}</a></td>
                    </tr>
                    @endif
                    @if(!empty($enquiry->course))
                    <tr>
                        <td style="font-weight:bold;color:#6b4952;border-bottom:1px solid #f0e3df;">Course</td>
                        <td style="border-bottom:1px solid #f0e3df;">{{ $enquiry->course }}</td>
                    </tr>
                    @endif
                    @if(!empty($customSubject))
                    <tr>
                        <td style="font-weight:bold;color:#6b4952;border-bottom:1px solid #f0e3df;">Subject</td>
                        <td style="border-bottom:1px solid #f0e3df;">{{ $customSubject }}</td>
                    </tr>
                    @endif
                    @if(!empty($enquiry->message))
                    <tr>
                        <td style="font-weight:bold;color:#6b4952;border-bottom:1px solid #f0e3df;vertical-align:top;">Message</td>
                        <td style="border-bottom:1px solid #f0e3df;white-space:pre-line;">{{ $enquiry->message }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td style="font-weight:bold;color:#6b4952;">Submitted At</td>
                        <td>{{ $enquiry->created_at?->timezone('Asia/Kolkata')->format('d M Y, h:i A') ?? now()->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
