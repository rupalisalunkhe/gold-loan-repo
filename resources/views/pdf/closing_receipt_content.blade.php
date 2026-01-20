<div class="header">
    <h2>TRUSTED GOLD KEY FINANCE</h2>
    <p>Shop No-10, Building No-2, Vidhata CHSL, Golden Nest, Phase 3, Mira Bhayandar Road, Bhayandar East - 401105.</p>
</div>

<div class="title-box">
    CLOSING RECEIPT (GOLD LOAN)
</div>

<table>
    <tr>
        <th width="10%" style="background-color: #f0f0f0;">BRANCH</th>
        <td width="20%">{{ strtoupper($payment->loan->branch->name ?? 'BHAYANDER') }}</td>
        <th width="20%" style="background-color: #f0f0f0;">RECEIPT NO</th>
        <td width="20%">{{ $payment->receipt_no }}</td>
        <th width="20%" style="background-color: #f0f0f0;">LOAN NO</th>
        <td width="10%">{{ $payment->loan->loan_no }}</td>
        <th width="10%" style="background-color: #f0f0f0;">DATE</th>
        <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d-m-Y') }}</td>
    </tr>
    <tr>
            <td colspan="4" style="background-color: #f0f0f0; text-align: right; font-weight: bold;">CUSTOMER NAME:</td>
            <td colspan="4" style="font-weight: bold;">{{ strtoupper($payment->loan->customer->name) }}</td>
    </tr>
</table>

<div class="clearfix" style="margin-bottom: 5px;">
    <div style="width: 65%; float: left;">
        <table style="width: 100%; margin-bottom: 0;">
            <tr>
                <td colspan="2" class="section-header">PAYMENT MODE Details</td>
                <td colspan="2" class="section-header">PAYMENT DETAILS</td>
            </tr>
            <tr>
                <td width="25%">PAYMENT MODE</td>
                <td width="25%" style="font-weight: bold;">{{ strtoupper($payment->payment_mode) }}</td>
                <td width="25%">INTEREST AMOUNT</td>
                <td width="25%" style="text-align: right;"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->interest_amount, 2) }}</td>
            </tr>
            <tr>
                <td>BANK NAME</td>
                <td>{{ strtoupper($payment->bank_name ?? '-') }}</td>
                <td>PENALTY AMOUNT</td>
                <td style="text-align: right;"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->penalty_amount, 2) }}</td>
            </tr>
            <tr>
                <td>CASH</td>
                <td><span style="font-family: DejaVu Sans;">&#8377;</span>{{ $payment->payment_mode == 'Cash' ? number_format($payment->total_amount_paid, 2) : '0.00' }}</td>
                <td>RENEWAL CHARGES</td>
                <td style="text-align: right;"><span style="font-family: DejaVu Sans;">&#8377;</span>0.00</td>
            </tr>
            <tr>
                <td>BANK</td>
                <td><span style="font-family: DejaVu Sans;">&#8377;</span>{{ $payment->payment_mode == 'Bank' ? number_format($payment->total_amount_paid, 2) : '0.00' }}</td>
                <td>PRINCIPLE AMOUNT PAID</td>
                <td style="text-align: right;"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->principal_paid_amount, 2) }}</td>
            </tr>
            <tr>
                <td>RENEWAL AMOUNT</td>
                <td><span style="font-family: DejaVu Sans;">&#8377;</span>0.00</td> <!-- Static for now unless tracked separately -->
                <td>WAIVER</td>
                <td style="text-align: right;"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->waiver_amount, 2) }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold;">TOTAL AMT IN WORDS</td>
                <td colspan="3" style="font-style: italic;"> @numberToWords($payment->total_amount_paid) ONLY</td>
            </tr>
            <tr>
                <td colspan="2" style="font-weight: bold; text-align: right;">NET AMOUNT PAID</td>
                <td colspan="2" style="font-weight: bold; text-align: right;"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->total_amount_paid, 2) }}</td>
            </tr>
            @if($payment->payment_mode !== 'Cash')
            <tr>
                <td colspan="4">IF BANK PAYMENT - Provide UTR Number: {{ $payment->transaction_ref }} | UPI Transaction Id: -</td>
            </tr>
            @endif
        </table>
    </div>
    
    <div style="width: 33%; float: right;">
        <!-- Customer Photo Placeholder -->
        <div style="border: 1px solid black; height: 100px; margin-bottom: 5px; text-align: center;">
                <br><br>CUSTOMER PHOTO
        </div>
        <div style="border: 1px solid black; padding: 2px; font-size: 8px;">
            LOCATION :- OFFICE NO-10, BUILDING NO-2, VIDDHATA CHSL, OLD GOLDEN NEST PHASE - 3, BHAYANDER EAST THANE - 401105.
        </div>
    </div>
