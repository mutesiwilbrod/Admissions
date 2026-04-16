<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Application Received</title></head>
<body style="font-family: Arial, sans-serif; color: #212121; background: #F5F5F5; padding: 20px;">
<div style="max-width: 600px; margin: 0 auto; background: #fff; border-radius: 6px; overflow: hidden;">
    <div style="background: #1B2A4A; padding: 20px; text-align: center;">
        <h2 style="color: #fff; margin: 0;">Mount International University</h2>
        <p style="color: #C8972B; margin: 6px 0 0;">Admissions Portal</p>
    </div>
    <div style="padding: 24px;">
        <p>Dear {{ $application->applicant->full_name }},</p>
        <p>Thank you for submitting your application to <strong>Mount International University</strong>. Your application has been received and is currently under review.</p>
        <table style="width: 100%; margin: 16px 0; border-collapse: collapse;">
            <tr><td style="padding: 8px; border-bottom: 1px solid #eee; font-weight: bold;">Programme:</td><td style="padding: 8px; border-bottom: 1px solid #eee;">{{ $application->programme->programme_name }}</td></tr>
            <tr><td style="padding: 8px; border-bottom: 1px solid #eee; font-weight: bold;">Intake:</td><td style="padding: 8px; border-bottom: 1px solid #eee;">{{ $application->intake->name }}</td></tr>
        </table>
        <p>We will notify you once a decision has been made. If you have any questions, please contact our admissions office.</p>
        <p style="margin-top: 20px;">Best regards,<br><strong style="color: #1B2A4A;">MIU Admissions Team</strong></p>
    </div>
    <div style="background: #C8972B; padding: 10px; text-align: center; font-size: 11px; color: #fff;">
        Mount International University &bull; admissions@miu.ac.ug
    </div>
</div>
</body>
</html>
