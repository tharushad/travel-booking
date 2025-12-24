<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Service Voucher</title>
    <style>
        body { font-family: sans-serif; }
        .header { text-align: center; margin-bottom: 40px; border-bottom: 2px solid #333; padding-bottom: 20px; }
        .title { font-size: 24px; font-weight: bold; text-transform: uppercase; }
        .content { margin-bottom: 30px; }
        .row { margin-bottom: 15px; }
        .label { font-weight: bold; width: 150px; display: inline-block; }
        .details-box { border: 1px solid #ddd; padding: 15px; background-color: #f9f9f9; }
        .footer { margin-top: 50px; text-align: center; font-size: 12px; color: #666; }
    </style>
</head>
<body>

    <div class="header">
        <div class="title">Service Voucher</div>
        <div>{{ strtoupper($voucher->service_type) }} CONFIRMATION</div>
    </div>

    <div class="content">
        <div class="row">
            <span class="label">To:</span> {{ $voucher->provider_name }}
        </div>
        <div class="row">
            <span class="label">Guest Name:</span> {{ $voucher->booking->quotation->customer_name }}
        </div>
        <div class="row">
            <span class="label">Tour Number:</span> {{ $voucher->booking->tour_number }}
        </div>
        <div class="row">
            <span class="label">Date:</span> {{ $voucher->created_at->format('d M Y') }}
        </div>
    </div>

    <h3>Service Details</h3>
    <div class="details-box">
        {!! $voucher->details !!}
    </div>

    <div class="footer">
        Please provide the services as mentioned above. Invoice to be sent to our office.
        <br>
        <strong>Travel Booking System</strong>
    </div>

</body>
</html>

