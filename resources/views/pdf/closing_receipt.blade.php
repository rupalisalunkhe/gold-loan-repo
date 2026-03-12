<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Closing Receipt</title>
    <style>
        @page { 
            margin: 15px 20px; 
            size: A4;
        }
        body { 
            font-family: Arial, sans-serif; 
            margin: 0;
            padding: 35px; 
            padding-bottom: 50px;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>

    {{-- Branch Copy - Page 1 --}}
    <div class="page-break">
        @php $copyType = 'BRANCH'; @endphp
        @include('pdf.closing_receipt_content')
    </div>
        
    {{-- Borrower Copy - Page 2 --}}
    <div>
        @php $copyType = 'BORROWER'; @endphp
        @include('pdf.closing_receipt_content')
    </div>

</body>
</html>
