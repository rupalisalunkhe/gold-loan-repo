<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Gold Loan Receipt - {{ $loan->loan_no }}</title>
    <link rel="icon" href="{{ asset('images/favicon1.png') }}" type="image/x-icon">
    <style>
        @page {
            margin: 10px;
        }
        body { margin: 0; padding: 0; }
        /* wrapper padding-bottom should match or exceed footer height to avoid overlap */
        .wrapper { padding: 35px; padding-bottom: 50px; }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            border-top: 1px solid #000;
            padding-top: 10px;
            padding-bottom: 10px;
            font-size: 8pt;
            /* font-family: 'DejaVu Sans', Arial, sans-serif; */
            font-family: Arial, sans-serif;
            background: white;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        @include('pdf.receipt_content')
    </div>

    <!-- This div is now fixed to the physical bottom of the page -->
    <!-- <div class="footer">
        <div style="font-weight: bold;">TRUSTED GOLD KEY FINANCE</div>
        <div>For any Help Or Assistance Call Us On - 9619373802 / 9619373804 , Email Id :- info@tgkfinance.in</div>
    </div> -->
</body>
</html>