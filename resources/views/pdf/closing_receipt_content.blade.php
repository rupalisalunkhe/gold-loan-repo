<style>
    .closing-wrapper { font-family: 'Arial', sans-serif; font-size: 8pt; color: #000; }
    .header { position: relative; text-align: center; margin-bottom: 8px; border-bottom: 1px solid grey; padding-bottom: 5px; }
    .company-name { font-size: 12pt; font-weight: bold; text-transform: uppercase; }
    .company-address { font-size: 6.5pt; margin-top: 2px; }
    .copy-label { position: absolute; top: -25; right: 0; font-weight: bold; text-transform: uppercase; font-size: 7pt; }
        
    .document-title { font-size: 9pt; font-weight: bold; margin: 8px 0; text-align: center; }
    
    .info-table { width: 100%; border-collapse: collapse; margin-bottom: 5px; }
    .info-table td { border: 1px solid grey; padding: 2px 4px; font-size: 7pt; }
    .info-label { background-color: #fff; font-weight: bold; text-transform: uppercase; }
    
    .main-section { width: 100%; margin-bottom: 5px; }
    .left-section { width: 68%; float: left; }
    .right-section { width: 30%; float: right; }
    
    .payment-table { width: 100%; border-collapse: collapse; }
    .payment-table td { border: 1px solid grey; padding: 2px 4px; font-size: 7pt; }
    .payment-header { background-color: #fff; font-weight: bold; text-align: center; text-transform: uppercase; }
    
    .photo-box { border: 1px solid grey; height: 100px; width: 100%; margin-bottom: 5px; text-align: center; overflow: hidden; position: relative; }
    .photo-box img { width: 100%; height: 100%; object-fit: cover; }
    .location-box { border: 1px solid grey; padding: 4px; font-size: 6pt; line-height: 1.2; }
    
    .note-text { font-size: 6.5pt; margin: 5px 0; line-height: 1.2; }
    
    .signature-section { margin: 25px 0; }
    .signature-table { width: 100%; border-collapse: collapse; }
    .signature-table td { border: 1px solid grey; padding: 40px 5px 3px 5px; text-align: center; font-size: 7pt; font-weight: bold; }
    
    .ornament-section { width: 100%; margin: 5px 0; }
    .gold-image-box { width: 28%; float: left; }
    .gold-image { border: 1px solid grey; height: 120px; width: 100%; text-align: center; overflow: hidden; position: relative; }
    .gold-image img { width: 100%; height: 100%; object-fit: cover; }
    .ornament-table-box { width: 70%; float: right; }
    
    .ornament-table { width: 100%; border-collapse: collapse; }
    .ornament-table th, .ornament-table td { border: 1px solid grey; padding: 2px 3px; font-size: 7pt; }
    .ornament-table th { background-color: #fff; font-weight: bold; text-align: center; }
    
    .acknowledgement { font-size: 6.5pt; margin: 5px 0; line-height: 1.3; }
    .acknowledgement-title { font-weight: bold; margin-bottom: 2px; }
    
    .final-signature { margin-top: 25px; }
    .final-signature-table { width: 100%; }
    .final-signature-table td { text-align:center; border: 1px solid grey; padding: 40px 5px 3px 5px; font-size: 7pt; font-weight: bold; }
    .date-box { border: 1px solid grey; padding: 2px 8px; display: inline-block; }
    
    .clearfix { clear: both; }
    .text-right { text-align: right; }
    .text-center { text-align: center; }
    .bold { font-weight: bold; }
    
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
    .footer-title { font-weight: bold; font-size: 8pt; }
    .footer-contact { font-size: 6.5pt; }
</style>

<div class="closing-wrapper">
    <div class="header">
        <div class="copy-label">{{ strtoupper($copyType ?? 'Branch') }}</div>
        <div class="company-name">TRUSTED GOLD KEY FINANCE</div>
        <div class="company-address">Shop No-10, Building No-2, Vidhata CHSL, Golden Nest, Phase 3, Mira Bhayandar Road, Bhayandar East - 401105.</div>
    </div>

    <div class="document-title">CLOSING RECEIPT (GOLD LOAN)</div>

    <table class="info-table">
        <tr>
            <td class="info-label" width="12%">BRANCH</td>
            <td class="info-label" width="15%">RECEIPT NUMBER</td>
            <td class="info-label" width="12%">LOAN NO</td>
            <td class="info-label" width="8%">DATE</td>
            <td class="info-label">CUSTOMER NAME</td>
        </tr>
        <tr>
            <td width="18%">{{ strtoupper($payment->loan->branch->name ?? 'BHAYANDER') }}</td>
            <td width="15%">{{ $payment->receipt_no }}</td>
            <td width="13%">{{ $payment->loan->loan_no }}</td>
            <td width="12%">{{ \Carbon\Carbon::parse($payment->payment_date)->format('d-m-Y') }}</td>
            <td class="bold">{{ strtoupper($payment->loan->customer->name) }}</td>
        </tr>
    </table>

    <table class="info-table" style="margin-top: -1px;">
         <tr>
            <td class="info-label" width="15%">SALES PERSON</td>
            <td class="bold">{{ strtoupper($payment->loan->employee->name ?? '-') }}</td>
        </tr>
    </table>

    <div class="main-section">
        <div class="left-section">
            <table class="payment-table">
                <tr>
                    <td colspan="2" class="payment-header">PAYMENT MODE</td>
                    <td colspan="2" class="payment-header">PAYMENT DETAILS</td>
                </tr>
                <tr>
                    <td width="25%">PAYMENT MODE</td>
                    <td width="25%" class="bold">{{ strtoupper($payment->payment_mode) }}</td>
                    <td width="25%">INTEREST AMOUNT</td>
                    <td width="25%" class="text-right"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->interest_amount, 2) }}</td>
                </tr>
                <tr>
                    <td>CASH</td>
                    <td><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->payment_cash ?? 0, 2) }}</td>
                    <td>PENALTY AMOUNT</td>
                    <td class="text-right"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->penalty_amount ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <td>BANK</td>
                    <td><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->payment_bank ?? 0, 2) }}</td>
                    <td>RENEWAL CHARGES</td>
                    <td class="text-right"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->renewal_amount ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <td>OTHERS</td>
                    <td><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->payment_others ?? 0, 2) }}</td>
                    <td>PRINCIPLE AMOUNT PAID</td>
                    <td class="text-right"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->principal_paid_amount, 2) }}</td>
                </tr>
                <tr>
                    <td>AC NAME</td>
                    <td colspan="1">{{ $payment->payment_bank > 0 ? strtoupper($payment->bank_name ?? '-') : 'CASH BOOK - MIRA BHAYANDER' }}</td>
                    <td>WAIVER</td>
                    <td class="text-right"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->waiver_amount, 2) }}</td>
                </tr>
                <tr>
                    <td colspan="2"  class="bold"></td>
                    <td class="bold">NET AMOUNT PAID</td>
                    <td class="text-right bold" ><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->net_amount_paid, 2) }}</td>
                </tr>
                 @if($payment->payment_bank > 0)
                <tr>
                    <td colspan="4" style="font-size: 6pt;">IF BANK PAYMENT - Provide UTR Number: {{ $payment->transaction_ref ?? '-' }} | UPI Transaction Id: -</td>
                </tr>
                @endif
                <tr>
                    <td colspan="4" style="font-size: 6.5pt; ">
                        TOTAL AMOUNT IN WORDS : @numberToWords($payment->net_amount_paid) only
                    </td>
                </tr>
               
            </table>
        </div>
        
        <div class="right-section">
            <div class="photo-box">
                @if($payment->customer_photo_at_closing)
                <img src="{{ public_path('storage/' . $payment->customer_photo_at_closing) }}">
                @elseif($payment->loan->customer->customer_photo_path)
                <img src="{{ public_path('storage/' . $payment->loan->customer->customer_photo_path) }}">
                @else
                <div style="padding-top: 40px; font-size: 7pt; color: #666;">CUSTOMER PHOTO</div>
                @endif
            </div>
            <div class="location-box">
                LOCATION :- OFFICE NO-10, BUILDING NO-2, VIDHATA CHSL, OLD GOLDEN NEST, PHASE - 3, MIRA BHAYANDAR EAST THANE - 401105.
            </div>
        </div>
        <div class="clearfix"></div>
    </div>

    <div class="note-text">
        Note- Dear Sir/Madam, you had paid Interest for {{ $payment->days_paid }} days out of {{ $payment->total_days_due }} day. You are Supposed to make the payment of balance days i.e. 0 days to avoid the Penal Interest. Remaining Balance Principle Is <span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($payment->remaining_principal, 2) }} ( ZERO RUPEES ONLY )
    </div>

    <div class="signature-section">
        <table class="signature-table">
            <tr>
                <td width="50%">BORROWER SIGNATURE</td>
                <td width="50%">CASHIER / BRANCH STAMP AND SIGNATURE</td>
            </tr>
        </table>
    </div>
    <div class="clearfix"></div>
    <div class="ornament-section">
        <div class="gold-image-box">
            <div class="gold-image">
                @if($payment->gold_photo_at_closing)
                <img src="{{ public_path('storage/' . $payment->gold_photo_at_closing) }}">
                @elseif($payment->loan->goldPacket && $payment->loan->goldPacket->photos->first())
                <img src="{{ public_path('storage/' . $payment->loan->goldPacket->photos->first()->file_path) }}">
                @else
                <div style="padding-top: 50px; font-size: 7pt; color: #666;">GOLD IMAGE</div>
                @endif
            </div>
        </div>
        
        <div class="ornament-table-box">
            <table class="ornament-table">
                <thead>
                    <tr>
                        <th width="8%">SR NO</th>
                        <th width="40%">ORNAMENT DETAILS</th>
                        <th width="20%">ORNAMENT TYPE</th>
                        <th width="12%">QUANTITY</th>
                        <th width="20%">GROSS WEIGHT (IN GRAMS)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ strtoupper($item['ornament'] ?? 'STUDS') }}</td>
                        <td class="text-center">SOLID</td>
                        <td class="text-center">{{ $item['count'] ?? 1 }}</td>
                        <td class="text-right">{{ number_format($item['gross_weight'] ?? 0, 3) }}</td>
                    </tr>
                    @endforeach
                    @if(count($items) < 3)
                        @for($i = count($items); $i < 3; $i++)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                        </tr>
                        @endfor
                    @endif
                    <tr style="font-weight: bold;">
                        <td colspan="3" class="text-center">TOTAL</td>
                        <td class="text-center">{{ collect($items)->sum('count') }}</td>
                        <td class="text-right">{{ number_format(collect($items)->sum('gross_weight'), 3) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="clearfix"></div>
    </div>

    <div class="acknowledgement">
        <div style="margin: 25px 0;">1. This Release Receipt is Subjected to the terms and condition contained in the Application Form.</div>
        <div class="acknowledgement-title">ACKNOWLEDGEMENT BY CUSTOMER :-</div>
        <div>1. I hereby acknowledge having received the Above Pledge Ornament in Good Condition as Pledge by Me duly handing over the pledge receipt.</div>
        <div>2. There is no Further Claim from my end towards the ornaments pledge.</div>
    </div>

    <div class="final-signature">
        <table class="final-signature-table">
            <tr>
                <td width="50%">BORROWER SIGNATURE</td>
                <td width="50%" class="text-right">
                    <div>DATE : {{ \Carbon\Carbon::parse($payment->payment_date)->format('d-m-Y') }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <div class="footer-title">TRUSTED GOLD KEY FINANCE</div>
        <div class="footer-contact">For any Help Or Assistance Call Us On - 9619373802 / 9619373804 , Email Id :- info@tgkfinance.in</div>
    </div>
</div>
