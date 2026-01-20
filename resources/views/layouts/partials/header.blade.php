<!-- app-header -->
<header class="app-header">
    <!-- Start::main-header-container -->
    <div class="main-header-container container-fluid">
        <!-- Start::header-content-left -->
        <div class="header-content-left">
            <!-- Start::header-element -->
            <div class="header-element  d-flex align-items-center">
                <div class="horizontal-logo">
                    <a href="{{ route('dashboard') }}" class="header-logo">
                        <img src="{{asset('images/logo1.png') }}" alt="logo" class="desktop-logo">
                    </a>
                </div>
            </div>
            <!-- End::header-element -->
            <!-- Start::header-element -->
            <div class="header-element">
                <!-- Start::header-link -->
                <a aria-label="Hide Sidebar"
                    class="sidemenu-toggle header-link animated-arrow hor-toggle horizontal-navtoggle"
                    data-bs-toggle="sidebar" href="javascript:void(0);"><span></span></a>
                <!-- End::header-link -->
            </div>
            <!-- End::header-element -->
        </div>
        <!-- End::header-content-left -->
        <!-- Start::header-content-right -->
        <div class="header-content-right">
            <!-- Start::header-element -->

            <div class="header-element header-search">
                <div class="alert text-white">
                    <strong class="text-black">Today's Gold Rates (per gram):</strong><br>
                    24K:
                    @if(!empty($goldRates[24]))
                    ₹{{ number_format($goldRates[24]) }}
                    @else
                    <span class="text-danger">NA</span>
                    @endif
                    |

                    22K:
                    @if(!empty($goldRates[22]))
                    ₹{{ number_format($goldRates[22]) }}
                    @else
                    <span class="text-danger">NA</span>
                    @endif
                    |

                    21K:
                    @if(!empty($goldRates[21]))
                    ₹{{ number_format($goldRates[21]) }}
                    @else
                    <span class="text-danger">NA</span>
                    @endif
                    |

                    20K:
                    @if(!empty($goldRates[20]))
                    ₹{{ number_format($goldRates[20]) }}
                    @else
                    <span class="text-danger">NA</span>
                    @endif
                    |

                    18K:
                    @if(!empty($goldRates[18]))
                    ₹{{ number_format($goldRates[18]) }}
                    @else
                    <span class="text-danger">NA</span>
                    @endif
                </div>

            </div>
            <!-- End::header-element -->
            <!-- Start::header-element -->

            <!-- End::header-element -->
            <!-- Start::header-element -->
            <div class="header-element">
                <!-- Start::header-link|dropdown-toggle -->
                <a href="javascript:void(0);" class="header-link  dropdown-toggle" id="mainHeaderProfile"
                    data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                    <div class="d-flex align-items-center">
                        <div>
                            <i class="fa fa-user-circle fs-25" aria-hidden="true"></i>
                        </div>
                    </div>
                </a>
                <!-- End::header-link|dropdown-toggle -->
                <div class="main-header-dropdown dropdown-menu pt-0 overflow-hidden header-profile-dropdown dropdown-menu-end"
                    aria-labelledby="mainHeaderProfile">
                    <div class="header-navheading">
                        <h6 class="main-notification-title">{{ Auth::user()->name }}</h6>
                        <p class="main-notification-text">{{ ucwords(str_replace('_', ' ', Auth::user()->role)) }}</p>
                        <p class="main-notification-text">{{ Auth::user()->email }}</p>
                    </div>


                    <a class="dropdown-item fs-13 text-wrap" href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                        <i class="fe fe-power fs-15 me-2 d-inline-flex"></i> Sign Out
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
        <!-- End::header-content-right -->
    </div>
    <!-- End::main-header-container -->
</header>


<!-- /app-header -->