<!DOCTYPE html>
<html>

<head>
    <title>Event Registration</title>
</head>

<body style="font-family: Arial; line-height: 1.6;">

    <h2>Event Registration Confirmation</h2>

    <p>Dear {{ $registration->student->name }},</p>

    <p>
        We are pleased to inform you that your registration has been successfully confirmed.
    </p>

    <h4>Registration Details:</h4>

    <p><strong>Registration ID:</strong> {{ $registration->reg_id }}</p>
    <p><strong>Event Name:</strong> {{ $registration->event->title }}</p>
    <p><strong>Date and Time:</strong>
        {{ \Carbon\Carbon::parse($registration->event->start_datetime)->format('d M Y, h:i A') }}
    </p>
    <p><strong>Venue:</strong> {{ $registration->event->venue }}</p>

    <p>
        Please present the following QR code at the entrance of the event for verification:
    </p>
            <!-- QR CODE -->
    <img src="{!! $qrCode !!}" alt="QR Code" width="150">

    <p>
        Kindly carry this confirmation email (digital or printed) for smooth entry.
    </p>

    <p>
        Thank you for your participation. We look forward to seeing you!
    </p>

    <br>

    <p>Warm regards,</p>
    <p><strong>Event Management Team</strong></p>
    <p>Evently</p>

</body>

</html>