@extends('layouts.app')

@section('content')
    <section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
        <div class="auto-container">
            <div class="title-outer text-center">
                <h1 class="title">Surface Switch Socket Combined</h1>
                <ul class="page-breadcrumb">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li>Surface Switch Socket Combined</li>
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

                        <h3 class="mt-4">Surface Switch Socket Combined</h3>

                        <p>
                            Surface switch socket combined units are non-modular wiring accessories
                            designed to provide switching and socket functionality in a single
                            surface-mounted unit without modular plates.
                        </p>

                        <p>
                            SM Switches combined units are ideal for space-saving installations,
                            offering safe power access with reliable switching performance in
                            residential and commercial electrical setups.
                        </p>

                        <!-- ===== SERIES 1 ===== -->
                        <div class="content mt-40">
                            <h4 class="color1">A to Z Urea Series</h4>
                            <p>
                                A to Z Urea Series combined switch socket units are designed for
                                everyday electrical usage, featuring durable urea construction
                                and stable electrical connections.
                            </p>

                            <div class="row clearfix">
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/surface-switch/24.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>6 & 16A Switch Socket Combined</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/surface-switch/25.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>6 & 16A Switch Socket Combined With Box</a></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ===== SERIES 2 ===== -->
                        <div class="content mt-40">
                            <h4 class="color1">Glare Urea Series</h4>
                            <p>
                                Glare Urea Series combined units offer a clean appearance with
                                reliable switching and socket functionality for homes and
                                commercial environments.
                            </p>

                          <div class="row clearfix">
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/surface-switch/55.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>6 & 16A Switch Socket Combined</a></h4>
                                        </div>
                                    </div>
                                </div>
                                {{-- <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/surface-switch/glare-combined.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>6 & 16A Switch Socket Combined With Box</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/surface-switch/glare-combined.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>6 & 16A 5 In 1 Switch Socket Combined</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/surface-switch/glare-combined.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>6 & 16A 5 In 1 Switch Socket Combined With Box</a></h4>
                                        </div>
                                    </div>
                                </div> --}}
                            </div>
                        </div>

                        <!-- ===== SERIES 3 ===== -->
                        <div class="content mt-40">
                            <h4 class="color1">ARIC Polycarbonate Series</h4>
                            <p>
                                ARIC Polycarbonate Series combined switch socket units are built
                                for enhanced durability and long-term usage, suitable for
                                heavy-duty electrical installations.
                            </p>
                            <div class="row clearfix">
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/surface-switch/55.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>6 & 16A Switch Socket Combined</a></h4>
                                            <span class="price">With & Without Box</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/surface-switch/56.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>6 & 16A 5 In 1 Switch Socket Combined</a></h4>
                                            <span class="price">With & Without Box</span>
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
                                        <li><i class="fa fa-check-circle"></i>Switch and socket combined in a single unit
                                        </li>
                                        <li><i class="fa fa-check-circle"></i>Strong and durable body construction</li>
                                        <li><i class="fa fa-check-circle"></i>Designed for direct surface mounting</li>
                                        <li><i class="fa fa-check-circle"></i>Safe and reliable electrical performance</li>
                                        <li><i class="fa fa-check-circle"></i>Space-saving and easy installation</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <div class="content mt-40">
                                    <h3>Applications</h3>
                                    <ul class="list-style-two mb-0">
                                        <li><i class="fa fa-check-circle"></i>Residential homes and apartments</li>
                                        <li><i class="fa fa-check-circle"></i>Commercial offices and shops</li>
                                        <li><i class="fa fa-check-circle"></i>Hotels and institutional buildings</li>
                                        <li><i class="fa fa-check-circle"></i>Utility rooms and service areas</li>
                                        <li><i class="fa fa-check-circle"></i>Surface wiring installations</li>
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
                                        <tr>
                                            <th>Product Type</th>
                                            <td>Surface Switch Socket Combined</td>
                                        </tr>
                                        <tr>
                                            <th>Mounting Type</th>
                                            <td>Surface Mounted</td>
                                        </tr>
                                        <tr>
                                            <th>Current Rating</th>
                                            <td>6 Amp</td>
                                        </tr>
                                        <tr>
                                            <th>Configuration</th>
                                            <td>Switch + Socket Combined</td>
                                        </tr>
                                        <tr>
                                            <th>Material</th>
                                            <td>Urea / Polycarbonate</td>
                                        </tr>
                                        <tr>
                                            <th>Operating Voltage</th>
                                            <td>220–240V AC</td>
                                        </tr>
                                        <tr>
                                            <th>Usage</th>
                                            <td>Indoor</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- WHY CHOOSE -->
                        <div class="content mt-40">
                            <h3>Why Choose SM Switches – Surface Switch Socket Combined</h3>
                            <ul class="list-style-two mb-0">
                                <li><i class="fa fa-check-circle"></i>Reliable combined units for everyday electrical needs
                                </li>
                                <li><i class="fa fa-check-circle"></i>Manufactured using quality-tested materials</li>
                                <li><i class="fa fa-check-circle"></i>Space-saving design with easy installation</li>
                                <li><i class="fa fa-check-circle"></i>Trusted by electricians and electrical professionals
                                </li>
                            </ul>
                        </div>

                    </div>
                </div>

            </div>
        </div>


    </section>
@endsection
