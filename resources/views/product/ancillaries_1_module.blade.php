@extends('layouts.app')

@section('content')

<section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
    <div class="auto-container">
        <div class="title-outer text-center">
            <h1 class="title">Modular Ancillaries (1 Module)</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li>Modular Ancillaries (1 Module)</li>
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

                    <h3 class="mt-4">Modular Ancillaries (1 Module)</h3>

                    <p>
                        SM Switches modular ancillaries (1 module) are designed to complement
                        modern modular switch systems by providing essential electrical
                        accessories in a compact and uniform form factor.
                    </p>

                    <p>
                        These products help achieve neat wiring, improved functionality,
                        and a clean finish across residential and commercial electrical
                        installations while maintaining safety and compatibility.
                    </p>

                    <div class="content mt-40">
                        <div class="text">
                            <h3>Available Options</h3>
                            <h4 class="color1">1 Module Ancillary Series</h4>
                            <p>
                                The 1 module ancillary range includes essential low-load
                                and utility accessories used alongside modular switches
                                for communication, indication, and blanking purposes.
                            </p>
                        </div>

                        <div class="row clearfix">

                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/ancillaries-1m/indicator.png') }}"
                                            alt="Indicator">
                                    </div>
                                    <div class="content">
                                        <h4><a>Indicator</a></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/ancillaries-1m/indicator-window.png') }}"
                                            alt="Indicator Window">
                                    </div>
                                    <div class="content">
                                        <h4><a>Indicator Window</a></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/ancillaries-1m/cable-tv.png') }}"
                                            alt="Cable TV Socket">
                                    </div>
                                    <div class="content">
                                        <h4><a>Cable TV Socket</a></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/ancillaries-1m/telephone-jack.png') }}"
                                            alt="Telephone Jack">
                                    </div>
                                    <div class="content">
                                        <h4><a>Telephone Jack (2 Line)</a></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/ancillaries-1m/blank-plate.png') }}"
                                            alt="Blank Plate">
                                    </div>
                                    <div class="content">
                                        <h4><a>Blank Plate</a></h4>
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
                                    <li><i class="fa fa-check-circle"></i>Compact one-module design for clean installations</li>
                                    <li><i class="fa fa-check-circle"></i>Compatible with standard modular plates</li>
                                    <li><i class="fa fa-check-circle"></i>High-quality insulating materials</li>
                                    <li><i class="fa fa-check-circle"></i>Ensures neat wiring and professional finish</li>
                                    <li><i class="fa fa-check-circle"></i>Durable construction for long-term use</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="content mt-40">
                                <h3>Applications</h3>
                                <ul class="list-style-two mb-0">
                                    <li><i class="fa fa-check-circle"></i>Residential electrical switch boards</li>
                                    <li><i class="fa fa-check-circle"></i>Commercial offices and retail spaces</li>
                                    <li><i class="fa fa-check-circle"></i>Hotels and institutional buildings</li>
                                    <li><i class="fa fa-check-circle"></i>Communication and indicator circuits</li>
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
                                    <td>Modular Ancillaries (1 Module)</td>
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
                        <h3>Why Choose SM Switches</h3>
                        <ul class="list-style-two mb-0">
                            <li><i class="fa fa-check-circle"></i>Trusted brand for modular electrical products</li>
                            <li><i class="fa fa-check-circle"></i>Consistent quality and reliable performance</li>
                            <li><i class="fa fa-check-circle"></i>Wide range of compatible modular accessories</li>
                            <li><i class="fa fa-check-circle"></i>Designed to meet professional installation standards</li>
                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection
