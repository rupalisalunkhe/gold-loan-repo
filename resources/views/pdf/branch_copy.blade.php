<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Branch Copy - {{ $loan->application_no }}</title>
    <link rel="icon" href="https://tgkfinance.com/gold-loan/public/images/favicon1.png" type="image/x-icon">
    <style>
        @page {
            margin: 10px;
        }
        .page-break { page-break-after: always; }
        body { margin: 0; padding: 0; }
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
        <!-- PART 1: GOLD LOAN RECEIPT -->
        @include('pdf.receipt_content', ['copyType' => 'Branch'])
        
        <div class="page-break" style="page-break-after: always;"></div>

        <!-- PART 2: PROMISSORY NOTE -->
        @include('pdf.promissory_content')

        <div class="page-break" style="page-break-after: always;"></div>

        <!-- PART 3: LOAN AGREEMENT -->
        @include('pdf.agreement_content')
    </div>

    
</body>
</html>
