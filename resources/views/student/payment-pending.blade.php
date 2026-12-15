<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment successful - Frobel Education</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <style>
        body{font-family:Arial,sans-serif;background:#f5f7fb;color:#263247;margin:0;padding:35px 15px}
        .card{max-width:620px;margin:40px auto;background:#fff;padding:32px;border-radius:12px;box-shadow:0 8px 30px #172b4d14}
        h1{font-size:25px;margin-top:0;color:#203b69}.ref{font-weight:700;color:#e97816}
        p{line-height:1.65;color:#596579}
        .swal2-popup{font-family:Arial,sans-serif}
    </style>
</head>
<body>
<div class="card">
    <h1>Payment received</h1>
    @if ($booking->studentRequest && $booking->studentRequest->registration_reference)
    <p>Your registration reference is <span class="ref">{{ $booking->studentRequest->registration_reference }}</span>.</p>
    @endif
    <p>Your booking reference is <span class="ref">{{ $booking->booking_reference }}</span>.</p>
    <p>Stripe has returned you to Frobel Education. Your booking will show as <strong>PAID — AWAITING REVIEW</strong> only after our server verifies Stripe's signed payment notification.</p>
    <p>Payment received does not mean your exam entry is confirmed. The Exams Team will review your details, exam availability and any required components.</p>
</div>

<script>
    var registrationReference = @json(optional($booking->studentRequest)->registration_reference);
    var bookingReference      = @json($booking->booking_reference);

    document.addEventListener('DOMContentLoaded', function () {
        var refLines = '';
        if (registrationReference) {
            refLines += '<div style="font-size:12px;color:#8090a0;margin-top:12px;">Registration reference</div>' +
                '<div style="font-size:20px;font-weight:800;color:#F87A14;letter-spacing:1px;margin:2px 0 10px;">' + registrationReference + '</div>';
        }
        refLines += '<div style="font-size:12px;color:#8090a0;">Booking reference</div>' +
            '<div style="font-size:20px;font-weight:800;color:#F87A14;letter-spacing:1px;margin:2px 0;">' + bookingReference + '</div>';

        Swal.fire({
            icon: 'success',
            title: 'Payment successful',
            html: '<div style="font-size:14px;line-height:1.7;">' +
                  'Thank you! Your payment has been received and your registration has been saved.' +
                  refLines +
                  '<div style="font-size:12px;color:#8090a0;margin-top:14px;">' +
                  'Payment received does not mean your exam entry is confirmed. The Exams Team will review your details before confirming entry.</div>' +
                  '</div>',
            confirmButtonText: 'Done',
            confirmButtonColor: '#F87A14',
            allowOutsideClick: false,
            allowEscapeKey: false
        });
    });
</script>
</body>
</html>
