<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>New Contact Form Submission - Bangar Trafico</title>
</head>
<body style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f7fa; padding: 30px; margin: 0;">
    <table cellpadding="0" cellspacing="0" border="0" style="max-width: 620px; margin: auto; background-color: #ffffff; border: 1px solid #d1d9e6; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.05);">
        <tr>
            <td style="background-color: #4584ccff; padding: 20px 30px; text-align: center; border-top-left-radius: 8px; border-top-right-radius: 8px;">
                <img src="https://bangartrafico.com/assets/images/logo.png" alt="Bangar Trafico Logo" style="max-width:150px;">
                <h1 style="color: #f7fafdff; margin: 0; font-weight: 700; font-size: 24px;">Bangar Trafico</h1>
                <p style="color: #f7fafdff; font-size: 14px; margin: 4px 0 0 0;">New Contact Form Submission</p>
            </td>
        </tr>
        <tr>
            <td style="padding: 30px; color: #2c3e50; font-size: 16px; line-height: 1.5;">
                <p style="margin: 0 0 15px 0;"><strong>Name:</strong> {{ $details['name'] }}</p>
                <p style="margin: 0 0 15px 0;"><strong>Email:</strong> {{ $details['email'] }}</p>
                <p style="margin: 0 0 15px 0;"><strong>Phone:</strong> {{ $details['number'] ?? 'N/A' }}</p>
                <p style="margin: 0 0 15px 0;"><strong>Subject:</strong> {{ $details['subject'] }}</p>
                <p style="margin: 0 0 10px 0;"><strong>Message:</strong></p>
                <p style="background-color: #f0f4f8; padding: 15px; border-radius: 6px; color: #34495e; white-space: pre-wrap; border: 1px solid #d1d9e6;">{!! nl2br(e($details['message'])) !!}</p>
            </td>
        </tr>
        <tr>
            <td style="background-color: #f5f7fa; padding: 15px 30px; font-size: 13px; color: #7f8c8d; text-align: center; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
                &copy; {{ date('Y') }} Bangar Trafico. All rights reserved.
            </td>
        </tr>
    </table>
</body>
</html>
