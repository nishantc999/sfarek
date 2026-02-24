@extends('layouts.app')

@section('content')

<section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
    <div class="auto-container">
        <div class="title-outer text-center">
            <h1 class="title"> Modular Dimmers & Regulators</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li> Modular Dimmers & Regulators</li>
            </ul>
        </div>
    </div>
</section>

<section class="services-details">
    <div class="container-fluid">
        <div class="row">

            <div class="col-xl-3 col-lg-3">
                @include('pages.partial.service_sidebar')
            </div>

            <div class="col-xl-9 col-lg-9">
                <div class="services-details__content">

                    <h3 class="mt-4"> Modular Dimmers & Regulators</h3>

                    <p>
                        SM Switches dimmers and regulators are designed to provide smooth,
                        precise control over fan speed and lighting intensity in modern
                        electrical installations.
                    </p>

                    <p>
                        Built for reliable performance and long service life, these products
                        ensure comfortable operation, energy efficiency, and compatibility
                        with modular switch systems.
                    </p>

                    <div class="content mt-40">
                        <div class="text">
                            <h3>Available Options</h3>
                            <h4 class="color1">Modular Dimmer & Regulator Series</h4>
                            <p>
                                This range includes fan dimmers and step regulators designed
                                for stable performance and consistent speed control in daily use.
                            </p>
                        </div>

                        <div class="row clearfix">

                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/dimmers-regulators/300w-dimmer.png') }}"
                                             alt="300W Fan Dimmer">
                                    </div>
                                    <div class="content">
                                        <h4><a>300W Fan Dimmer</a></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/dimmers-regulators/300w-dimmer.png') }}"
                                             alt="400W Fan Dimmer">
                                    </div>
                                    <div class="content">
                                        <h4><a>400W Fan Dimmer</a></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/dimmers-regulators/4-step-regulator.png') }}"
                                             alt="4 Step Regulator">
                                    </div>
                                    <div class="content">
                                        <h4><a>4 Step Regulator</a></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/dimmers-regulators/5-step-regulator.png') }}"
                                             alt="5 Step Regulator">
                                    </div>
                                    <div class="content">
                                        <h4><a>5 Step Regulator</a></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/dimmers-regulators/5-step-regulator.png') }}"
                                             alt="7 Step Regulator">
                                    </div>
                                    <div class="content">
                                        <h4><a>7 Step Regulator</a></h4>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="row clearfix">
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="content mt-40">
                                <h3>Key Features</h3>
                                <ul class="list-style-two mb-0">
                                    <li><i class="fa fa-check-circle"></i>Smooth and stable fan speed control</li>
                                    <li><i class="fa fa-check-circle"></i>Designed for consistent electrical performance</li>
                                    <li><i class="fa fa-check-circle"></i>Compatible with modular switch plates</li>
                                    <li><i class="fa fa-check-circle"></i>Durable construction for long service life</li>
                                    <li><i class="fa fa-check-circle"></i>Easy installation and user-friendly operation</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="content mt-40">
                                <h3>Applications</h3>
                                <ul class="list-style-two mb-0">
                                    <li><i class="fa fa-check-circle"></i>Residential ceiling fan control</li>
                                    <li><i class="fa fa-check-circle"></i>Home and office lighting systems</li>
                                    <li><i class="fa fa-check-circle"></i>Commercial interiors and workspaces</li>
                                    <li><i class="fa fa-check-circle"></i>Hotels and hospitality environments</li>
                                    <li><i class="fa fa-check-circle"></i>Modern modular electrical installations</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="content mt-40">
                        <h3>Technical Specifications</h3>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle">
                                <tr>
                                    <th>Product Type</th>
                                    <td>Dimmers & Regulators</td>
                                </tr>
                                <tr>
                                    <th>Power Rating</th>
                                    <td>300W / 400W</td>
                                </tr>
                                <tr>
                                    <th>Control Type</th>
                                    <td>Step Regulator / Fan Dimmer</td>
                                </tr>
                                <tr>
                                    <th>Mounting Type</th>
                                    <td>Modular</td>
                                </tr>
                                <tr>
                                    <th>Usage</th>
                                    <td>Residential & Commercial</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="content mt-40">
                        <h3>Why Choose SM Switches – Dimmers & Regulators</h3>
                        <ul class="list-style-two mb-0">
                            <li><i class="fa fa-check-circle"></i>Trusted brand for reliable fan control solutions</li>
                            <li><i class="fa fa-check-circle"></i>Designed for smooth performance and long life</li>
                            <li><i class="fa fa-check-circle"></i>Compatible with modern modular electrical systems</li>
                            <li><i class="fa fa-check-circle"></i>Preferred by electricians and installers</li>
                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection
