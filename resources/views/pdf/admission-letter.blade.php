<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admission Letter</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; color: #212121; font-size: 12px; line-height: 1.6; }
        .header { background-color: #1B2A4A; color: #FFFFFF; padding: 20px 30px; text-align: center; }
        .header h1 { font-size: 22px; letter-spacing: 2px; }
        .header p { font-size: 11px; color: #C8972B; margin-top: 4px; }
        .gold-bar { background-color: #C8972B; height: 6px; }
        .content { padding: 30px; }
        .ref-date { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .ref-date .ref { font-size: 11px; color: #555; }
        .greeting { margin-bottom: 16px; font-size: 13px; }
        .section-title { background-color: #1B2A4A; color: #FFFFFF; padding: 6px 12px; font-size: 12px; margin: 20px 0 10px; }
        .details-table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .details-table td { padding: 7px 10px; border-bottom: 1px solid #eee; font-size: 11px; }
        .details-table td:first-child { font-weight: bold; color: #1B2A4A; width: 40%; }
        .highlight-box { background-color: #F5F5F5; border-left: 4px solid #C8972B; padding: 12px 16px; margin: 16px 0; }
        .admission-number { font-size: 18px; font-weight: bold; color: #1B2A4A; }
        .footer { margin-top: 40px; font-size: 10px; color: #777; text-align: center; border-top: 1px solid #ddd; padding-top: 12px; }
        .signature-area { margin-top: 40px; }
        .signature-line { border-top: 1px solid #333; width: 200px; margin-top: 40px; }
        .signature-label { font-size: 10px; color: #555; margin-top: 4px; }
        .bursary-badge { background-color: #C8972B; color: #fff; padding: 3px 10px; border-radius: 3px; font-size: 10px; display: inline-block; }
    </style>
</head>
<body>
<div class="header">
    <h1>MOUNT INTERNATIONAL UNIVERSITY</h1>
    <p>Office of Admissions &bull; Academic Excellence &bull; Building Futures</p>
</div>
<div class="gold-bar"></div>
<div class="content">
    <div class="ref-date">
        <span class="ref">Ref: {{ $application->admission_number }}</span>
        <span class="ref">Date: {{ now()->format('d F Y') }}</span>
    </div>

    <div class="greeting">
        <p>Dear <strong>{{ $applicant->full_name }}</strong>,</p>
        <br>
        <p>We are pleased to inform you that following a review of your application, you have been <strong>ADMITTED</strong> to Mount International University for the <strong>{{ $programme->programme_name }}</strong> programme.</p>
    </div>

    <div class="highlight-box">
        <p>Admission Number:</p>
        <span class="admission-number">{{ $application->admission_number }}</span>
        @if($application->bursary)
            &nbsp;&nbsp;<span class="bursary-badge">BURSARY: {{ strtoupper($application->bursary->type) }}</span>
        @endif
    </div>

    <div class="section-title">STUDENT DETAILS</div>
    <table class="details-table">
        <tr><td>Full Name</td><td>{{ $applicant->full_name }}</td></tr>
        <tr><td>Email Address</td><td>{{ $applicant->email }}</td></tr>
        <tr><td>Phone</td><td>{{ $applicant->phone ?? 'N/A' }}</td></tr>
        <tr><td>Nationality</td><td>{{ $applicant->nationality ?? 'N/A' }}</td></tr>
        <tr><td>National ID</td><td>{{ $applicant->national_id ?? 'N/A' }}</td></tr>
    </table>

    <div class="section-title">PROGRAMME DETAILS</div>
    <table class="details-table">
        <tr><td>Programme</td><td>{{ $programme->programme_name }}</td></tr>
        <tr><td>Faculty</td><td>{{ $programme->faculty }}</td></tr>
        <tr><td>Level</td><td>{{ $programme->programme_level }}</td></tr>
        <tr><td>Duration</td><td>{{ $programme->duration_years }} Year(s)</td></tr>
        <tr><td>Study Session</td><td>{{ $programme->study_session }}</td></tr>
        <tr><td>Campus</td><td>{{ $programme->campus }}</td></tr>
        <tr><td>Intake</td><td>{{ $intake->name }}</td></tr>
        <tr><td>Semester Start</td><td>{{ $intake->semester_start_date->format('d F Y') }}</td></tr>
    </table>

    @if($payments && $payments->count())
    <div class="section-title">FEES SCHEDULE</div>
    <table class="details-table">
        <tr>
            <td><strong>Fee Item</strong></td>
            <td><strong>Amount (UGX)</strong></td>
            <td><strong>Frequency</strong></td>
        </tr>
        @foreach($payments as $payment)
        <tr>
            <td>{{ $payment->paymentItem->name ?? 'N/A' }}</td>
            <td>{{ number_format($payment->amount, 2) }}</td>
            <td>{{ $payment->paymentItem->frequency ?? '' }}</td>
        </tr>
        @endforeach
    </table>
    @endif

    @if($bursary)
    <div class="section-title">BURSARY INFORMATION</div>
    <table class="details-table">
        <tr><td>Bursary Type</td><td>{{ $bursary->type }}</td></tr>
        @if($bursary->percentage)<tr><td>Percentage</td><td>{{ $bursary->percentage }}%</td></tr>@endif
        @if($bursary->amount)<tr><td>Amount</td><td>UGX {{ number_format($bursary->amount, 2) }}</td></tr>@endif
        @if($bursary->notes)<tr><td>Notes</td><td>{{ $bursary->notes }}</td></tr>@endif
    </table>
    @endif

    <div class="signature-area">
        <div class="signature-line"></div>
        <div class="signature-label">Registrar, Admissions Office</div>
        <div class="signature-label">Mount International University</div>
    </div>
</div>
<div class="footer">
    <p>Mount International University &bull; This letter is computer-generated and does not require a physical signature.</p>
    <p>For queries, contact admissions@miu.ac.ug &bull; Tel: +256 XXX XXX XXX</p>
</div>
</body>
</html>
