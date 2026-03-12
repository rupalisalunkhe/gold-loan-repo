<style>
    .active {
        background-color: #c79b5d;
        color: #8d5731 !important8;
    }
</style>
<!-- Start::app-sidebar -->
<aside class="app-sidebar sticky" id="sidebar">

    <!-- Start::main-sidebar-header -->
    <div class="main-sidebar-header">
        <a href="{{ route('dashboard') }}" class="header-logo">
            <img src="{{ asset('images/logo1.png') }}" alt="logo" class="desktop-logo">
            <img src="{{ asset('images/favicon1.png') }}" alt="logo" class="toggle-logo">
        </a>
    </div>
    <!-- End::main-sidebar-header -->

    <!-- Start::main-sidebar -->
    <div class="main-sidebar" id="sidebar-scroll">

        <!-- Start::nav -->
        <nav class="main-menu-container nav nav-pills flex-column sub-open">

            <div class="slide-left" id="slide-left">
                <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
                    <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path>
                </svg>
            </div>

            <ul class="main-menu">

                <!-- Dashboard -->
                <li class="slide__category"><span class="category-name">Dashboard</span></li>

                <li class="slide {{ request()->is('home') ? 'active' : '' }}">
                    <a href="{{ url('/home') }}" class="side-menu__item {{ request()->is('home') ? 'active' : '' }}">
                        <i class="fa fa-home side-menu__icon"></i>
                        <span class="side-menu__label">Dashboard</span>
                    </a>
                </li>

                <!-- Masters -->
                <li class="slide__category"><span class="category-name">Masters</span></li>

                 <li class="slide {{ request()->routeIs('admin.branch.settings') ? 'active' : '' }}">
                    <a href="{{ route('admin.branch.settings') }}" class="side-menu__item {{ request()->routeIs('admin.branch.settings') ? 'active' : '' }}">
                        <i class="fa fa-building side-menu__icon"></i>
                        <span class="side-menu__label">Branch Settings</span>
                    </a>
                </li>

                <li class="slide {{ request()->routeIs('admin.gold_rates.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.gold_rates.index') }}" class="side-menu__item {{ request()->routeIs('admin.gold_rates.*') ? 'active' : '' }}">
                        <i class="fa fa-inr side-menu__icon"></i>
                        <span class="side-menu__label">Gold Rate</span>
                    </a>
                </li>

                <li class="slide {{ request()->routeIs('admin.schemes.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.schemes.index') }}" class="side-menu__item {{ request()->routeIs('admin.schemes.*') ? 'active' : '' }}">
                        <i class="fa fa-window-restore side-menu__icon"></i>
                        <span class="side-menu__label">Gold Schemes</span>
                    </a>
                </li>

                <li class="slide {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.employees.index') }}" class="side-menu__item {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
                        <i class="fa fa-users side-menu__icon"></i>
                        <span class="side-menu__label">Employee Management</span>
                    </a>
                </li>

                <!-- Customer -->
                <li class="slide__category"><span class="category-name">Customer</span></li>

                <li class="slide {{ request()->routeIs('admin.customers.index') || request()->routeIs('admin.customers.show') || request()->routeIs('admin.customers.edit') ? 'active' : '' }}">
                    <a href="{{ route('admin.customers.index') }}" class="side-menu__item {{ request()->routeIs('admin.customers.index') || request()->routeIs('admin.customers.show') || request()->routeIs('admin.customers.edit') ? 'active' : '' }}">
                        <i class="fa fa-address-card side-menu__icon"></i>
                        <span class="side-menu__label">KYC List</span>
                    </a>
                </li>
                <li class="slide {{ request()->routeIs('admin.loans.index') || request()->routeIs('admin.loans.show') || request()->routeIs('admin.loans.edit') ? 'active' : '' }}">
                    <a href="{{ route('admin.loans.index') }}" class="side-menu__item {{ request()->routeIs('admin.loans.index') || request()->routeIs('admin.loans.show') || request()->routeIs('admin.loans.edit') ? 'active' : '' }}">
                        <i class="fa fa-receipt side-menu__icon"></i>
                        <span class="side-menu__label">Loan List</span>
                    </a>
                </li>
                <li class="slide {{ request()->routeIs('admin.loans.interest_payment.index') ? 'active' : '' }}">
                    <a href="{{ route('admin.loans.interest_payment.index') }}" class="side-menu__item {{ request()->routeIs('admin.loans.interest_payment.index') ? 'active' : '' }}">
                        <i class="fa fa-file-invoice-dollar side-menu__icon"></i>
                        <span class="side-menu__label">Interest List</span>
                    </a>
                </li>
                
                <li class="slide {{ request()->routeIs('admin.loan-closing.index') ? 'active' : '' }}">
                    <a href="{{ route('admin.loan-closing.index') }}" class="side-menu__item {{ request()->routeIs('admin.loan-closing.index') ? 'active' : '' }}">
                        <i class="fa fa-money-bill side-menu__icon"></i>
                        <span class="side-menu__label">Closing List</span>
                    </a>             
                </li>
                 <li class="slide {{ request()->routeIs('admin.reports.upcoming_dues') ? 'active' : '' }}">
                    <a href="{{ route('admin.reports.upcoming_dues') }}" class="side-menu__item {{ request()->routeIs('admin.reports.upcoming_dues') ? 'active' : '' }}">
                        <i class="fa fa-chart-line side-menu__icon"></i>
                        <span class="side-menu__label">Interest Dues</span>
                    </a>
                </li>
               
                <!-- Loan -->
                <li class="slide__category"><span class="category-name">Loan</span></li>
                <li class="slide {{ request()->routeIs('admin.customers.create') ? 'active' : '' }}">
                    <a href="{{ route('admin.customers.create') }}" class="side-menu__item {{ request()->routeIs('admin.customers.create') ? 'active' : '' }}">
                        <i class="fa fa-user-plus side-menu__icon"></i>
                        <span class="side-menu__label">New KYC</span>
                    </a>
                </li>
                <li class="slide {{ request()->routeIs('admin.loans.create') ? 'active' : '' }}">
                    <a href="{{ route('admin.loans.create') }}" class="side-menu__item {{ request()->routeIs('admin.loans.create') ? 'active' : '' }}">
                        <i class="fa fa-file-invoice side-menu__icon"></i>
                        <span class="side-menu__label">New Loan</span>
                    </a>
                </li>
                <li class="slide {{ request()->routeIs('admin.loans.interest_payment.select') ? 'active' : '' }}">
                    <a href="{{ route('admin.loans.interest_payment.select') }}" class="side-menu__item {{ request()->routeIs('admin.loans.interest_payment.select') ? 'active' : '' }}">
                        <i class="fa fa-hand-holding-usd side-menu__icon"></i>
                        <span class="side-menu__label">New Interest</span>
                    </a>
                </li>
                <li class="slide {{ request()->routeIs('admin.loan-closing.select') ? 'active' : '' }}">
                    <a href="{{ route('admin.loan-closing.select') }}" class="side-menu__item {{ request()->routeIs('admin.loan-closing.select') ? 'active' : '' }}">
                        <i class="fa fa-road-lock side-menu__icon"></i>
                        <span class="side-menu__label">New Closing</span>
                    </a>
                </li>
            
                <!-- Admin Finance -->
                <li class="slide__category"><span class="category-name">Finance</span></li>
                <li class="slide {{ request()->routeIs('admin.external-loans.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.external-loans.index') }}" class="side-menu__item {{ request()->routeIs('admin.external-loans.*') ? 'active' : '' }}">
                        <i class="fa fa-university side-menu__icon"></i>
                        <span class="side-menu__label">Stock Movement</span>
                    </a>
                </li>
                <!-- Reports -->
                <li class="slide__category"><span class="category-name">Reports</span></li>
                
                <!-- <li class="slide {{ request()->routeIs('admin.reports.index') ? 'active' : '' }}">
                    <a href="{{ route('admin.reports.index') }}" class="side-menu__item">
                        <i class="fa fa-chart-bar side-menu__icon"></i>
                        <span class="side-menu__label">All Reports</span>
                    </a>
                </li>-->
                
                <li class="slide {{ request()->routeIs('admin.reports.kyc') ? 'active' : '' }}">
                    <a href="{{ route('admin.reports.kyc') }}" class="side-menu__item {{ request()->routeIs('admin.reports.kyc') ? 'active' : '' }}">
                        <i class="fa fa-id-card side-menu__icon"></i>
                        <span class="side-menu__label">KYC Reports</span>
                    </a>
                </li>
                
                <li class="slide {{ request()->routeIs('admin.reports.loans') ? 'active' : '' }}">
                    <a href="{{ route('admin.reports.loans') }}" class="side-menu__item {{ request()->routeIs('admin.reports.loans') ? 'active' : '' }}">
                        <i class="fa fa-file-invoice-dollar side-menu__icon"></i>
                        <span class="side-menu__label">Loan Reports</span>
                    </a>
                </li>
                
                <li class="slide {{ request()->routeIs('admin.reports.interest') ? 'active' : '' }}">
                    <a href="{{ route('admin.reports.interest') }}" class="side-menu__item {{ request()->routeIs('admin.reports.interest') ? 'active' : '' }}">
                        <i class="fa fa-percentage side-menu__icon"></i>
                        <span class="side-menu__label">Interest Reports</span>
                    </a>
                </li>
                
                <li class="slide {{ request()->routeIs('admin.reports.closing') ? 'active' : '' }}">
                    <a href="{{ route('admin.reports.closing') }}" class="side-menu__item {{ request()->routeIs('admin.reports.closing') ? 'active' : '' }}">
                        <i class="fa fa-check-circle side-menu__icon"></i>
                        <span class="side-menu__label">Closing Reports</span>
                    </a>
                </li>
                
                <li class="slide {{ request()->routeIs('admin.reports.external_loans') ? 'active' : '' }}">
                    <a href="{{ route('admin.reports.external_loans') }}" class="side-menu__item {{ request()->routeIs('admin.reports.external_loans') ? 'active' : '' }}">
                        <i class="fa fa-university side-menu__icon"></i>
                        <span class="side-menu__label">External Loan Reports</span>
                    </a>
                </li>
                
                <li class="slide {{ request()->routeIs('admin.reports.daily_transactions') ? 'active' : '' }}">
                    <a href="{{ route('admin.reports.daily_transactions') }}" class="side-menu__item {{ request()->routeIs('admin.reports.daily_transactions') ? 'active' : '' }}">
                        <i class="fa fa-calendar-day side-menu__icon"></i>
                        <span class="side-menu__label">Daily Transactions</span>
                    </a>
                </li>
                
                <li class="slide {{ request()->routeIs('admin.reports.daily_report') ? 'active' : '' }}">
                    <a href="{{ route('admin.reports.daily_report') }}" class="side-menu__item {{ request()->routeIs('admin.reports.daily_report') ? 'active' : '' }}">
                        <i class="fa fa-chart-line side-menu__icon"></i>
                        <span class="side-menu__label">Daily Report</span>
                    </a>
                </li>
                
                <!-- <li class="slide {{ request()->routeIs('admin.reports.office_expenses') ? 'active' : '' }}">
                    <a href="{{ route('admin.reports.office_expenses') }}" class="side-menu__item">
                        <i class="fa fa-money-bill-wave side-menu__icon"></i>
                        <span class="side-menu__label">Office Expenses</span>
                    </a>
                </li> -->
               
            </ul>

            <div class="slide-right" id="slide-right">
                <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
                    <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path>
                </svg>
            </div>

        </nav>
        <!-- End::nav -->

    </div>
    <!-- End::main-sidebar -->

</aside>
<!-- End::app-sidebar -->