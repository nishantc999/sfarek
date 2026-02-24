@extends('layouts.app')

@section('content')
    <section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
        <div class="auto-container">
            <div class="title-outer text-center">
                <h1 class="title">MCB, RCCB & Protection Devices</h1>
                <ul class="page-breadcrumb">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li>MCB & Protection Devices</li>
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

                        <img src="{{ asset('images/products/mcb/cover.png') }}" alt="">
                        <h3 class="mt-4">MCB, RCCB & Electrical Protection Devices</h3>

                        <p>
                            SM Switches offers a complete range of electrical protection devices including
                            MCBs, RCCBs, Isolators, Changeovers, and Home Care units designed to ensure
                            maximum safety, reliability, and efficient power control.
                        </p>

                        <p>
                            These devices protect electrical circuits from overloads, short circuits,
                            earth leakage, and ensure safe isolation during maintenance.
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
                                            <img src="{{ asset('images/products/mcb/mcb1.png') }}" alt="SP MCB">
                                        </div>
                                        <div class="content">
                                            <h4><a>Single Pole MCB</a></h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/mcb/mcb2.png') }}" alt="DP MCB">
                                        </div>
                                        <div class="content">
                                            <h4><a>Double Pole MCB</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/mcb/mcb3.png') }}" alt="DP MCB">
                                        </div>
                                        <div class="content">
                                            <h4><a>Three Pole MCB</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/mcb/mcb4.png') }}" alt="DP MCB">
                                        </div>
                                        <div class="content">
                                            <h4><a>Four Pole MCB</a></h4>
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
                                            <h4><a>Screw Type MCB</a></h4>
                                             <p>Available in SP, DP configurations.</p>
                                        </div>
                                    </div>
                                </div>
                        <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/mcb/mcb.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>MODULE MCB</a></h4>
                                            {{-- <p>Available in SP, DP, TP and FP configurations.</p> --}}
                                            <p>Available in SP, DP configurations.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ================= SERIES ================= -->
                        <div class="content mt-40">
                         <div class="text">
                                <h4 class="color1">RCCB ,Isolator, Changeover & Home Care</h4>
                                <p>
                                    The RCCB, Isolator, Changeover & Home Care range includes
                                    essential protection devices designed for enhanced safety
                                    and operational control in residential and commercial settings.
                                </p>
                            </div>

                            <div class="row clearfix">

                                {{-- <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/mcb/mcb.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>MCB</a></h4>
                                            <p>Available in SP, DP, TP and FP configurations.</p>
                                        </div>
                                    </div>
                                </div> --}}

                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/mcb/rccb.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>RCCB</a></h4>
                                            <p>Available in DP and FP configurations.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/mcb/Untitled-187.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Isolator</a></h4>
                                            <p>Available in DP and FP configurations.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/mcb/Untitled-188.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Changeover Switch</a></h4>
                                            <p>Available in DP and FP configurations.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/mcb/Untitled-189.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Home Care</a></h4>
                                            <p>Available in DP configurations.</p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- ================= FEATURES & APPLICATIONS ================= -->
                        <div class="row clearfix">
                            <div class="col-lg-6 col-md-6 col-sm-12 column">
                                <div class="content mt-40">
                                    <h3>Key Features</h3>
                                    <ul class="list-style-two mb-0">
                                        <li><i class="fa fa-check-circle"></i>Fast and reliable circuit protection</li>
                                        <li><i class="fa fa-check-circle"></i>High breaking capacity and accuracy</li>
                                        <li><i class="fa fa-check-circle"></i>Durable construction with long life</li>
                                        <li><i class="fa fa-check-circle"></i>Easy installation and maintenance</li>
                                        <li><i class="fa fa-check-circle"></i>Complies with safety standards</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-12 column">
                                <div class="content mt-40">
                                    <h3>Applications</h3>
                                    <ul class="list-style-two mb-0">
                                        <li><i class="fa fa-check-circle"></i>Residential electrical panels</li>
                                        <li><i class="fa fa-check-circle"></i>Commercial buildings and offices</li>
                                        <li><i class="fa fa-check-circle"></i>Industrial distribution systems</li>
                                        <li><i class="fa fa-check-circle"></i>Main and sub-distribution boards</li>
                                        <li><i class="fa fa-check-circle"></i>Power backup and changeover systems</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- ================= TECHNICAL SPEC ================= -->
                        <div class="content mt-40">
                            <h3>Technical Specifications</h3>

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped align-middle">
                                    <tbody>
                                        <tr>
                                            <th>Product Type</th>
                                            <td>MCB, RCCB, Isolator & Changeover</td>
                                        </tr>
                                        <tr>
                                            <th>Current Rating</th>
                                            <td>6A to 63A (Variant Dependent)</td>
                                        </tr>
                                        <tr>
                                            <th>Pole Type</th>
                                            <td>SP / DP / TP / FP</td>
                                        </tr>
                                        <tr>
                                            <th>Operating Voltage</th>
                                            <td>220–415V AC</td>
                                        </tr>
                                        <tr>
                                            <th>Mounting</th>
                                            <td>DIN Rail Mounted</td>
                                        </tr>
                                        <tr>
                                            <th>Application</th>
                                            <td>Electrical Protection & Distribution</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- ================= WHY CHOOSE ================= -->
                        <div class="content mt-40">
                            <h3>Why Choose SM Switches – MCB & Protection Devices</h3>
                            <ul class="list-style-two mb-0">
                                <li><i class="fa fa-check-circle"></i>Strict quality and safety testing</li>
                                <li><i class="fa fa-check-circle"></i>Wide range for all protection needs</li>
                                <li><i class="fa fa-check-circle"></i>Trusted by electricians and contractors</li>
                                <li><i class="fa fa-check-circle"></i>Reliable performance and long service life</li>
                            </ul>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
