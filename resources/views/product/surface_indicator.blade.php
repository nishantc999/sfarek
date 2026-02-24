@extends('layouts.app')

@section('content')
<section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
    <div class="auto-container">
        <div class="title-outer text-center">
            <h1 class="title">Surface Indicator</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li>Surface Indicator</li>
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

                    <h3 class="mt-4">Surface Indicator</h3>

                    <p>
                        Surface indicators are non-modular wiring accessories used to indicate
                        power availability or circuit status in surface-mounted electrical
                        installations without modular plates.
                    </p>

                    <p>
                        SM Switches surface indicators are designed for clear visibility,
                        reliable performance, and long service life in residential and
                        commercial electrical applications.
                    </p>

                    <!-- ===== SERIES 1 ===== -->
                    <div class="content mt-40">
                        <h4 class="color1">A to Z Urea Series</h4>
                        <p>
                            A to Z Urea Series surface indicators are designed for everyday
                            electrical use, offering clear illumination and durable urea construction.
                        </p>

                        <div class="row clearfix">
                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/surface-switch/59.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>Indicator</a></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ===== SERIES 2 ===== -->
                    <div class="content mt-40">
                        <h4 class="color1">Glare Urea Series</h4>
                        <p>
                            Glare Urea Series indicators feature a clean finish with consistent
                            illumination, suitable for homes and commercial environments.
                        </p>

                        <div class="row clearfix">
                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/surface-switch/60.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>Indicator</a></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ===== SERIES 3 ===== -->
                    <div class="content mt-40">
                        <h4 class="color1">ARIC Polycarbonate Series</h4>
                        <p>
                            ARIC Polycarbonate Series surface indicators are built for enhanced
                            durability, offering long-lasting illumination and safe operation.
                        </p>

                        <div class="row clearfix">
                            <div class="product-block col-lg-6 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/surface-switch/flat.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>Flat Indicator</a></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="product-block col-lg-6 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/surface-switch/e.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>Elipse Indicator</a></h4>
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
                                    <li><i class="fa fa-check-circle"></i>Clear visual indication of power status</li>
                                    <li><i class="fa fa-check-circle"></i>Reliable illumination performance</li>
                                    <li><i class="fa fa-check-circle"></i>Durable internal components</li>
                                    <li><i class="fa fa-check-circle"></i>Designed for surface mounting installations</li>
                                    <li><i class="fa fa-check-circle"></i>Low power consumption</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="content mt-40">
                                <h3>Applications</h3>
                                <ul class="list-style-two mb-0">
                                    <li><i class="fa fa-check-circle"></i>Electrical panels and switch boards</li>
                                    <li><i class="fa fa-check-circle"></i>Residential and commercial wiring</li>
                                    <li><i class="fa fa-check-circle"></i>Power status indication points</li>
                                    <li><i class="fa fa-check-circle"></i>Surface wiring installations</li>
                                    <li><i class="fa fa-check-circle"></i>Utility and service areas</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- TECHNICAL SPECIFICATIONS -->
                    <div class="content mt-40">
                        <h3>Technical Specifications</h3>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle">
                                <tbody>
                                    <tr><th>Product Type</th><td>Surface Indicator</td></tr>
                                    <tr><th>Mounting Type</th><td>Surface Mounted</td></tr>
                                    <tr><th>Indicator Type</th><td>Neon Indicator</td></tr>
                                    <tr><th>Material</th><td>Urea / Polycarbonate</td></tr>
                                    <tr><th>Operating Voltage</th><td>220–240V AC</td></tr>
                                    <tr><th>Application</th><td>Indoor</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- WHY CHOOSE -->
                    <div class="content mt-40">
                        <h3>Why Choose SM Switches – Surface Indicator</h3>
                        <ul class="list-style-two mb-0">
                            <li><i class="fa fa-check-circle"></i>Clear and reliable power indication</li>
                            <li><i class="fa fa-check-circle"></i>Manufactured using quality-tested components</li>
                            <li><i class="fa fa-check-circle"></i>Available across multiple surface series</li>
                            <li><i class="fa fa-check-circle"></i>Trusted by electricians and installers</li>
                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
@endsection
