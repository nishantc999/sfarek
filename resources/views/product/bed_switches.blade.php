@extends('layouts.app')

@section('content')
<section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
    <div class="auto-container">
        <div class="title-outer text-center">
            <h1 class="title">Bed Switches</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li>Bed Switches</li>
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

                    <h3 class="mt-4">Bed Switches</h3>

                    <p>
                        Bed switches are compact electrical accessories designed for
                        convenient control of lighting and appliances from bedside
                        or nearby locations.
                    </p>

                    <p>
                        SM Switches bed switches are manufactured using quality
                        insulating materials to ensure safety, smooth operation,
                        and long-lasting performance in daily use.
                    </p>

                    <!-- ===== SERIES ===== -->
                    <div class="content mt-40">
                        <h4 class="color1">Available Bed Switch Variants</h4>
                        <p>
                            SM Switches offers multiple bed switch designs to suit
                            different installation needs and usage preferences.
                        </p>

                        <div class="row clearfix">

                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/bed-switches/hero.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>Hero Bed Switch</a></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/bed-switches/king.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>King Bed Switch</a></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/bed-switches/kia.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>Kia Bed Switch</a></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/bed-switches/pansy.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>Pansy Bed Switch</a></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/bed-switches/pansy.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>Bed Bell Push Hero</a></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/bed-switches/pansy.png') }}" alt="">
                                    </div>
                                    <div class="content">
                                        <h4><a>Bed Bell Push Kia</a></h4>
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
                                    <li><i class="fa fa-check-circle"></i>Compact and space-saving design</li>
                                    <li><i class="fa fa-check-circle"></i>Smooth and reliable switching operation</li>
                                    <li><i class="fa fa-check-circle"></i>Manufactured using quality insulating materials</li>
                                    <li><i class="fa fa-check-circle"></i>Designed for safe bedside usage</li>
                                    <li><i class="fa fa-check-circle"></i>Long service life with minimal maintenance</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="content mt-40">
                                <h3>Applications</h3>
                                <ul class="list-style-two mb-0">
                                    <li><i class="fa fa-check-circle"></i>Bedroom lighting control</li>
                                    <li><i class="fa fa-check-circle"></i>Hotels and guest rooms</li>
                                    <li><i class="fa fa-check-circle"></i>Hospitals and healthcare facilities</li>
                                    <li><i class="fa fa-check-circle"></i>Residential bedside installations</li>
                                    <li><i class="fa fa-check-circle"></i>Low-power appliance control</li>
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
                                    <tr><th>Product Type</th><td>Bed Switches</td></tr>
                                    <tr><th>Mounting Type</th><td>Surface Mounted</td></tr>
                                    <tr><th>Switch Type</th><td>On / Off</td></tr>
                                    <tr><th>Material</th><td>Urea / Polycarbonate</td></tr>
                                    <tr><th>Application</th><td>Indoor Electrical Use</td></tr>
                                    <tr><th>Usage</th><td>Residential & Commercial</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- WHY CHOOSE -->
                    <div class="content mt-40">
                        <h3>Why Choose SM Switches – Bed Switches</h3>
                        <ul class="list-style-two mb-0">
                            <li><i class="fa fa-check-circle"></i>Designed for convenient bedside control</li>
                            <li><i class="fa fa-check-circle"></i>Manufactured with quality-tested materials</li>
                            <li><i class="fa fa-check-circle"></i>Reliable performance for daily use</li>
                            <li><i class="fa fa-check-circle"></i>Trusted by electricians and interior installers</li>
                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
@endsection
