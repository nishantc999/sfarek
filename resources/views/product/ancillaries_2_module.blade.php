@extends('layouts.app')

@section('content')

<section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
    <div class="auto-container">
        <div class="title-outer text-center">
            <h1 class="title">Modular Ancillaries (2 Module)</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li>Modular Ancillaries (2 Module)</li>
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

                    <h3 class="mt-4">Modular Ancillaries (2 Module)</h3>

                    <p>
                        SM Switches modular ancillaries (2 module) are designed to provide
                        extended functionality in modular electrical switch boards,
                        supporting power, control, and utility applications.
                    </p>

                    <p>
                        These products are commonly used where additional space is required
                        for accessories such as charging units, lamp holders, and motor
                        control devices, ensuring safe and organized installations.
                    </p>

                    <div class="content mt-40">
                        <div class="text">
                            <h3>Available Options</h3>
                            <h4 class="color1">2 Module Ancillary Series</h4>
                            <p>
                                The 2 module ancillary range includes functional accessories
                                designed to integrate seamlessly with modular switch systems
                                for enhanced usability and performance.
                            </p>
                        </div>

                        <div class="row clearfix">

                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/ancillaries-2m/lamp-holder.png') }}"
                                             alt="Modular Lamp Holder">
                                    </div>
                                    <div class="content">
                                        <h4><a>Modular Lamp Holder</a></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/ancillaries-2m/motor-starter.png') }}"
                                             alt="Motor Starter">
                                    </div>
                                    <div class="content">
                                        <h4><a>Motor Starter</a></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/ancillaries-2m/usb-charger.png') }}"
                                             alt="USB Mobile Charger">
                                    </div>
                                    <div class="content">
                                        <h4><a>USB Mobile Charger</a></h4>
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
                                    <li><i class="fa fa-check-circle"></i>Designed for extended modular functionality</li>
                                    <li><i class="fa fa-check-circle"></i>Supports power, lighting, and control accessories</li>
                                    <li><i class="fa fa-check-circle"></i>Compatible with standard modular plates</li>
                                    <li><i class="fa fa-check-circle"></i>High-quality insulating materials for safety</li>
                                    <li><i class="fa fa-check-circle"></i>Durable construction for long service life</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="content mt-40">
                                <h3>Applications</h3>
                                <ul class="list-style-two mb-0">
                                    <li><i class="fa fa-check-circle"></i>Residential modular switch boards</li>
                                    <li><i class="fa fa-check-circle"></i>Commercial offices and retail spaces</li>
                                    <li><i class="fa fa-check-circle"></i>Hotels and institutional buildings</li>
                                    <li><i class="fa fa-check-circle"></i>Power extension and control points</li>
                                    <li><i class="fa fa-check-circle"></i>Modern electrical installations</li>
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
                                    <td>Modular Ancillaries (2 Module)</td>
                                </tr>
                                <tr>
                                    <th>Mounting Type</th>
                                    <td>Modular</td>
                                </tr>
                                <tr>
                                    <th>Application</th>
                                    <td>Indoor electrical installations</td>
                                </tr>
                                <tr>
                                    <th>Material</th>
                                    <td>High-quality insulating material</td>
                                </tr>
                                <tr>
                                    <th>Usage</th>
                                    <td>Residential & Commercial</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="content mt-40">
                        <h3>Why Choose SM Switches – Modular Ancillaries (2 Module)</h3>
                        <ul class="list-style-two mb-0">
                            <li><i class="fa fa-check-circle"></i>Trusted manufacturer of modular electrical accessories</li>
                            <li><i class="fa fa-check-circle"></i>Designed for safe and reliable everyday usage</li>
                            <li><i class="fa fa-check-circle"></i>Wide compatibility with SM Switches modular systems</li>
                            <li><i class="fa fa-check-circle"></i>Preferred by electricians for clean installations</li>
                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection
