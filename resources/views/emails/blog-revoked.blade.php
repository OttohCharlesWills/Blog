<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="margin:0;padding:32px 12px;background:#f4f6f8;font-family:Barlow,Arial,sans-serif;color:#14202b;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:12px;overflow:hidden;">
        <tr>
            <td style="background:#14202b;padding:22px 28px;color:#ffffff;font-size:22px;font-weight:700;">
                <span style="color:#f0a30f;">&#9673;</span> Equipment
            </td>
        </tr>
        <tr>
            <td style="padding:30px 28px;font-size:16px;line-height:1.6;">
                <span style="display:inline-block;background:#fee2e2;color:#991b1b;border-radius:99px;padding:4px 12px;font-size:13px;font-weight:700;">Revoked</span>
                <h1 style="margin:16px 0 10px;font-size:24px;line-height:1.3;">Your post was revoked</h1>
                <p style="margin:0 0 18px;">Hi {{ $blog->user?->name ?? 'there' }}, your post has been revoked by an admin.</p>
                <div style="border-left:5px solid #f0a30f;background:#f4f6f8;padding:14px 16px;font-size:18px;font-weight:700;">{{ $blog->title }}</div>
                <p style="margin:20px 0 6px;font-weight:700;">Reason</p>
                <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:14px 16px;white-space:pre-line;">{{ $reason }}</div>
                <p style="margin:26px 0 0;">
                    <a href="{{ url('/login') }}" style="display:inline-block;background:#f0a30f;color:#14202b;text-decoration:none;font-weight:700;padding:13px 24px;border-radius:8px;">Log in to review it</a>
                </p>
            </td>
        </tr>
        <tr>
            <td style="padding:16px 28px;border-top:1px solid #e2e8f0;color:#64748b;font-size:13px;">
                You're receiving this because you write for Equipment.
            </td>
        </tr>
    </table>
</body>
</html>