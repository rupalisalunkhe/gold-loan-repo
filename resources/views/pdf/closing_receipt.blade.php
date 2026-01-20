<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Closing Receipt</title>
    <style>
        @page { margin: 10px; }
        body { font-family: sans-serif; font-size: 9px; }
        .header { text-align: center; margin-bottom: 5px; }
        .header h2 { margin: 0; font-size: 14px; font-weight: bold; }
        .header p { margin: 1px 0; font-size: 8px; }
        .title-box { border-bottom: 1px solid black; margin-bottom: 5px; text-align: center; font-weight: bold; padding: 2px; font-size: 10px; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 5px; }
        th, td { border: 1px solid black; padding: 2px; text-align: left; vertical-align: middle; }
        .no-border { border: none; }
        
        .section-header { background-color: #f0f0f0; font-weight: bold; text-align: center; }
        
        .details-box { display: flex; width: 100%; }
        .left-panel { width: 65%; float: left; }
        .right-panel { width: 34%; float: right; height: 100px; border: 1px solid black; text-align: center; vertical-align: middle; }
        
        .clearfix::after { content: ""; clear: both; display: table; }

        .footer-sign { margin-top: 10px; }
        .footer-sign table { border: none; }
        .footer-sign td { border: none; text-align: center; vertical-align: bottom; height: 30px; }
        .signature-line { border-top: 1px solid black; width: 80%; margin: 0 auto; display: block; }
        
        .note { font-size: 8px; margin-top: 2px; margin-bottom: 5px; font-style: italic; }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            border-top: 1px solid #000;
            padding-top: 5px;
            padding-bottom: 5px;
            font-size: 8pt;
            font-family: Arial, sans-serif;
            background: white;
        }
    </style>
</head>
<body>

    <div style="position: relative;">
        <div style="position: absolute; top: -10px; right: 0; font-size: 10px; font-weight: bold;">BRANCH COPY</div>
        @include('pdf.closing_receipt_content')
    </div>

    <div style="border-bottom: 1px dashed black; margin: 15px 0;"></div>

    <div style="position: relative;">
        <div style="position: absolute; top: -10px; right: 0; font-size: 10px; font-weight: bold;">BORROWER COPY</div>
        @include('pdf.closing_receipt_content')
    </div>
    
    <!-- <div class="footer">
        <div style="font-weight: bold;">TRUSTED GOLD KEY FINANCE</div>
        <div>For any Help Or Assistance Call Us On - 9619373802 / 9619373804 , Email Id :- info@tgkfinance.in</div>
    </div> -->

</body>
</html>
