@extends('layouts.app')

@section('content')

<section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
    <div class="auto-container">
        <div class="title-outer text-center">
            <h1 class="title">Miniature Circuit Breakers (MCB)</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li>MCB</li>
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

                    <h3 class="mt-4">Miniature Circuit Breakers (MCB)</h3>

                    <p>
                        SM Switches miniature circuit breakers are designed to protect
                        electrical circuits from overloads and short circuits, ensuring
                        safety and reliability in residential and commercial installations.
                    </p>

                    <p>
                        These protection devices automatically interrupt power flow during
                        fault conditions, helping prevent equipment damage, electrical fires,
                        and operational hazards.
                    </p>

                    <div class="content mt-40">
                        <div class="text">
                            <h3>Available Options</h3>
                            <h4 class="color1">MCB Protection Series</h4>
                            <p>
                                The MCB range includes single pole and double pole circuit
                                breakers designed for effective circuit protection across
                                various electrical load conditions.
                            </p>
                        </div>

                        <div class="row clearfix">

                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/mcb/sp-mcb.png') }}"
                                             alt="SP MCB">
                                    </div>
                                    <div class="content">
                                        <h4><a>Single Pole MCB</a></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/mcb/dp-mcb.png') }}"
                                             alt="DP MCB">
                                    </div>
                                    <div class="content">
                                        <h4><a>Double Pole MCB</a></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/mcb/screw-type-mcb.png') }}"
                                             alt="Screw Type MCB">
                                    </div>
                                    <div class="content">
                                        <h4><a>Single Pole Screw Type MCB</a></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/mcb/screw-type-mcb2.png') }}"
                                             alt="Screw Type MCB">
                                    </div>
                                    <div class="content">
                                        <h4><a>Double Pole Screw Type MCB</a></h4>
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
                                    <li><i class="fa fa-check-circle"></i>Protects circuits from overloads and short circuits</li>
                                    <li><i class="fa fa-check-circle"></i>Quick tripping mechanism for enhanced safety</li>
                                    <li><i class="fa fa-check-circle"></i>Reliable performance under varying load conditions</li>
                                    <li><i class="fa fa-check-circle"></i>Compact modular design for easy installation</li>
                                    <li><i class="fa fa-check-circle"></i>Durable construction for long service life</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="content mt-40">
                                <h3>Applications</h3>
                                <ul class="list-style-two mb-0">
                                    <li><i class="fa fa-check-circle"></i>Residential electrical distribution boards</li>
                                    <li><i class="fa fa-check-circle"></i>Commercial buildings and offices</li>
                                    <li><i class="fa fa-check-circle"></i>Industrial control panels</li>
                                    <li><i class="fa fa-check-circle"></i>Power distribution and protection systems</li>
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
                                    <td>Miniature Circuit Breaker (MCB)</td>
                                </tr>
                                <tr>
                                    <th>Pole Type</th>
                                    <td>Single Pole / Double Pole</td>
                                </tr>
                                <tr>
                                    <th>Mounting Type</th>
                                    <td>DIN Rail / Modular</td>
                                </tr>
                                <tr>
                                    <th>Application</th>
                                    <td>Circuit protection</td>
                                </tr>
                                <tr>
                                    <th>Usage</th>
                                    <td>Residential & Commercial</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="content mt-40">
                        <h3>Why Choose SM Switches – MCB</h3>
                        <ul class="list-style-two mb-0">
                            <li><i class="fa fa-check-circle"></i>Trusted brand for electrical safety and protection</li>
                            <li><i class="fa fa-check-circle"></i>Designed for reliable circuit interruption performance</li>
                            <li><i class="fa fa-check-circle"></i>Manufactured using quality components and standards</li>
                            <li><i class="fa fa-check-circle"></i>Preferred by electricians and electrical professionals</li>
                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection
