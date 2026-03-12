@extends('layouts.master')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h3><i class="fas fa-chart-bar"></i> Reports Dashboard</h3>
            <p class="text-muted">Access all reports with detailed information and export to Excel</p>
        </div>
    </div>

    <div class="row">
        <!-- 1. KYC Reports -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                KYC Reports
                            </div>
                            <div class="h6 mb-0 font-weight-bold text-gray-800">Customer KYC Details</div>
                            <p class="text-muted small mt-2">View all customer KYC information, verification status, and documents</p>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-id-card fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.reports.kyc') }}" class="btn btn-primary btn-sm btn-block mt-3">
                        <i class="fas fa-eye"></i> View Report
                    </a>
                </div>
            </div>
        </div>

        <!-- 2. Loan Reports -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Loan Reports
                            </div>
                            <div class="h6 mb-0 font-weight-bold text-gray-800">All Loan Details</div>
                            <p class="text-muted small mt-2">Complete loan information with customer details and status</p>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-invoice-dollar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.reports.loans') }}" class="btn btn-success btn-sm btn-block mt-3">
                        <i class="fas fa-eye"></i> View Report
                    </a>
                </div>
            </div>
        </div>

        <!-- 3. Interest Reports -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Interest Reports
                            </div>
                            <div class="h6 mb-0 font-weight-bold text-gray-800">Interest Payments</div>
                            <p class="text-muted small mt-2">All interest payment transactions with payment modes</p>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-percentage fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.reports.interest') }}" class="btn btn-info btn-sm btn-block mt-3">
                        <i class="fas fa-eye"></i> View Report
                    </a>
                </div>
            </div>
        </div>

        <!-- 4. Closing Reports -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Closing Reports
                            </div>
                            <div class="h6 mb-0 font-weight-bold text-gray-800">Loan Closures</div>
                            <p class="text-muted small mt-2">All closed loans with settlement details</p>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.reports.closing') }}" class="btn btn-warning btn-sm btn-block mt-3">
                        <i class="fas fa-eye"></i> View Report
                    </a>
                </div>
            </div>
        </div>

        <!-- 5. External Reports -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                External Reports
                            </div>
                            <div class="h6 mb-0 font-weight-bold text-gray-800">External Loans</div>
                            <p class="text-muted small mt-2">Bank loans and external financing details</p>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-university fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.reports.external_loans') }}" class="btn btn-danger btn-sm btn-block mt-3">
                        <i class="fas fa-eye"></i> View Report
                    </a>
                </div>
            </div>
        </div>

        <!-- 6. Daily Transaction Report -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                Daily Transactions
                            </div>
                            <div class="h6 mb-0 font-weight-bold text-gray-800">Transaction Report</div>
                            <p class="text-muted small mt-2">Day-wise transaction details and summaries</p>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.reports.daily_transactions') }}" class="btn btn-secondary btn-sm btn-block mt-3">
                        <i class="fas fa-eye"></i> View Report
                    </a>
                </div>
            </div>
        </div>

        <!-- 7. Daily Report -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-left-dark shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">
                                Daily Report
                            </div>
                            <div class="h6 mb-0 font-weight-bold text-gray-800">Daily Summary</div>
                            <p class="text-muted small mt-2">Comprehensive daily business summary and statistics</p>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.reports.daily_report') }}" class="btn btn-dark btn-sm btn-block mt-3">
                        <i class="fas fa-eye"></i> View Report
                    </a>
                </div>
            </div>
        </div>

        <!-- 8. Office Expenses Report -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2" style="border-left-color: #e74a3b !important;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #e74a3b;">
                                Office Expenses
                            </div>
                            <div class="h6 mb-0 font-weight-bold text-gray-800">Expense Report</div>
                            <p class="text-muted small mt-2">Track all office expenses and expenditures</p>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.reports.office_expenses') }}" class="btn btn-sm btn-block mt-3" style="background-color: #e74a3b; color: white;">
                        <i class="fas fa-eye"></i> View Report
                    </a>
                </div>
            </div>
        </div>

        <!-- Upcoming Dues -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2" style="border-left-color: #f6c23e !important;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #f6c23e;">
                                Upcoming Dues
                            </div>
                            <div class="h6 mb-0 font-weight-bold text-gray-800">Pending Interest</div>
                            <p class="text-muted small mt-2">View all pending interest payments and dues</p>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.reports.upcoming_dues') }}" class="btn btn-sm btn-block mt-3" style="background-color: #f6c23e; color: white;">
                        <i class="fas fa-eye"></i> View Report
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}
.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}
.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}
.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}
.border-left-danger {
    border-left: 0.25rem solid #e74a3b !important;
}
.border-left-secondary {
    border-left: 0.25rem solid #858796 !important;
}
.border-left-dark {
    border-left: 0.25rem solid #5a5c69 !important;
}
</style>
@endsection
