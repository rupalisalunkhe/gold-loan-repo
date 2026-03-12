<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>KYC Form - {{ $customer->kyc_id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 8.5pt;
            margin: 0;
            padding: 0;
            color: #000;
        }
        @page {
            margin: 10px;
        }
        .wrapper {
            margin: 0 auto;
            width: 100%;
            border: 1px solid #000;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #333;
            padding: 3px 6px;
            text-align: left;
            vertical-align: middle;
        }
        .header-table {
            /* border-bottom: 1px solid #000; */
        }
        .header-table td {
            border: none;
            padding: 0;
        }
        .company-name {
            font-size: 26pt;
            font-weight: bold;
            text-align: center;
            margin: 0;
            padding-top: 5px;
        }
        .company-name-sub {
            font-size: 22pt;
            font-weight: bold;
            text-align: center;
            margin: 0;
            padding-bottom: 5px;
        }
        .form-title {
            background-color: #fff;
            /* border-top: 1px solid #000; */
            font-size: 11pt;
            font-weight: bold;
            text-align: center;
            padding: 2px;
        }
        .photo-cell {
            width: 130px;
            height: 150px;
            /* border-left: 1px solid #000 !important; */
            text-align: center;
            vertical-align: middle;
            font-size: 7pt;
            position: relative;
        }
        .photo-cell img {
            max-width: 120px;
            max-height: 140px;
        }1
        .photo-label {
            position: absolute;
            bottom: 2px;
            width: 100%;
            text-align: center;
            font-size: 7pt;
            font-weight: normal;
        }
        .section-header {
            background-color: #ddd;
            text-align: center;
            font-weight: bold;
            font-size: 10.5pt;
            padding: 2px;
            /* border-top: 1px solid #000; */
            /* border-bottom: 1px solid #000; */
        }
        .label {
            font-size: 8pt;
            font-weight: normal;
            width: 28%;
        }
        .value {
            font-size: 8.5pt;
            font-weight: bold;
        }
        .declaration {
            padding: 8px;
            font-size: 8pt;
            text-align: justify;
            line-height: 1.2;
            /* border-top: 1px solid #000; */
        }
        .page-break {
            page-break-after: always;
        }
        .attachment-img {
            max-width: 95%;
            max-height: 900px;
            display: block;
            margin: 20px auto;
            border: 1px solid #ddd;
        }
        .attachment-title {
            background: #000;
            color: #fff;
            padding: 10px;
            text-align: center;
            font-weight: bold;
            font-size: 12pt;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Main Header -->
        <table class="header-table">
            <tr>
                <td style="width: 80%;">
                    <div class="company-name">TRUSTED GOLD KEY</div>
                    <div class="company-name-sub">FINANCE</div>
                    <div class="form-title">Know Your Customer Form (KYC)</div>
                </td>
                <td class="photo-cell" style="border: 1px solid #000;">
                    @if($customer->customer_photo_path)
                        <img src="{{ public_path('storage/' . $customer->customer_photo_path) }}">
                    @else
                        &nbsp;
                    @endif
                   
                </td>
            </tr>
        </table>

        <!-- General Details -->
        <table>
            <tr><td colspan="4" class="section-header">General Details</td></tr>
            <tr>
                <td class="label">KYC ID NO</td>
                <td class="value">{{ strtoupper($customer->kyc_id) }}</td>
                <td class="label">LOAN TYPE</td>
                <td class="value">{{ strtoupper($customer->loan_type) }}</td>
            </tr>
            <tr>
                <td class="label">CUSTOMER NAME</td>
                <td class="value">{{ strtoupper($customer->name) }}</td>
                <td class="label">CUSTOMER AGE</td>
                <td class="value">{{ $customer->age }}</td>
            </tr>
            <tr>
                <td class="label">FATHER/HUSBAND NAME</td>
                <td class="value">{{ strtoupper($customer->father_husband_name) }}</td>
                <td class="label">RESIDENTIAL STATUS</td>
                <td class="value">{{ strtoupper($customer->residential_status) }}</td>
            </tr>
            <tr>
                <td class="label">PAN NO.</td>
                <td class="value">{{ strtoupper($customer->pan_number) }}</td>
                <td class="label">MARITAL STATUS</td>
                <td class="value">{{ strtoupper($customer->marital_status) }}</td>
            </tr>
            <tr>
                <td class="label">AADHAAR NO.</td>
                <td class="value">{{ $customer->aadhaar_number }}</td>
                <td class="label">RESIDENTIAL SINCE</td>
                <td class="value">{{ strtoupper($customer->residential_since) }}</td>
            </tr>
            <tr>
                <td class="label">DATE OF BIRTH</td>
                <td class="value">{{ $customer->date_of_birth ? date('d-m-Y', strtotime($customer->date_of_birth)) : '-' }}</td>
                <td class="label">EDUCATION</td>
                <td class="value">{{ strtoupper($customer->education) }}</td>
            </tr>
            <tr>
                <td class="label">GENDER</td>
                <td class="value">{{ strtoupper($customer->gender) }}</td>
                <td class="label">RELIGIONS</td>
                <td class="value">{{ strtoupper($customer->religions) }}</td>
            </tr>
            <tr>
                <td class="label">RESIDENTIAL ADDRESS</td>
                <td colspan="3" class="value">{{ strtoupper($address->address ?? '-') }}</td>
                <!--<td style="width: 25%; padding: 0;">-->
                <!--    <table style="width: 100%; border: none;">-->
                <!--        <tr>-->
                <!--            <td style="border: none; width: 40%; font-size: 8pt;">PIN CODE</td>-->
                <!--            <td style="border-left: 1px solid #000; border-top:none; border-bottom:none; border-right:none; font-weight: bold;">{{ $customer->pincode ?? '-' }}</td>-->
                <!--        </tr>-->
                <!--    </table>-->
                <!--</td>-->
            </tr>
            <tr>
                <td class="label">PERMANANT ADDRESS</td>
                <td colspan="3" class="value">{{ strtoupper($permAddress->address ?? '-') }}</td>
                <!--<td style="width: 25%; padding: 0;">-->
                <!--    <table style="width: 100%; border: none;">-->
                <!--        <tr>-->
                <!--            <td style="border: none; width: 40%; font-size: 8pt;">PIN CODE</td>-->
                <!--            <td style="border-left: 1px solid #000; border-top:none; border-bottom:none; border-right:none; font-weight: bold;">{{ $customer->permanent_pincode ?? '-' }}</td>-->
                <!--        </tr>-->
                <!--    </table>-->
                <!--</td>-->
            </tr>
            <tr>
                <td class="label">MOBILE NO.</td>
                <td colspan="3" class="value">{{ $customer->mobile_number }}</td>
            </tr>
            <tr>
                <td class="label">EMAIL ID</td>
                <td colspan="3" class="value">{{ strtolower($customer->email) }}</td>
            </tr>
        </table>

        <!-- Nominee & Reference -->
        <table>
            <tr><td colspan="3" class="section-header">NOMINEE & REFERENCE DETAILS</td></tr>
            <tr>
                <td class="label" style="width: 28%;">NOMINEE NAME</td>
                <td colspan="2" class="value">{{ strtoupper($nominee->nominee_name ?? '-') }}</td>
            </tr>
            <tr>
                <td class="label">RELATIONSHIP WITH CUST</td>
                <td colspan="2" class="value">{{ strtoupper($nominee->relationship ?? '-') }}</td>
            </tr>
            <tr>
                <td class="label">NOMINEE MOB NO</td>
                <td colspan="2" class="value">{{ $nominee->mobile ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">NOMINEE DOB</td>
                <td colspan="2" class="value">{{ $nominee->nominee_dob ? date('d-m-Y', strtotime($nominee->nominee_dob)) : '-' }}</td>
            </tr>
            <tr style="background-color: #f2f2f2;">
                <td style="border-bottom: 1px solid #000;">&nbsp;</td>
                <td class="label" style="width: 36%; font-weight: bold;">REFERANCE NAME</td>
                <td class="label" style="font-weight: bold;">CONTACT NO.</td>
            </tr>
            <tr>
                <td class="label">REFERANCE 1</td>
                <td class="value">{{ strtoupper($customer->reference1_name ?? '-') }}</td>
                <td class="value">{{ $customer->reference1_contact ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">REFERANCE 2</td>
                <td class="value">{{ strtoupper($customer->reference2_name ?? '-') }}</td>
                <td class="value">{{ $customer->reference2_contact ?? '-' }}</td>
            </tr>
        </table>

        <!-- Bank Details Section -->
        <table>
            <tr><td colspan="4" class="section-header">BANK DETAILS</td></tr>
            <tr>
                <td class="label" style="width: 28%;">CUSTOMER NAME</td>
                <td class="value" style="width: 30%;">{{ strtoupper($bank->customer_name ?? '-') }}</td>
                <td class="label" style="width: 15%;">BANK NAME</td>
                <td class="value">{{ strtoupper($bank->bank_name ?? '-') }}</td>
            </tr>
            <tr>
                <td class="label">BANK A/C NO.</td>
                <td class="value">{{ $bank->account_no ?? '-' }}</td>
                <td class="label">BRANCH</td>
                <td class="value">{{ strtoupper($bank->branch ?? '-') }}</td>
            </tr>
            <tr>
                <td class="label">IFSC CODE</td>
                <td class="value">{{ strtoupper($bank->ifsc_code ?? '-') }}</td>
                <td class="label">ADDRESS</td>
                <td class="value">{{ strtoupper($bank->bank_address ?? '-') }}</td>
            </tr>
        </table>

        <!-- Documents Section -->
        <table>
            <tr><td colspan="4" class="section-header">BORROWER REQUIRED DOCUMENTS</td></tr>
            <tr>
                <td class="label" style="width: 30%;">PAN CARD</td>
                <td class="value" style="width: 15%; text-align: center;">{{ isset($docStatus['pan_card']) ? 'YES' : 'NO' }}</td>
                <td class="label" style="width: 40%;">RENT AGREEMENT (IF RENTED)</td>
                <td class="value" style="width: 15%; text-align: center;">{{ isset($docStatus['rent_agreement']) ? 'YES' : 'NO' }}</td>
            </tr>
            <tr>
                <td class="label">AADHAAR CARD NO</td>
                <td class="value" style="text-align: center;">{{ isset($docStatus['aadhaar_card']) ? 'YES' : 'NO' }}</td>
                <td class="label">ACCOUNT DETAILS XEROX</td>
                <td class="value" style="text-align: center;">{{ isset($docStatus['account_detail_xerox']) ? 'YES' : 'NO' }}</td>
            </tr>
            <tr>
                <td class="label">GAS BILL / LIGHT BILL</td>
                <td class="value" style="text-align: center;">{{ (isset($docStatus['gas_bill']) || isset($docStatus['light_bill'])) ? 'YES' : 'NO' }}</td>
                <td class="label">ALL DOCUMENT ARE SIGN</td>
                <td class="value" style="text-align: center;">{{ $customer->is_signed_document ? 'YES' : 'NO' }}</td>
            </tr>
        </table>

        <!-- Declaration Section -->
        <table>
            <tr><td class="section-header">DOCUMENTS DETAILS</td></tr>
            <tr>
                <td class="declaration">
                    I hereby declare that information provided by me above is true and correct to the best of my knowledge and belief. I also confirm that in the event of any information provided by me is found incorrect/ incomplete / false/ misleading/ misrepresenting then I authorized the company to initiate any legal action as per the company policy.
                </td>
            </tr>
        </table>

        <!-- Signatures Section -->
        <table style="width: 100%; border-collapse: collapse; margin-top: -1px;">
            <tr>
                <td style="width: 32%; font-size: 8.5pt; vertical-align: top; padding: 4px 6px; height: 40px; border: 1px solid #000;">
                    <div>{{ strtoupper($customer->name) }}</div>
                    <div style="margin-top: 5px; font-weight: bold; font-size: 8pt;">BORROWER SIGNATURE</div>
                </td>
                <td style="width: 68%; border: 1px solid #000;"></td>
            </tr>
            <tr>
                <td style="width: 32%; font-size: 8.5pt; vertical-align: top; padding: 4px 6px; height: 50px; border: 1px solid #000;">
                    <div style="font-weight: bold; font-size: 7.5pt;">AUTHORIZE NAME & SIGNATURE WITH STAMP</div>
                    <div style="margin-top: 8px; font-weight: bold; font-size: 8pt;">DATE : {{ $customer->created_at ? $customer->created_at->format('d-m-Y') : date('d-m-Y') }}</div>
                </td>
                <td style="width: 68%; border: 1px solid #000;"></td>
            </tr>
        </table>

        <div style="padding: 2px 5px; font-size: 8pt; margin-top: 5px;">
            Date {{ $customer->created_at ? $customer->created_at->format('d-m-Y') : date('d-m-Y') }}
            <span style="float: right;">Time: {{ $customer->created_at ? $customer->created_at->format('h:i A') : date('h:i A') }}</span>
        </div>
    </div>

    <!-- Attachments Display -->
    @if(count($customer->kycDocuments) > 0)
        @foreach($customer->kycDocuments as $doc)
            @php
             $isImage = false;
            if($doc->is_current == 1) {
                $filePath = public_path('storage/' . $doc->file_path);
                
                if(file_exists($filePath)) {
                    $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                    if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'])) {
                        $isImage = true;
                    }
                }
            }
            @endphp
            
            @if($isImage)
                <div class="page-break"></div>
                <div class="attachment-title">ATTACHMENT: {{ strtoupper(str_replace('_', ' ', $doc->document_type)) }}</div>
                <img src="{{ $filePath }}" class="attachment-img">
            @endif
        @endforeach
    @endif
</body>
</html>
