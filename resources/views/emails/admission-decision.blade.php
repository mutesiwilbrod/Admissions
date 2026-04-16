<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Admission Decision</title></head>
<body style="font-family: Arial, sans-serif; color: #212121; background: #F5F5F5; padding: 20px;">
<div style="max-width: 600px; margin: 0 auto; background: #fff; border-radius: 6px; overflow: hidden;">
    <div style="background: #1B2A4A; padding: 20px; text-align: center;">
        <h2 style="color: #fff; margin: 0;">Mount International University</h2>
        <p style="color: #C8972B; margin: 6px 0 0;">Admissions Decision</p>
    </div>
    <div style="padding: 24px;">
        <p>Dear {{ $application->applicant->full_name }},</p>
        @if($application->status === 'ADMITTED')
        <p style="color: #1B2A4A; font-size: 16px;"><strong>Congratulations! You have been admitted to Mount International University.</strong></p>
        <p>Your admission number is: <strong style="color: #C8972B; font-size: 18px;">{{ $application->admission_number }}</strong></p>
        <p>Please find your admission letter attached to this email. Report to the campus on or before the semester start date.</p>
        @elseif($application->status === 'REJECTED')
        <p>We regret to inform you that your application for <strong>{{ $application->programme->programme_name }}</strong> was not successful at this time.</p>
        @if($application->decision_reason)
        <p><strong>Reason:</strong> {{ $application->decision_reason }}</p>
        @endif
        <p>We encourage you to reapply in a future intake or consider other available programmes.</p>
        @endif
        <p style="margin-top: 20px;">Best regards,<br><strong style="color: #1B2A4A;">MIU Admissions Team</strong></p>
    </div>
    <div style="background: #C8972B; padding: 10px; text-align: center; font-size: 11px; color: #fff;">
        Mount International University &bull; admissions@miu.ac.ug
    </div>
</div>
</body>
</html>
