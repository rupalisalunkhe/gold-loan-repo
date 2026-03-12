<!DOCTYPE html>
<html lang="en" dir="ltr" data-nav-layout="vertical" data-theme-mode="light" data-header-styles="light" data-menu-styles="light" data-toggled="close">

<head>
    <!-- Meta Data -->
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ env('APP_NAME') }}</title>
    <meta name="Description" content="Trusted Gold Key Finance">
    <meta name="Author" content="Trusted Gold Key Finance">
    <meta name="keywords" content="Trusted Gold Key Finance">
    <link rel="icon" href="{{ asset('images/favicon1.png') }}" type="image/x-icon">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <!-- jQuery FIRST -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @include('layouts.partials.styles')
    <style>
        #global-loader {
            position: fixed;
            left: 50%;
            /* top: 0; left: 0; right: 0; bottom: 0; */
            background: rgba(255, 255, 255, 0.8);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            text-align: center;
            margin: auto;

        }
        label.font-weight-bold {
    font-weight: bold !important;
}
    </style>
</head>

<body>
    <!-- Start Switcher -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="open-left-popup" aria-labelledby="offcanvasRightLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title text-default" id="offcanvasRightLabel">Upload</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="tab-content" id="nav-tabContent">
            </div>
        </div>
    </div>
    <!-- End Switcher -->


    <!-- Loader -->
    <!-- <div id="loader" >
	    <img src="../assets/images/media/loader.svg" alt="">
	</div> -->
    <!-- Loader -->
    @php
    $today = now()->format('Y-m-d');

    $goldRates = DB::table('gold_rates')->where('is_active', 1)
    ->where('rate_date', '<=', $today)
        ->whereIn('caret', [18,20, 21, 22, 24])
        ->orderByDesc('rate_date')
        ->distinct()
        ->pluck('rate_per_gram', 'caret')
        ->toArray();
        @endphp
        <div class="page">
            <!-- app-header -->
            @include('layouts.partials.header')
            <!-- /app-header -->
            <!-- Start::app-sidebar -->
            @include('layouts.partials.sidebar')
            <!-- End::app-sidebar -->

            <!-- Start::app-content -->
            <div class="main-content app-content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>
            <div id="global-loader" style="display:none;">
                <img src="{{asset('images/favicon1.png') }}" class="loader-img" alt="Loader">
            </div>
            <!-- <div id="global-loader" style="display:none;"> 
            <div class="text-center">
                <div class="lds-ripple">
                    <div></div>
                    <div></div>
                </div>
            </div>			
        </div> -->
            <!-- End::app-content -->
            <!-- Sidebar -->
            <!-- End Sidebar -->
            <!-- Footer Start -->
            @include('layouts.partials.footer')
            <!-- Footer End -->
        </div>
        <!-- Scroll To Top -->
        <div class="scrollToTop">
            <span class="arrow"><i class="fe fe-arrow-up"></i></span>
        </div>
        <div id="responsive-overlay"></div>
        <!-- Scroll To Top -->
        @include('layouts.partials.scripts')
        @yield('scripts')
        <!-- Start Message -->
        {{-- Success Message Toast --}}
        @php $message = false; @endphp
        @if (session('success'))
        @php $message = true; @endphp
        <div class="toast-container position-fixed top-0 end-0 p-3">
            <div id="successToast" class="toast colored-toast bg-success-transparent" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header bg-success text-fixed-white">
                    <i class="fe fe-bell"></i><strong class="me-auto">&nbsp;Success</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    {{ session('success') }}
                </div>
            </div>
        </div>
        @endif
        @if (session('error'))
        @php $message = true; @endphp
        <div class="toast-container position-fixed top-0 end-0 p-3">
            <div id="successToast" class="toast colored-toast bg-danger-transparent" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header bg-danger text-fixed-white">
                    <i class="fe fe-bell"></i><strong class="me-auto">&nbsp;Error</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    {{ session('error') }}
                </div>
            </div>
        </div>
        @endif
        {{-- Error Message Toast --}}
        @if ($errors->any())
        @php $message = true; @endphp
        <div class="toast-container position-fixed top-0 end-0 p-3">
            <div id="errorToast-data" class="toast colored-toast bg-danger-transparent" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header bg-danger text-fixed-white">
                    <i class="fe fe-bell"></i><strong class="me-auto">&nbsp;Error</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                @foreach ($errors->all() as $error)
                <div class="toast-body">{{ $error }}</div>
                @endforeach
            </div>
        </div>
        @endif
        {{-- Auto-show and Auto-hide Toasts --}}
        @if ($message)
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const successToastEl = document.getElementById('successToast');
                const errorToastEl = document.getElementById('errorToast-data');

                if (successToastEl) {
                    new bootstrap.Toast(successToastEl, {
                        autohide: true,
                        delay: 5000
                    }).show();
                }

                if (errorToastEl) {
                    new bootstrap.Toast(errorToastEl, {
                        autohide: true,
                        delay: 7000
                    }).show();
                }
            });
        </script>
        @endif
        <div class="toast-container position-fixed top-0 end-0 p-3">
            <div id="errorToast" class="toast colored-toast bg-danger-transparent fade hide" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header bg-danger text-fixed-white">
                    <i class="fe fe-bell"></i><strong class="me-auto">&nbsp;Error</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">Dynamic message display here!!</div>
            </div>
        </div>
        <!-- End Message -->
        <!-- Popup code start -->
        <div class="modal fade" id="exampleModalLg" tabindex="-1"
            aria-labelledby="exampleModalLgLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" id="show_information">
                    <div class="modal-body text-center">
                        <div class="modal-body text-center position-relative">
                            <div class="lds-facebook mx-auto">
                                <div></div>
                                <div></div>
                                <div></div>
                            </div>
                            <div class="position-absolute top-55 start-50 translate-middle fw-bold">
                                Loading...
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Popup code end -->
</body>

</html>