<style>
    .receipt-wrapper { font-family: 'Arial', sans-serif; font-size: 7.5pt; color: #000; }
    .header { position: relative; text-align: center; margin-bottom: 20px; }
    .company-name { font-size: 14pt; font-weight: bold; text-transform: uppercase; }
    .document-title { font-size: 11pt; font-weight: bold; margin-top: 2px; border-bottom: 1px solid grey; display: inline-block; padding-bottom: 1px; }
    .copy-label { position: absolute; top: 0; right: 0; font-weight: bold; text-transform: uppercase; font-size: 7pt; }
    
    .sanction-text { font-size: 6.8pt; margin: 3px 10px; line-height: 1.05; }
    
    .receipt-table { width: 100%; border-collapse: collapse; margin-bottom: 3px; }
    .receipt-table td { border: 1px solid grey; padding: 2px 3px; }
    .receipt-label { background-color: #f2f2f2; width: 45%; font-weight: bold; text-transform: uppercase; font-size: 6.5pt; }
    .receipt-value { width: 55%; font-size: 6.5pt; }
    
    .charges-header { background-color: #e6e6e6; font-weight: bold; text-align: center; text-transform: uppercase; border: 1px solid grey; padding: 1px; font-size: 6.5pt; margin-top: 15px; }
    
    .jewellery-table { width: 100%; border-collapse: collapse; margin-top: 5px; }
    .jewellery-table th, .jewellery-table td { border: 1px solid grey; padding: 1.5px; font-size: 6.5pt; }
    .jewellery-table th { background-color: #f2f2f2; font-weight: bold; text-align: center; }
    
    @if(strtoupper($copyType) == 'BORROWER')
    .photos-container { position: absolute; right: 50px; top: 120px; bottom: 10px; width: 100px; }
    @else
    .photos-container { position: absolute; right: 50px; top: 120px; bottom: 10px; width: 100px; }
    @endif

    .photo-frame { width: 100px; height: 80px; border: 1px solid grey; margin-bottom: 3px; text-align: center; position: relative; overflow: hidden; padding: 0;}
    .photo-frame img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .photo-title { position: absolute; top: 0; left: 0; font-size: 5pt; background: rgba(255,255,255,0.7); padding: 1px 3px; font-weight: bold; z-index: 10; }

    .bank-penalty-box { margin-top: 2px; }
    .bank-sub { width: 62%; float: left; }
    .penalty-sub { width: 36%; float: right; }
    
    .notes-box { font-size: 6pt; line-height: 1.0; margin-top: 3px; margin-bottom: 10px;}
    .notes-col { width: 49%; float: left; }
    .notes-col.right { float: right; }
    
    .notes-title, .declaration-title { font-weight: bold; margin-bottom: 10px; margin-top: 10px; text-decoration: underline; font-size: 7pt; }
    .notes-list { margin: 0 0 0 10px; padding: 0; }
    .notes-list li { margin-bottom: 0px; font-size: 7pt;}
    
    .signature-box { margin-top: 3px; border: 1px solid lightgrey; padding-top: 35px; font-size: 6.5pt; }
    .signature-box td { text-align: center; font-weight: bold; padding: 1px 0; }

    .release-confirmation { margin-top: 3px; border: 1px solid lightgrey; padding: 5px; font-size: 6.5t; }
    .italic-note { text-align: center; font-style: italic; margin-bottom: 1px; font-size: 6pt; }
    .confirm-text { text-align: center; font-weight: bold; margin-bottom: 3px; font-size: 6.5pt; }

    .line { border-top: 1px solid lightgrey; margin: 4px 0 1px; }
    .text-center { text-align: center; }
    .bold { font-weight: bold; }
    .clearfix { clear: both; }
</style>

<div class="receipt-wrapper">
    <div class="header">
        <div class="copy-label">{{ strtoupper($copyType ?? 'Borrower') }} COPY</div>
        <div class="company-name">TRUSTED GOLD KEY FINANCE</div>
        <div class="document-title">GOLD LOAN RECEIPT</div>
    </div>

    <div class="sanction-text">
        This is in Reference to your Gold Loan Application. In this regards, we are pleased to Sanction the Loan Amount as per the details & on the Terms & Condition on Mentioned Overleaf.
    </div>

    <div style="width: 78%;">
        <table class="receipt-table">
            <tr><td class="receipt-label">LOAN DATE</td><td class="receipt-value">{{ $loan->loan_date ? $loan->loan_date->format('d-m-Y') : now()->format('d-m-Y') }}</td></tr>
            <tr><td class="receipt-label">BORROWER NAME</td><td class="receipt-value">{{ strtoupper($loan->customer->name) }}</td></tr>
            <tr><td class="receipt-label">GOLD LOAN NO.</td><td class="receipt-value">{{ $loan->loan_no }}</td></tr>
            <tr><td class="receipt-label">CUSTOMER KYC NO.</td><td class="receipt-value">{{ $loan->customer->kyc_id }}</td></tr>
            <tr><td class="receipt-label">BORROWER TYPE</td><td class="receipt-value">{{ strtoupper($loan->borrower_type) }}</td></tr>
            <tr><td class="receipt-label">PRODUCT</td><td class="receipt-value">GOLD LOAN / SECURED LOAN</td></tr>
            <tr><td class="receipt-label">LOAN AMOUNT</td><td class="receipt-value">{{ number_format($loan->loan_amount, 2) }}</td></tr>
            <tr><td class="receipt-label">PROCESSING FEE </td><td class="receipt-value">{{ number_format($loan->processing_fee, 2) }}</td></tr>
            <tr><td class="receipt-label">NET PAYOUT AMOUNT</td><td class="receipt-value"><strong>{{ number_format($loan->payment_cash + $loan->payment_bank + $loan->payment_others, 2) }}</strong></td></tr>
            <tr><td class="receipt-label">SCHEME NAME</td><td class="receipt-value">{{ strtoupper($loan->scheme) }}</td></tr>
            <tr><td class="receipt-label">LOAN TENURE (MONTHS)</td><td class="receipt-value">{{ $loan->duration_months  }}</td></tr>
            <tr><td class="receipt-label">RATE OF INTEREST (PER MONTH)</td><td class="receipt-value">{{ number_format($loan->interest_rate, 2) }}%</td></tr>
            <tr><td class="receipt-label">INTEREST PAYMENT FREQUENCY</td><td class="receipt-value">{{ strtoupper($loan->interest_payment_frequency) }}</td></tr>
            <tr><td class="receipt-label">MINIMUM INTEREST DAYS <small>( 1st MONTH )</small></td><td class="receipt-value">{{ $scheme->min_interest_days ?? 30 }} Days</td></tr>
        </table>
    </div>

    <div class="photos-container">
       
        <div class="photo-frame">
            <div class="photo-title">Customer Photo</div>
            @if($loan->customer_photo_path && file_exists(public_path('storage/' . $loan->customer_photo_path)))
                <img src="{{ public_path('storage/' . $loan->customer_photo_path) }}">
            @elseif($loan->customer->customer_photo_path && file_exists(public_path('storage/' . $loan->customer->customer_photo_path)))
                <img src="{{ public_path('storage/' . $loan->customer->customer_photo_path) }}">
            @endif
        </div>
        <div class="photo-frame">
            <div class="photo-title">Jewellery Photo</div>
            @if($loan->goldPacket->photos->first())
            <img src="{{ public_path('storage/' . $loan->goldPacket->photos->first()->file_path) }}">
            @endif
        </div>
        <div class="text-center bold" style="font-size: 8pt;">Pictures</div>
    </div>

    <div class="charges-header">SCHEDULED OF CHARGES</div>
    <table class="receipt-table" style="margin-top: -1px;">
        <tr>
            <td width="25%" class="receipt-label">PROCESSING FEES</td><td width="25%" class="text-left">{{ number_format($loan->processing_fee, 2) }}</td>
            <td width="25%" class="receipt-label">RENEWAL OLD LOAN NO.</td><td width="25%" class="text-left">{{ $loan->renewal_old_loan_number ?? '-' }}</td>
        </tr>
        <tr>
            <td class="receipt-label">PRE CLOSURE (<3 MONTH)</td><td class="text-left">{{ number_format($scheme->pre_closing_charge_percent ?? 1.00, 2) }}%</td>
            <td class="receipt-label">PURPOSE OF LOAN</td><td class="text-left">{{ strtoupper($loan->purpose_of_loan) }}</td>
        </tr>
        <tr>
            <td class="receipt-label" style="font-size: 6.5pt;">ADDITIONAL INT RATE / RENEWAL</td><td class="text-left" style="font-size: 6.5pt;">0.50% (Per Month)</td>
            <td class="receipt-label">LOCKING DAYS</td><td class="text-left">{{ $loan->locking_days }}</td>
        </tr>
    </table>



    <div style="font-weight: bold; margin-top:15px; font-size: 8pt;">Jewellery Details :</div>
    <div style="width: 78%;">
        <table class="jewellery-table">
            <thead>
                <tr><th width="10%">SR</th><th width="55%">PARTICULARS</th><th width="15%">ITEMS</th><th width="20%">GROSS WT</th></tr>
            </thead>
            <tbody>
                @foreach($items as $index => $item)
                <tr><td class="text-center">{{ $index + 1 }}</td><td>{{ strtoupper($item['ornament']) }}</td><td class="text-center">{{ $item['count'] }}</td><td class="text-center">{{ number_format($item['gross_weight'], 3) }}</td></tr>
                @endforeach
                @for($i = 0; $i < max(0, 3 - count($items)); $i++) <tr><td height="12"></td><td></td><td></td><td></td></tr> @endfor
                <tr class="bold"><td colspan="2" class="text-center">Total</td><td class="text-center">{{ collect($items)->sum('count') }}</td><td class="text-center">{{ number_format($loan->goldPacket->gross_weight, 3) }}</td></tr>
            </tbody>
        </table>
    </div>

    <div class="bank-penalty-box">
        <div class="bank-sub">
            <div class="charges-header" style="text-align: left; padding-left: 10px;">BANK DETAILS</div>
            <table class="receipt-table" style="margin-top: -1px; font-size: 7.5pt;">
                <tr>
                    <td class="receipt-label" style="font-size: 6.5pt;">ACCOUNT NAME</td>
                    <td width="50%" style="font-size: 6.5pt;">{{ $loan->branch->bank_account_name ?? '-' }}</td>
                    <td class="receipt-label" style="font-size: 6.5pt;">TYPE</td>
                    <td style="font-size: 6.5pt;">{{ $loan->branch->bank_account_type ?? 'CURRENT' }}</td>
                </tr>
                <tr>
                    <td class="receipt-label" style="font-size: 6.5pt;">BANK NAME</td>
                    <td width="50%" style="font-size: 6.5pt;">{{ $loan->branch->bank_name ?? '-' }}</td>
                    <td class="receipt-label" style="font-size: 6.5pt;">BRANCH</td>
                    <td style="font-size: 6.5pt;">{{ $loan->branch->bank_branch_name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="receipt-label" style="font-size: 6.5pt;">ACCOUNT NO.</td>
                    <td width="50%" style="font-size: 6.5pt;">{{ $loan->branch->bank_account_no ?? '-' }}</td>
                    <td class="receipt-label" style="font-size: 6.5pt;">IFSC</td>
                    <td style="font-size: 6.5pt;">{{ $loan->branch->bank_ifsc_code ?? '-' }}</td>
                </tr>
            </table>
        </div>
        <div class="penalty-sub">
            <div class="charges-header">Penalty Slab</div>
            <table class="jewellery-table" style="margin-top: -1px; font-size: 5.5pt;">
                <thead><tr><th>No of Days</th><th>Rebate</th><th>Effective Roi</th></tr></thead>
                <tbody>
                    @if($scheme && $scheme->interestSlabs->count() > 0)
                        @foreach($scheme->interestSlabs->sortBy('days_from') as $slab)
                        <tr>
                            <td>{{ $slab->days_from }} TO {{ $slab->days_to }}</td>
                            <td class="text-center">{{ number_format($slab->penalty_percent, 2) }}%</td>
                            <td class="text-center">{{ number_format($slab->interest_pa, 2) }}%</td>
                        </tr>
                        @endforeach
                    @else
                        <tr><td colspan="3">No slabs</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div class="clearfix"></div>
    </div>

    <div class="notes-box">
        <div >
            <div class="notes-title">Notes :</div>
            <ol class="notes-list">
                <li>Gold Packet Closing Related – Once we received all the payment before 12.30 pm, Gold Packet will be handover up to 24 banking working Hrs. If payment is received after 12.30 pm, gold packets will be handover up to next 48 banking working Hrs.</li>
                <li>If the excess funding found in audit and same is not recovered in 15 days then company is liable to process the auction.</li>
                <li>Saturday & Sunday and government holiday packet will not be delivered to the customer.</li>
                <li>Sunday branch closed.</li>
                <li>Pledge gold ornaments will be returned only upon production of the original Gold Loan Receipt by the borrower(s).</li>
                <li>Kindly update change in Residential Address, Telephone No., Email and any other important communication details as registered with the Company.</li>
            </ol>
        </div>
        <div >
            <div class="declaration-title">Declaration :</div>
            <ol class="notes-list">
                <li>I declare that above jewellery is my own.</li>
                <li>The stone fixed in the ornaments, if any are not having any market value.</li>
                <li>I agree to repay the loan with interest thereon within the said terms.</li>
                <li>I have read, understood and fully agreed to the Terms & Conditions mentioned overleaf.</li>
                <li>If the payment due date falls on a holiday/Sunday then kindly make the payment one day prior.</li>
            </ol>
        </div>
    </div>

<div class="signature-box">
    <table width="100%">
        <tr>
            <td>Borrower Signature</td>
            <td class="bold text-center">{{ strtoupper($loan->customer->name) }}</td>
            <td>Authorised Signature</td>
            <td>Branch Head Signature</td>
        </tr>

    </table>
</div>

<div class="release-confirmation">
    <div class="italic-note">(Only to be Signed at the time of release of the Ornaments)</div>
    <div class="confirm-text">
        I Confirm to have received back the above pledged Gold Ornaments in good condition and Order
    </div>

    <table width="100%" style="margin-top:25px;">
        <tr>
            <td width="30%" valign="bottom" class="text-left">Date</td>
            <td width="50%" valign="bottom"  class="text-center">
                <strong>{{ strtoupper($loan->customer->name) }}</strong>
                <div style="font-size: 6pt;">Borrower Name</div>
            </td>
            <td width="20%" valign="bottom" align="right" style="text-align: right;">Borrower Signature</td>
        </tr>
    </table>
</div>

</div>
<div class="footer">
    <div style="font-weight: bold;">TRUSTED GOLD KEY FINANCE</div>
    <div>For any Help Or Assistance Call Us On - 9619373802 / 9619373804 , Email Id :- info@tgkfinance.in</div>
</div>