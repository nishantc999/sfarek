@extends('layouts.app')

@section('content')
<section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
    <div class="auto-container">
        <div class="title-outer text-center">
            <h1 class="title">Surface Dimmer & Regulator</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li>Surface Dimmer & Regulator</li>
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

                    <h3 class="mt-4">Surface Dimmer & Regulator</h3>

                    <p>
                        Surface dimmers and regulators are non-modular wiring accessories designed
                        for controlling light intensity and fan speed in surface-mounted electrical
                        installations without modular plates.
                    </p>

                    <p>
                        SM Switches surface dimmers and regulators are manufactured using quality
                        components to ensure smooth operation, durability, and consistent electrical
                        performance for everyday use.
                    </p>

                    <!-- ===== SERIES 1 ===== -->
                    <div class="content mt-40">
                        <h4 class="color1">A to Z Urea Series</h4>
                        <p>
                            A to Z Urea Series dimmers and regulators provide smooth control with
                            strong urea construction, suitable for residential and light commercial use.
                        </p>

                        <div class="row clearfix">
                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/surface-switch/19.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>Switch Type Fan Dimmer</a></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/surface-switch/20.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>4 Step Regulator Switch Type</a></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/surface-switch/21.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>4 Step Regulator Socket Type</a></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ===== SERIES 2 ===== -->
                    <div class="content mt-40">
                        <h4 class="color1">Glare Urea Series</h4>
                        <p>
                            Glare Urea Series dimmers and regulators feature a clean appearance
                            with reliable control performance for homes and offices.
                        </p>

                        <div class="row clearfix">
                               <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/surface-switch/31.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>Switch Type Fan Dimmer</a></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/surface-switch/32.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>4 Step Regulator Switch Type</a></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/surface-switch/33.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>4 Step Regulator Socket Type</a></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ===== SERIES 3 ===== -->
                    <div class="content mt-40">
                        <h4 class="color1">ARIC Polycarbonate Series</h4>
                        <p>
                            ARIC Polycarbonate Series dimmers and regulators are built for enhanced
                            durability, offering long service life and smooth control operation.
                        </p>

                        <div class="row clearfix">
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/surface-switch/58.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>Switch Type Fan Dimmer</a></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/surface-switch/57.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>4 Step Regulator Switch Type</a></h4>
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
                                    <li><i class="fa fa-check-circle"></i>Smooth and precise fan speed control</li>
                                    <li><i class="fa fa-check-circle"></i>Reliable light dimming performance</li>
                                    <li><i class="fa fa-check-circle"></i>Durable internal components</li>
                                    <li><i class="fa fa-check-circle"></i>Designed for surface mounting installations</li>
                                    <li><i class="fa fa-check-circle"></i>Low maintenance and easy operation</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="content mt-40">
                                <h3>Applications</h3>
                                <ul class="list-style-two mb-0">
                                    <li><i class="fa fa-check-circle"></i>Residential homes and apartments</li>
                                    <li><i class="fa fa-check-circle"></i>Offices and commercial spaces</li>
                                    <li><i class="fa fa-check-circle"></i>Hotels and guest rooms</li>
                                    <li><i class="fa fa-check-circle"></i>Surface wiring installations</li>
                                    <li><i class="fa fa-check-circle"></i>Light and fan control points</li>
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
                                    <tr><th>Product Type</th><td>Surface Dimmer & Regulator</td></tr>
                                    <tr><th>Mounting Type</th><td>Surface Mounted</td></tr>
                                    <tr><th>Control Type</th><td>Fan Regulator / Light Dimmer</td></tr>
                                    <tr><th>Material</th><td>Urea / Polycarbonate</td></tr>
                                    <tr><th>Operating Voltage</th><td>220–240V AC</td></tr>
                                    <tr><th>Application</th><td>Indoor</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- WHY CHOOSE -->
                    <div class="content mt-40">
                        <h3>Why Choose SM Switches – Surface Dimmer & Regulator</h3>
                        <ul class="list-style-two mb-0">
                            <li><i class="fa fa-check-circle"></i>Smooth and reliable control performance</li>
                            <li><i class="fa fa-check-circle"></i>Manufactured using quality-tested components</li>
                            <li><i class="fa fa-check-circle"></i>Multiple surface series available</li>
                            <li><i class="fa fa-check-circle"></i>Trusted by electricians and installers</li>
                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
@endsection
