@php
$loan->load(['customer', 'goldPacket', 'branch']);
$items = is_string($loan->goldPacket->description) ? json_decode($loan->goldPacket->description, true) : $loan->goldPacket->description;
$totalGross = $loan->goldPacket->gross_weight;
$totalNet = $loan->goldPacket->net_weight;
$totalValuation = $loan->goldPacket->valuation_amount;
$today = \Carbon\Carbon::today()->format('d-m-Y');
@endphp

<style>
    .promissory-wrapper { font-family:  'Arial', sans-serif; font-size: 7.5pt; color: #000;  margin-top: 50px; }
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .bold { font-weight: bold; }
    .uppercase { text-transform: uppercase; }
    .underline { text-decoration: underline; }
    
    .promissory-title { font-size: 11pt; font-weight: bold; text-align: center; margin-bottom: 10px; }
    
    .intro-text { line-height: 1.4; margin-bottom: 10px; text-align: justify; font-size: 7.5pt; }
    
    .top-meta-table { width: 100%; margin-bottom: 10px; }
    .meta-box { border: 1px solid grey; padding: 4px; width: 220px; font-size: 7.5pt; }
    
    .items-table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
    .items-table th, .items-table td { border: 1px solid grey; padding: 3px; font-size: 7pt; }
    .items-table th { background-color: #f2f2f2; font-weight: bold; text-align: center; }
    
    .sanction-amount-row { padding: 6px; border: 1px solid grey; font-weight: bold; background: #f9f9f9; margin-bottom: 10px; font-size: 8pt; }
    
    .signature-box-right { float: right; width: 300px; border: 1px solid grey; height: 45px; text-align: center; margin-bottom: 10px; position: relative; }
    .signature-label-right { position: absolute; bottom: 2px; width: 100%; font-weight: bold; font-size: 7pt; }

    .bottom-grids { margin-top: 5px; }
    .bank-details-col { width: 68%; float: left; }
    .payment-summary-col { width: 28%; float: right; border: 1px solid grey; margin-top: 10px; }
    
    .payment-summary-col table { width: 100%; border-collapse: collapse; }
    .payment-summary-col td { border-bottom: 1px solid grey; padding: px 6px; font-size: 7pt; }
    
    .verification-section { margin-top: 10px; border: 1px solid grey; font-size: 7pt; }
    .verification-section table td { padding: 2px 8px; border-bottom: 1px dotted #ccc; }
    
    .nominee-section { margin-top: 10px; border: 1px solid grey; padding: 8px; font-size: 7pt; }
    .nominee-row { margin-bottom: 4px; border-bottom: 1px dotted #999; }
    
    .sales-section { margin-top: 10px; border: 1px solid grey; padding: 4px; font-size: 7pt; }
    
    .footer-sig-row { margin-top: 15px; }
    .footer-sig-box { width: 45%; float: left; border: 1px solid grey; height: 45px; text-align: center; position: relative; }
    .footer-sig-box.right { float: right; }
    .footer-sig-label { position: absolute; bottom: 2px; width: 100%; font-weight: bold; font-size: 7pt; }
    
    .clearfix { clear: both; }
</style>

<div class="promissory-wrapper">
    <div class="promissory-title">Demand Promissory Note</div>

    <div class="intro-text">
        <span class="bold">On Demand I</span> <span class="underline">{{ strtoupper($loan->customer->name) }}</span>
        Promise to Pay Trusted Gold Key Finance, or Order at Its Office / Branch / Bhayander East the Sum Of Rupees
        <span class="bold">@numberToWords($loan->loan_amount) Only</span> (<span style="font-family: DejaVu Sans;">&#8377;</span> {{ number_format($loan->loan_amount, 2) }}/-)
        Together with Interest From the Date Hereof at the Rate <span class="bold">{{ number_format($loan->interest_rate, 2) }}%</span> Per Annum With Monthly / Quarterly / Annual Rest, Compounded In the Event of Value Received.
    </div>

    <table class="top-meta-table">
        <tr>
            <td width="50%">
                <div class="meta-box">
                    <span class="bold">Dated This :</span> {{ $loan->loan_date ? $loan->loan_date->format('d-m-Y') : now()->format('d-m-Y') }}
                </div>
                
            </td>
            <td width="50%" class="text-right" rowspan="2">
                <div class="meta-box" style="float: right; margin-bottom: 10px; padding: 20px; width:80px;">
                    <span class="bold text-center">Revenue Stamp</span>
                </div>
            </td>
        </tr>
        <tr>
            <td width="50%">
                <div class="meta-box">
                    <span class="bold">Loan Account No :</span> {{ $loan->loan_no }}
                </div>
            </td>
            
        </tr>
    </table>
    <div class="clearfix"></div>

    <table class="items-table">
        <thead>
            <tr>
                <th>SR NO</th>
                <th>ORNAMENT DETAILS</th>
                <th>NO OF ORNAMENTS</th>
                <th>GROSS WEIGHT</th>
                <th>STONE DEDUCTION</th>
                <th>IMPURITY</th>
                <th>NET WEIGHT</th>
                <th>CARRAT / PURITY</th>
                <th>RPG</th>
                <th>VALUATION AMOUNT</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ strtoupper($item['ornament']) }}</td>
                <td class="text-center">{{ $item['count'] }}</td>
                <td class="text-center">{{ number_format($item['gross_weight'], 3) }}</td>
                <td class="text-center">{{ number_format($item['stone_deduction'] ?? 0, 3) }}</td>
                <td class="text-center">{{ number_format($item['impurity'] ?? 0, 3) }}</td>
                <td class="text-center">{{ number_format($item['net_weight'], 3) }}</td>
                <td class="text-center">{{ $item['carat'] }}</td>
                <td class="text-center">{{ number_format($item['spg'] ?? 0) }}</td>
                <td class="text-right"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($item['valuation']) }}</td>
            </tr>
            @endforeach
            @php $emptyRows = max(0, 3 - count($items)); @endphp
            @for($i = 0; $i < $emptyRows; $i++)
            <tr>
                <td height="10"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
            </tr>
            @endfor
            <tr class="bold">
                <td colspan="2" class="text-center">TOTAL</td>
                <td class="text-center">{{ collect($items)->sum('count') }}</td>
                <td class="text-center">{{ number_format($loan->goldPacket->gross_weight, 3) }}</td>
                <td class="text-center">{{ number_format(collect($items)->sum('stone_deduction'), 3) }}</td>
                <td class="text-center">{{ number_format(collect($items)->sum('impurity'), 3) }}</td>
                <td class="text-center">{{ number_format($loan->goldPacket->net_weight, 3) }}</td>
                <td></td>
                <td></td>
                <td class="text-right"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($loan->goldPacket->valuation_amount) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="sanction-amount-row">
        TGK SANCTION AMOUNT : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="font-family: DejaVu Sans;">&#8377;</span> {{ number_format($loan->loan_amount, 2) }}
    </div>

    <div class="signature-box-right">
        <div class="signature-label-right">Borrower Signature</div>
    </div>
    <div class="clearfix"></div>

    <div class="bottom-grids">
        <div class="bank-details-col">
            <div class="bold mb-5">BORROWER BANK DETAILS :</div>
            <table class="items-table" style="margin-left: 0;">
                <tr><td width="30%" class="bold">NAME</td><td>{{ strtoupper($loan->customer->name) }}</td></tr>
                <tr><td class="bold">BANK A/C NO.</td><td>{{ $loan->customer->kyc_details['account_no'] }}</td></tr>
                <tr><td class="bold">IFSC</td><td>{{ $loan->customer->kyc_details['ifsc_code'] }}</td></tr>
                <tr><td class="bold">BANK NAME</td><td>{{ strtoupper($loan->customer->kyc_details['bank_name']) }}</td></tr>
                <tr><td class="bold">ADDRESS</td><td>{{ strtoupper($loan->customer->kyc_details['branch']) }}</td></tr>
            </table>
        </div>
        @php
            $pfAmount = $loan->pf_payment_status == '0' ? $loan->processing_fee : 0;
            $totalPayment = $loan->payment_bank + $loan->payment_cash + $loan->payment_others + $pfAmount;
        @endphp
        <div class="payment-summary-col">
            <table>
                <tr><td class="bold">BANK</td><td class="text-right bold"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($loan->payment_bank, 2) }}</td></tr>
                <tr><td class="bold">CASH</td><td class="text-right bold"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($loan->payment_cash, 2) }}</td></tr>
                <tr><td class="bold">OTHERS</td><td class="text-right bold"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($loan->payment_others, 2) }}</td></tr>
                <tr><td class="bold">PF</td><td class="text-right bold"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($pfAmount, 2) }}</td></tr>
                <tr class="bold" style="background: #f2f2f2;"><td>TOTAL</td><td class="text-right bold"><span style="font-family: DejaVu Sans;">&#8377;</span>{{ number_format($totalPayment, 2) }}</td></tr>
            </table>
        </div>
        <div class="clearfix"></div>
    </div>

    <div class="verification-section">
        <table width="100%" cellpadding="0" cellspacing="0">
            <tr><td width="50%">Gold Ownership Confirmed</td><td width="50%">YES</td></tr>
            <tr><td>Customer Spoke With</td><td>{{ strtoupper($loan->employee->name ?? '-') }}</td></tr>
            <tr><td>Employee Spoken to</td><td>{{ strtoupper($loan->customer->name ?? '-') }}</td></tr>
            <tr><td>Customer Mob Num Confirmed</td><td>YES</td></tr>
            <tr><td>TVR Details</td><td>{{ $loan->customer->mobile_number }}</td></tr>
            <tr><td>TVR Status</td><td>POSITIVE</td></tr>
        </table>
    </div>

    <div class="nominee-section">
        <div class="nominee-row"><span class="bold">Customer Nominee Name :</span> {{ strtoupper($loan->customer->kyc_details['nominee_name'] ?? '') }}</div>
        <div class="nominee-row"><span class="bold">Relationship With Customer :</span> {{ strtoupper($loan->customer->kyc_details['relationship_with_cust'] ?? '') }}</div>
        <table width="100%">
            <tr>
                <td width="50%" style="border:none; padding:0;"><span class="bold">Nominee Date of Birth :</span> {{ (!empty($loan->customer->kyc_details['nominee_dob']) && $loan->customer->kyc_details['nominee_dob'] !== '-') ? \Carbon\Carbon::parse($loan->customer->kyc_details['nominee_dob'])->format('d-m-Y') : '' }}</td>
                <td width="50%" style="border:none; padding:0;"><span class="bold">Nominee Mob Number :</span> {{ $loan->customer->kyc_details['nominee_mobile'] ?? '' }}</td>
            </tr>
        </table>
    </div>

    <div class="sales-section">
        <span class="bold">SALES PERSON NAME :</span> {{ strtoupper($loan->employee->name ?? '-') }} &nbsp;&nbsp;&nbsp;&nbsp; <span class="bold">EMPLOYEE CODE :</span> {{ strtoupper($loan->employee->emp_code ?? '-') }}
    </div>

    <div class="footer-sig-row">
        <div style="width: 45%; float: left;  height: 45px; text-align: left; position: relative;">
            <div ><b>Date : </b> {{ $loan->loan_date ? $loan->loan_date->format('d-m-Y') : now()->format('d-m-Y') }}</div>
        </div>
        <div class="footer-sig-box right">
            <div class="footer-sig-label">Borrower Signature</div>
        </div>
        <div class="clearfix"></div>
    </div>

    <div class="clearfix"></div>
</div>
<div class="footer">
        <div style="font-weight: bold;">TRUSTED GOLD KEY FINANCE</div>
        <div>For any Help Or Assistance Call Us On - 9619373802 / 9619373804 , Email Id :- info@tgkfinance.in</div>
    </div>