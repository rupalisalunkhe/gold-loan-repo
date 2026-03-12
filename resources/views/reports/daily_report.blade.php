@extends('layouts.master')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h3><i class="fas fa-calendar-day"></i> Daily Report</h3>
                <div>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Reports
                    </a>
                    <button type="button" class="btn btn-warning no-print" data-toggle="modal" data-target="#editSettingsModal">
                        <i class="fas fa-edit"></i> Edit Settings
                    </button>
                    <button type="button" onclick="window.print()" class="btn btn-primary">
                        <i class="fas fa-print"></i> Print Report
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4 no-print">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Select Date</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.daily_report') }}">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="date" name="date" class="form-control" value="{{ $date }}" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-0 w-100">
                            <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-search"></i> View Report</button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-0 w-100">
                            <button type="submit" name="export" value="1" class="btn btn-success btn-block"><i class="fa fa-file-excel"></i> Export Excel</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Daily Flow Transaction Report (Image 2) -->
    <div class="card shadow mb-4" id="printableReport">
        <div class="card-body p-4">
            <!-- Header -->
            <div class="report-header mb-3">
                <h4 class="text-center font-weight-bold mb-0">DAILY FLOW TRANSACTION</h4>
                <div class="text-right"><strong>DATE: {{ date('d/m/Y', strtotime($date)) }}</strong></div>
            </div>

            <!-- Main Report Table -->
            <div class="row">
                <div class="col-md-12">
                    <table class="table table-bordered report-table mb-4">
                        <thead>
                            <tr class="bg-light">
                                <th colspan="2" class="text-center font-weight-bold bg-light" style="width: 50%;">CASH TRANSACTION</th>
                                <th colspan="2" class="text-center font-weight-bold bg-light" style="width: 50%;">BANK TRANSACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="sub-header">
                                <td class="font-weight-bold" >CASH BALANCE</td>
                                <td class="font-weight-bold text-center">AMOUNT</td>
                                <td class="font-weight-bold">BANK BALANCE</td>
                                <td class="font-weight-bold text-center">AMOUNT</td>
                            </tr>
                            <tr>
                                <td>OPENING BALANCE:</td>
                                <td class="text-right font-weight-bold">{{ number_format($cashOpeningBalance, 0) }}</td>
                                <td>OPENING BALANCE</td>
                                <td class="text-right font-weight-bold">{{ number_format($bankOpeningBalance, 0) }}</td>
                            </tr>
                            <tr>
                                <td>RECEIVE AMOUNT:</td>
                                <td class="text-right font-weight-bold">{{ number_format($cashReceived, 0) }}</td>
                                <td>DEPOSIT AMOUNT:</td>
                                <td class="text-right font-weight-bold">{{ number_format($bankDeposit, 0) }}</td>
                            </tr>
                            <tr>
                                <td>GIVEN AMOUNT:</td>
                                <td class="text-right font-weight-bold">{{ number_format($cashGiven, 0) }}</td>
                                <td>WITHDRAWAL AMOUNT:</td>
                                <td class="text-right font-weight-bold">{{ number_format($bankWithdrawal, 0) }}</td>
                            </tr>
                            <tr>
                                <td>CASH DEPOSIT BANK:</td>
                                <td class="text-right font-weight-bold">{{ number_format($cashDepositBank, 0) }}</td>
                                <td>ONLINE AMOUNT IN:</td>
                                <td class="text-right font-weight-bold">{{ number_format($bankOnlineIn, 0) }}</td>
                            </tr>
                            <tr>
                                <td>WITHDRAWAL CASH BANK:</td>
                                <td class="text-right font-weight-bold">{{ number_format($cashWithdrawalBank, 0) }}</td>
                                <td>ONLINE AMOUNT OUT:</td>
                                <td class="text-right font-weight-bold">{{ number_format($bankOnlineOut, 0) }}</td>
                            </tr>
                            <tr class="closing-row">
                                <td class="font-weight-bold">CLOSING CASH BALANCE:</td>
                                <td class="text-right font-weight-bold">{{ number_format($cashClosingBalance, 0) }}</td>
                                <td class="font-weight-bold">CLOSING BANK BALANCE:</td>
                                <td class="text-right font-weight-bold">{{ number_format($bankClosingBalance, 0) }}</td>
                            </tr>

                            <!-- Packet Transaction Header -->
                            <tr class="bg-light">
                                <th colspan="2" class="text-center font-weight-bold bg-light">PACKET TRANSACTION</th>
                                <th colspan="2" rowspan="5" class="bg-white"></th>
                            </tr>
                            <tr class="sub-header">
                                <td class="font-weight-bold text-center">PACKET IN & OUT MOVEMENT</td>
                                <td class="font-weight-bold text-center">TOTAL PKT / GRAM</td>
                            </tr>
                            <tr>
                                <td>OPENING BALANCE:</td>
                                <td class="text-right font-weight-bold">{{ $openingPackets }} / {{ number_format($openingGrams, 3) }}g</td>
                            </tr>
                            <tr>
                                <td>RECEIVED / GIVEN PKT:</td>
                                <td class="text-right font-weight-bold">{{ $receivedPackets }} / {{ $givenPackets }}</td>
                            </tr>
                            <tr class="closing-row">
                                <td class="font-weight-bold">CLOSING PKT & GRAM:</td>
                                <td class="text-right font-weight-bold">{{ $closingPackets }} / {{ number_format($closingGrams, 3) }}g</td>
                            </tr>
                            <tr>
                                <td colspan="4" style="font-size: 10px;"> 
                                    <strong>CASH AMOUNT IN WORD: {{ strtoupper(number_to_words($cashClosingBalance)) }} ONLY /-</strong>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="4" style="font-size: 10px;">
                                    <strong>BANK AMOUNT IN WORD: {{ strtoupper(number_to_words($bankClosingBalance)) }} ONLY /-</strong>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-center font-weight-bold bg-light p-2 border-top-0">SIGNATURE & BRANCH SEAL</td>
                            </tr>
                            <tr style="height: 100px; vertical-align: top;">
                                <td colspan="2" width="50%" class="p-3 border-top-0">
                                    <strong>BRANCH MANAGER</strong><br><br><br>
                                    SIGNATURE:
                                </td>
                                <td colspan="2" width="50%" valign="top" class=" border-top-0">
                                    <strong>BRANCH SEAL:</strong>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="4" class="font-weight-bold p-2 border-top-0"> 
                                    @if($customNote)
                                        NOTE: {{ $customNote }}
                                    @else
                                        NOTE: PF {{ number_format($cashClosingBalance, 0) }}
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>

                   
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Settings Modal -->
<div class="modal fade no-print" id="editSettingsModal" tabindex="-1" role="dialog" aria-labelledby="editSettingsModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editSettingsModalLabel">Edit Daily Report Settings</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.reports.daily_report.update_settings') }}" method="POST">
                @csrf
                <input type="hidden" name="report_date" value="{{ $date }}">
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="font-weight-bold">Cash Opening Balance</label>
                        <input type="number" step="0.01" name="cash_opening_balance" class="form-control" 
                               value="{{ $dailySettings->cash_opening_balance ?? '' }}" placeholder="Leave blank for auto-calculation">
                        <small class="text-muted">Current Auto-calculated: {{ number_format($calculatedCashOpeningBalance ?? 0, 2) }}</small>
                    </div>
                    <div class="form-group mb-3">
                        <label class="font-weight-bold">Bank Opening Balance</label>
                        <input type="number" step="0.01" name="bank_opening_balance" class="form-control" 
                               value="{{ $dailySettings->bank_opening_balance ?? '' }}" placeholder="Leave blank for auto-calculation">
                        <small class="text-muted">Current Auto-calculated: {{ number_format($calculatedBankOpeningBalance ?? 0, 2) }}</small>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Custom Note</label>
                        <textarea name="custom_note" class="form-control" rows="3" placeholder="Enter custom note here...">{{ $dailySettings->custom_note ?? '' }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    #printableReport, #printableReport * {
        visibility: visible;
    }
    #printableReport {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        margin: 0;
        padding: 0;
        border: none;
    }
    .no-print {
        display: none !important;
    }
    .report-table {
        border: 1px solid #000 !important;
        width: 100% !important;
    }
    .report-table td, .report-table th {
        border: 1px solid #000 !important;
        color: #000 !important;
        padding: 4px 8px !important;
    }
    .closing-row {
        background-color: #eee !important;
        -webkit-print-color-adjust: exact;
    }
}
.report-table td, .report-table th {
    border: 1px solid #000 !important;
    vertical-align: top !important;
}
.report-header h4 {
    border-bottom: 1px solid #000;
    padding-bottom: 10px;
}
.closing-row {
    background-color: #f2f2f2;
}
.sub-header {
    background-color: #f9f9f9;
}
</style>
@endsection
