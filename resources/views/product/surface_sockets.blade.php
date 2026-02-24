@extends('layouts.app')

@section('content')
<section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
    <div class="auto-container">
        <div class="title-outer text-center">
            <h1 class="title">Surface Sockets</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li>Surface Sockets</li>
            </ul>
        </div>
    </div>
</section>

<section class="services-details">
    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
            <div class="col-xl-3 col-lg-3">
                @include('pages.partial.service_sidebar')
            </div>

            <!-- Content -->
            <div class="col-xl-9 col-lg-9">
                <div class="services-details__content">

                    <h3 class="mt-4">Surface Sockets</h3>

                    <p>
                        Surface sockets are non-modular wiring accessories designed for direct
                        surface mounting, providing safe and convenient power access without
                        the need for modular plates.
                    </p>

                    <p>
                        SM Switches surface sockets are manufactured using high-quality urea
                        and polycarbonate materials, ensuring secure connections, durability,
                        and reliable electrical performance.
                    </p>

                    <!-- ===== SERIES 1 ===== -->
                    <div class="content mt-40">
                        <h4 class="color1">A to Z Urea Series</h4>
                        <p>
                            A to Z Urea Series surface sockets are ideal for everyday electrical
                            usage, offering stable power connections and strong urea construction.
                        </p>

                        <div class="row clearfix">
                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/surface-switch/13.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>6A 2 Pin Socket</a></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/surface-switch/14.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>6A 5 Pin Socket</a></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/surface-switch/15.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>2 in 1 Socket (Multi Socket)</a></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/surface-switch/45.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>16A Multi Socket</a></h4>
                                    </div>
                                </div>
                            </div>

                     
                        </div>
                    </div>

                    <!-- ===== SERIES 2 ===== -->
                    <div class="content mt-40">
                        <h4 class="color1">Glare Urea Series</h4>
                        <p>
                            Glare Urea Series surface sockets feature a clean finish with
                            dependable electrical contact, suitable for homes and commercial spaces.
                        </p>

                        <div class="row clearfix">
                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/surface-switch/29.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>6A 2 Pin Socket</a></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/surface-switch/30.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>6A 5 Pin Socket</a></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/surface-switch/53.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>16A Multi Socket</a></h4>
                                    </div>
                                </div>
                            </div>

                       
                        </div>
                    </div>

                    <!-- ===== SERIES 3 ===== -->
                    <div class="content mt-40">
                        <h4 class="color1">ARIC Polycarbonate Series</h4>
                        <p>
                            ARIC Polycarbonate Series surface sockets are designed for heavy-duty
                            usage, offering enhanced strength and long service life.
                        </p>

                        <div class="row clearfix">
                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/surface-switch/39.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>6A 2 Pin Socket</a></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/surface-switch/40.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>6A 5 Pin Socket</a></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/surface-switch/54.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>16A Multi Socket</a></h4>
                                    </div>
                                </div>
                            </div>

                      
                        </div>
                    </div>

                    <!-- FEATURES & APPLICATIONS -->
                    <div class="row clearfix">
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="content mt-40">
                                <h3>Key Features</h3>
                                <ul class="list-style-two mb-0">
                                    <li><i class="fa fa-check-circle"></i>Strong and durable socket body construction</li>
                                    <li><i class="fa fa-check-circle"></i>Secure electrical contact for safe usage</li>
                                    <li><i class="fa fa-check-circle"></i>Designed for direct surface mounting</li>
                                    <li><i class="fa fa-check-circle"></i>Reliable performance for daily power needs</li>
                                    <li><i class="fa fa-check-circle"></i>Low maintenance and easy installation</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="content mt-40">
                                <h3>Applications</h3>
                                <ul class="list-style-two mb-0">
                                    <li><i class="fa fa-check-circle"></i>Residential homes and apartments</li>
                                    <li><i class="fa fa-check-circle"></i>Retail shops and commercial spaces</li>
                                    <li><i class="fa fa-check-circle"></i>Offices and workstations</li>
                                    <li><i class="fa fa-check-circle"></i>Electrical panels and service areas</li>
                                    <li><i class="fa fa-check-circle"></i>Surface wiring installations</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- TECHNICAL SPEC -->
                    <div class="content mt-40">
                        <h3>Technical Specifications</h3>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle">
                                <tbody>
                                    <tr><th>Product Type</th><td>Surface Sockets</td></tr>
                                    <tr><th>Mounting Type</th><td>Surface Mounted</td></tr>
                                    <tr><th>Current Rating</th><td>6 Amp</td></tr>
                                    <tr><th>Socket Type</th><td>2 Pin / 5 Pin / Switch Socket Combo</td></tr>
                                    <tr><th>Material</th><td>Urea / Polycarbonate</td></tr>
                                    <tr><th>Operating Voltage</th><td>220–240V AC</td></tr>
                                    <tr><th>Usage</th><td>Indoor</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- WHY CHOOSE -->
                    <div class="content mt-40">
                        <h3>Why Choose SM Switches – Surface Sockets</h3>
                        <ul class="list-style-two mb-0">
                            <li><i class="fa fa-check-circle"></i>High quality materials for safe power connections</li>
                            <li><i class="fa fa-check-circle"></i>Multiple surface socket series available</li>
                            <li><i class="fa fa-check-circle"></i>Trusted by electricians and installers</li>
                            <li><i class="fa fa-check-circle"></i>Designed for durability and everyday use</li>
                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
@endsection
