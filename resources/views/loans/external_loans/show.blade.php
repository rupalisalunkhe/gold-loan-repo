@extends('layouts.master')

@section('content')
<section class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>External Loan Details: {{ $externalLoan->external_loan_no }}</h3>
                    <div>
                        <a href="{{ route('admin.external_loans.interest_payment.create', $externalLoan->id) }}" class="btn btn-dark">
                            <i class="fa fa-hand-holding-usd"></i> Pay Interest
                        </a>
                        <a href="{{ route('admin.external-loans.index') }}" class="btn btn-secondary">
                            <i class="fa fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Loan Summary -->
            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Summary</h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Bank Name:</th>
                               <td>{{ $externalLoan->bank_name }}</td>
                            </tr>
                            <tr>
                                <th>Loan Amount:</th>
                                <td class="text-primary font-weight-bold">₹{{ number_format($externalLoan->loan_amount, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Interest Rate:</th>
                                <td>{{ $externalLoan->interest_rate }}% Annual</td>
                            </tr>
                            <tr>
                                <th>Loan Date:</th>
                                <td>{{ $externalLoan->loan_date->format('d-M-Y') }}</td>
                            </tr>
                            <tr>
                                <th>Duration:</th>
                                <td>{{ $externalLoan->duration_months ?? 'N/A' }} Months</td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    @php
                                        $color = match ($externalLoan->status) {
                                            'active' => 'success',
                                            'closed' => 'secondary',
                                            'defaulted' => 'danger',
                                            default => 'primary',
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $color }}">{{ ucfirst($externalLoan->status) }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Recorded By:</th>
                                <td>{{ $externalLoan->creator->name }} on {{ $externalLoan->created_at->format('d-M-Y') }}</td>
                            </tr>
                        </table>
                        <hr>
                        <h6>Description / Notes:</h6>
                        <p>{{ $externalLoan->description ?? 'No notes provided.' }}</p>
                    </div>
                </div>
            </div>

            <!-- Pledged Packets -->
            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Pledged Gold Packets</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Packet No</th>
                                        <th>Customer</th>
                                        <th>Net Weight</th>
                                        <th>Valuation</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $totalWeight = 0; $totalValuation = 0; @endphp
                                    @foreach($externalLoan->packets as $packet)
                                    <tr>
                                        <td>{{ $packet->packet_no }}</td>
                                        <td>{{ $packet->customer->name }}</td>
                                        <td>{{ $packet->net_weight }}g</td>
                                        <td>₹{{ number_format($packet->valuation_amount, 2) }}</td>
                                    </tr>
                                    @php $totalWeight += $packet->net_weight; $totalValuation += $packet->valuation_amount; @endphp
                                    @endforeach
                                </tbody>
                                <tfoot class="font-weight-bold">
                                    <tr>
                                        <td colspan="2">Total</td>
                                        <td>{{ $totalWeight }}g</td>
                                        <td>₹{{ number_format($totalValuation, 2) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Interest Payment History -->
            <div class="col-md-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Interest Payment History</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Mode</th>
                                        <th>Ref No</th>
                                        <th>Remarks</th>
                                        <th>Recorded By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $totalPaid = 0; @endphp
                                    @forelse($externalLoan->interestPayments as $payment)
                                    <tr>
                                        <td>{{ $payment->payment_date->format('d-M-Y') }}</td>
                                        <td>₹{{ number_format($payment->amount_paid, 2) }}</td>
                                        <td>{{ ucfirst($payment->payment_mode) }}</td>
                                        <td>{{ $payment->transaction_ref ?? '-' }}</td>
                                        <td>{{ $payment->remarks ?? '-' }}</td>
                                        <td>{{ $payment->creator->name }}</td>
                                    </tr>
                                    @php $totalPaid += $payment->amount_paid; @endphp
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No interest payments recorded yet.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                                @if($externalLoan->interestPayments->count() > 0)
                                <tfoot class="font-weight-bold">
                                    <tr>
                                        <td>Total Paid</td>
                                        <td colspan="5">₹{{ number_format($totalPaid, 2) }}</td>
                                    </tr>
                                </tfoot>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
