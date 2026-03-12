@php
    $loan = $payment->loan;
    $customer = $loan->customer;
    $today = $payment->payment_date->format('d-m-Y');
@endphp

<style>
    .interest-receipt-wrapper { font-family: 'Arial', sans-serif; font-size: 8pt; color: #000; }
    .header { text-align: center; margin-bottom: 5px; }
    .company-name { font-size: 14pt; font-weight: bold; }
    .company-address { font-size: 7.5pt; margin-top: 2px; }
    .document-title { font-size: 11pt; font-weight: bold; margin-top: 8px; margin-bottom: 10px; border-bottom: 1px solid #000; display: inline-block; }
    
    .top-info-table { width: 100%; border-collapse: collapse; margin-bottom: -1px; }
    .top-info-table td { border: 1px solid grey; padding: 4px; }
    .label-cell { background-color: #f2f2f2; font-weight: bold; width: 15%; }
    .value-cell { width: 35%; }
    
    .main-grid { width: 100%; border-collapse: collapse; margin-top: 10px; }
    .main-grid td { border: 1px solid grey; padding: 5px; vertical-align: top; }
    
    .payment-mode-section { width: 40%; }
    .payment-details-section { width: 60%; }
    
    .details-table { width: 100%; border-collapse: collapse; }
    .details-table td { border: 1px solid grey; padding: 4px; font-size: 6.5pt; }
    .details-label { background-color: #f2f2f2; width: 60%; font-weight: bold; }
    .details-value { text-align: right; width: 40%; }
    
    .amount-words { margin-top: 0px;  padding: 4px; font-weight: bold; text-transform: uppercase; }
    
    .note-section { margin-top: 5px; font-size: 6.5pt; text-align: justify; line-height: 1.4; }
    
    .signature-row { margin-top: 10px; }
    .sig-box { border: 1px solid grey; height: 55px; position: relative; width: 30%; float: left; margin-right: 1%; }
    .sig-box1 { border: 1px solid grey; height: 55px; position: relative; width: 40%; float: left; margin-right: 1%; }
    .sig-label { position: absolute; bottom: 5px; width: 100%; text-align: center; font-weight: bold; font-size: 7pt; }
    
    .clearfix { clear: both; }
    .bold { font-weight: bold; }
    .text-center { text-align: center; }
    .text-right { text-align: right; }
</style>

<div class="interest-receipt-wrapper">
    <div class="header">
        <div class="company-name">TRUSTED GOLD KEY FINANCE</div>
        <div class="company-address">Shop No-10, Building No-2, Vidhata CHSL, Golden Nest, Phase 3, Mira Bhayandar Road, Bhayander East - 401105</div>
        <div class="document-title">INTEREST RECEIPT (GOLD LOAN)</div>
    </div>

    <table class="top-info-table">
        <tr>
            <td class="label-cell" style="width:10%">BRANCH</td>
            <td class="value-cell" style="width:20%">{{ strtoupper($loan->branch->name ?? '') }}</td>
            <td class="label-cell" style="width:20%">DATE</td>
            <td class="value-cell" style="width:20%">{{ $today }}</td>
            <td class="label-cell" style="width:20%">LOAN NO</td>
            <td class="value-cell" style="width:20%">{{ $loan->loan_no }}</td>
        </tr>
        <tr>
            <td class="label-cell">RECEIPT NO</td>
            <td class="value-cell">{{ $payment->receipt_no }}</td>
            <td class="label-cell">CUSTOMER NAME</td>
            <td colspan="3" class="value-cell bold">{{ strtoupper($customer->name) }}</td>
        </tr>
        </tr>
        <!-- <tr>
            <td class="label-cell">SALES PERSON</td>
            <td colspan="5" class="value-cell">{{ strtoupper($loan->employee->name ?? '-') }}</td>
        </tr> -->
    </table>

    <table class="main-grid">
        <tr>
            <td class="payment-mode-section">
                <div class="bold text-center" style="background:#f2f2f2; padding:3px; border-bottom: 1px solid grey; margin: -5px -5px 5px -5px;">PAYMENT MODE</div>
                <table width="100%" cellpadding="5">
                    <tr><td style="border:none;" class="bold" width="40%">PAYMENT MODE</td><td style="border:none;" class="text-right bold">{{ strtoupper($payment->payment_mode) }}</td></tr>
                    @if($payment->payment_mode !== 'Cash')
                        <tr><td style="border:none;" width="40%">A/C NAME</td><td style="border:none;" class="text-right">{{ strtoupper($payment->bank_name ?? 'N/A') }}</td></tr>
                    @endif
                    <tr><td colspan="2" style="border-top:1px solid grey; border-bottom:none; border-left:none; border-right:none;"></td></tr>
                    <tr><td style="border:none;">CASH</td><td style="border:none;" class="text-right"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->payment_mode == 'Cash' ? $payment->net_amount_paid : 0, 2) }}</td></tr>
                    <tr><td style="border:none;">BANK</td><td style="border:none;" class="text-right"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->payment_mode != 'Cash' ? $payment->net_amount_paid : 0, 2) }}</td></tr>
                </table>
            </td>
            <td class="payment-details-section" style="padding:0;">
                <div class="bold text-center" style="background:#f2f2f2; padding:3px; border-bottom: 1px solid grey;">INTEREST PAYMENT DETAILS</div>
                <table class="details-table">
                    <tr><td class="details-label">INTEREST AMOUNT</td><td class="details-value"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->interest_amount, 2) }}</td></tr>
                    <tr><td class="details-label">PRE CLOSING AMOUNT</td><td class="details-value"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->pre_closing_amount, 2) }}</td></tr>
                    <tr><td class="details-label">PRINCIPLE PAID AMOUNT</td><td class="details-value"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->principal_paid_amount, 2) }}</td></tr>
                    <tr><td class="details-label">RENEWAL AMOUNT</td><td class="details-value"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->renewal_amount, 2) }}</td></tr>
                    <tr class="bold"><td class="details-label" style="background:#e9e9e9;">TOTAL AMOUNT PAID</td><td class="details-value"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->total_amount_paid, 2) }}</td></tr>
                    <tr><td class="details-label">WAIVER</td><td class="details-value"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->waiver_amount, 2) }}</td></tr>
                    <tr class="bold"><td class="details-label" style="background:#e9e9e9;">NET AMOUNT PAID</td><td class="details-value"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->net_amount_paid, 2) }}</td></tr>
                    <tr><td class="details-label">PENDING INTEREST AMT</td><td class="details-value"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->pending_interest_amount, 2) }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="amount-words">
        Amount in words:  @numberToWords($payment->net_amount_paid)
    </div>
    @if($payment->payment_mode !== 'Cash')
    <table width="100%" style="border-collapse: collapse; margin-top: -1px;">
        <tr>
            <td style="border: 1px solid grey; padding: 5px; width: 40%;" class="bold">
                    IF BANK PAYMENT - Provide UTR Number
            </td>
            <td style="border: 1px solid grey; padding: 5px;" class="bold">
                    UPI TRANSACTION ID / UTR: {{ $payment->transaction_ref }}
            </td>
        </tr>
    </table>
    @endif

    @php
        $totalDaysPaidBefore = $payment->loan->interestPayments()
            ->where('id', '<', $payment->id)
            ->sum('days_paid');
        
        $pendingDueDaysAtPayment = max($payment->total_days_due - $totalDaysPaidBefore, 0);
        $balancePendingDays = max($pendingDueDaysAtPayment - $payment->days_paid, 0);
    @endphp

    <div class="note-section">
        Note:- Dear Sir/Madam, you have paid Interest for <span class="bold">{{ $payment->days_paid }}</span> days out of <span class="bold">{{ $pendingDueDaysAtPayment }}</span> pending due days. 
        @if($balancePendingDays > 0)
            You are Supposed to make the payment of balance days i.e. <span class="bold">{{ $balancePendingDays }}</span> days to avoid penal interest.
        @endif
        Remaining Balance Principle Is <span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->remaining_principal, 0) }}/- (<span class="bold">@numberToWords($payment->remaining_principal) RUPEES ONLY</span>).
    </div>

    <div class="signature-row" style="margin-top: 10px;">
        <div class="sig-box1" style="border:none; width: 40%; font-size: 7.5pt; line-height: 1.2;">
            I Mr/Mrs <span class="bold">{{ strtoupper($customer->name) }}</span> the Customer and the Depositor for and on behalf of the Customer have read and Understand the terms and condition overleaf and accept them as binding on the customer.
        </div>
        <div class="sig-box" style="margin-right:0; width: 30%;">
            <div class="sig-label">BORROWER SIGNATURE</div>
        </div>
        <div class="sig-box" style="margin-right:0; width: 30%;">
            <!-- <div style="position: absolute; top: 10px; right: 10px; width: 60px; height: 60px; border: 1px dashed #ccc; border-radius: 50%; opacity: 0.3; text-align: center; line-height: 60px; font-size: 6pt;">STAMP</div> -->
            <div class="sig-label">CASHIER / BRANCH STAMP & SIGNATURE</div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>