</div>

<div class="note">
    Note- Dear Sir/Madam, you had paid Interest for {{ $payment->days_paid }} days out of {{ $payment->total_days_due }} day. You are Supposed to make the payment of balance days i.e. 0 days to avoid the Penal Interest. Remaining Balance Principle Is <span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->remaining_principal, 2) }} ( ZERO RUPEES ONLY )
</div>

<div class="footer-sign">
    <table style="width: 100%;">
        <tr>
            <td width="30%">
                 I Mr/Mrs <strong>{{ strtoupper($payment->loan->customer->name) }}</strong> the Customer and the Depositor for and on behalf of the Customer have read and Understand the terms and condition overleaf and accept them as binding on the customer.
            </td>
            <td width="30%">
                <br><br><br>
                <div style="border-top: 1px solid black; width: 80%; margin: 0 auto;">BORROWER SIGNATURE</div>
            </td>
            <td width="30%">
                <br><br><br>
                <div style="border-top: 1px solid black; width: 80%; margin: 0 auto;">CASHIER / BRANCH STAMP AND SIGNATURE</div>
            </td>
        </tr>
    </table>
</div>

<table style="width: 100%; border: 1px solid black; margin-top: 5px;">
    <tr class="section-header">
        <th width="10%">SR NO</th>
        <th width="40%">ORNAMENT DETAILS</th>
        <th width="20%">ORNAMENT TYPE</th>
        <th width="10%">QUANTITY</th>
        <th width="20%">GROSS WEIGHT (IN GRAMS)</th>
    </tr>
    @foreach($items as $index => $item)
    <tr>
        <td style="text-align: center;">{{ $index + 1 }}</td>
        <td>{{ $item['ornament'] ?? '-' }}</td>
        <td style="text-align: center;">SOLID</td> <!-- Static or Dynamic ?? -->
        <td style="text-align: center;">{{ $item['count'] ?? 1 }}</td>
        <td style="text-align: right;">{{ $item['gross_weight'] ?? '-' }}</td>
    </tr>
    @endforeach
</table>

<div style="font-size: 8px; margin-top: 5px;">
    1. This Release Receipt is Subjected to the terms and condition contained in the Application Form.
    <br>
    ACKNOWLEDGEMENT BY CUSTOMER :- <br>
    1. I hereby acknowledge having received the Above Pledge Ornament in Good Condition as Pledge by Me duly handing over the pledge receipt.
    <br>
    2. There is no Further Claim from my end towards the ornaments pledge.
</div>

<div class="footer-sign" style="margin-top: 5px;">
    <table style="width: 100%;">
        <tr>
            <td width="50%">
                <br><br>
                <div style="border-top: 1px solid black; width: 60%;">BORROWER SIGNATURE</div>
            </td>
            <td width="50%" style="text-align: right; padding-right: 50px;">
                    <div style="border: 1px solid black; width: 120px; float: right; padding: 2px;">
                    DATE &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; {{ date('d-m-Y') }}
                </div>
            </td>
        </tr>
    </table>
</div>
