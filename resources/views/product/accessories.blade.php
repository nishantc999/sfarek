@extends('layouts.app')

@section('content')
    <section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
        <div class="auto-container">
            <div class="title-outer text-center">
                <h1 class="title">Accessories</h1>
                <ul class="page-breadcrumb">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li>Accessories</li>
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

                        <h3 class="mt-4">Accessories</h3>

                        <p>
                            Accessories are non-modular electrical components used to
                            support, protect, and complete wiring installations.
                            These accessories play a vital role in safe and organized electrical setups.
                        </p>

                        <p>
                            SM Switches accessories are manufactured using quality materials
                            to ensure durability, compatibility, and reliable performance across
                            residential and commercial applications.
                        </p>

                        <!-- ===== SERIES 1 ===== -->
                        <div class="content mt-40">
                            <h4 class="color1">Surface - A to Z Urea Series</h4>
                            <p>
                                A to Z Urea Series accessories are designed for everyday surface
                                wiring needs, offering dependable performance and durable urea construction.
                            </p>

                            <div class="row clearfix">
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/accessories/Untitled-16.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>10A KitKat Fuse</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/accessories/Untitled-17.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>T.V. Socket</a></h4>
                                        </div>
                                    </div>
                                </div>


                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/accessories/Untitled-18.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Telephone Jack</a></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ===== SERIES 2 ===== -->
                        <div class="content mt-40">
                            <h4 class="color1">Surface - Glare Urea Series</h4>
                            <p>
                                Glare Urea Series accessories feature a clean finish and reliable
                                compatibility with surface switches and sockets.
                            </p>

                            <div class="row clearfix">
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/accessories/Untitled-48.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Fuse</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/accessories/Untitled-55.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>32A DP Switch</a></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ===== SERIES 3 ===== -->
                        <div class="content mt-40">
                            <h4 class="color1">Surface - ARIC Polycarbonate Series</h4>
                            <p>
                                ARIC Polycarbonate Series accessories are built for enhanced strength
                                and long-term usage, suitable for heavy-duty electrical installations.
                            </p>

                            <div class="row clearfix">
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/accessories/Untitled-35.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Fuse</a></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="content mt-40">
                            <h4 class="color1"> Heater Element / Iron Connector</h4>
                            <p>
                                High-quality heater elements and iron connectors designed for
                                efficient heating and reliable performance.
                            </p>

                            <div class="row clearfix">
                                <div class="product-block col-lg-6 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/accessories/Element.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a> 1/1.5/2 KW Heater Element</a></h4>
                                        </div>
                                    </div>
                                </div>
                 
                                <div class="product-block col-lg-6 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/accessories/Connector.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Iron Connector Classic</a></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="content mt-40">
                            <div class="text">
                                <h4 class="color1">Regulator</h4>
                                <p>
                                    Smooth and reliable fan regulators designed for consistent speed control
                                    and long-lasting performance.
                                </p>
                            </div>

                            <div class="row clearfix">

                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/accessories/7-step-surface.png') }}"
                                                alt="7 Step Surface Regulator">
                                        </div>
                                        <div class="content">
                                            <h4><a>7 Step Surface Regulator</a></h4>

                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/accessories/7-step-nepali.png') }}"
                                                alt="7 Step Nepali Regulator">
                                        </div>
                                        <div class="content">
                                            <h4><a>7 Step Nepali Regulator</a></h4>

                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/accessories/4-step-nepali.png') }}"
                                                alt="4 Step Nepali Regulator">
                                        </div>
                                        <div class="content">
                                            <h4><a>4 Step Nepali Regulator</a></h4>

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="content mt-40">
                            <div class="text">
                                <h4 class="color1">Cooler Regulator / Dimmer Series</h4>
                                <p>
                                    Heavy-duty dimmers suitable for air coolers and high-power electrical loads.
                                </p>
                            </div>

                            <div class="row clearfix">

                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/accessories/1000w-dimmer.png') }}"
                                                alt="1000W Dimmer">
                                        </div>
                                        <div class="content">
                                            <h4><a>1000W Dimmer</a></h4>

                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/accessories/1500w-dimmer.png') }}"
                                                alt="1500W Dimmer">
                                        </div>
                                        <div class="content">
                                            <h4><a>1500W Dimmer</a></h4>

                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/accessories/1500w-dimmer.png') }}"
                                                alt="2000W Dimmer">
                                        </div>
                                        <div class="content">
                                            <h4><a>2000W Dimmer</a></h4>

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="content mt-40">
                            <div class="text">
                                <h4 class="color1">Fitting & Electronic Choke Series</h4>
                                <p>
                                    High-efficiency lighting fittings and electronic chokes for stable
                                    illumination and energy savings.
                                </p>
                            </div>

                            <div class="row clearfix">

                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/accessories/36.png') }}"
                                                alt="36W Fitting">
                                        </div>
                                        <div class="content">
                                            <h4><a>36W Fitting</a></h4>

                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/accessories/12121.png') }}"
                                                alt="Electronic Choke Slim">
                                        </div>
                                        <div class="content">
                                            <h4><a>Electronic Choke (Slim)</a></h4>

                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/accessories/1212.png') }}"
                                                alt="Electronic Choke Sumo">
                                        </div>
                                        <div class="content">
                                            <h4><a>Electronic Choke (Sumo)</a></h4>

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="content mt-40">
                            <div class="text">
                                <h4 class="color1">PVC Accessories</h4>
                                <p>
                                    Durable PVC accessories designed for electrical safety, insulation,
                                    and clean installations.
                                </p>
                            </div>

                            <div class="row clearfix">

                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/accessories/pvc-round-sheet.png') }}"
                                                alt="PVC Round Sheet">
                                        </div>
                                        <div class="content">
                                            <h4><a>PVC Round Sheet</a></h4>

                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/accessories/pvc-tape.png') }}"
                                                alt="PVC Insulation Tape">
                                        </div>
                                        <div class="content">
                                            <h4><a>PVC Insulation Tape (FR Grade)</a></h4>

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
                                        <li><i class="fa fa-check-circle"></i>Supports safe wiring installations</li>
                                        <li><i class="fa fa-check-circle"></i>Durable and reliable construction</li>
                                        <li><i class="fa fa-check-circle"></i>Compatible with switches and sockets</li>
                                        <li><i class="fa fa-check-circle"></i>Designed for easy installation</li>
                                        <li><i class="fa fa-check-circle"></i>Low maintenance and long service life</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <div class="content mt-40">
                                    <h3>Applications</h3>
                                    <ul class="list-style-two mb-0">
                                        <li><i class="fa fa-check-circle"></i>Residential wiring systems</li>
                                        <li><i class="fa fa-check-circle"></i>Commercial electrical installations</li>
                                        <li><i class="fa fa-check-circle"></i>Electrical panels and switch boards</li>
                                        <li><i class="fa fa-check-circle"></i>Utility and service areas</li>
                                        <li><i class="fa fa-check-circle"></i>Renovation and retrofit projects</li>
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
                                            <td> Accessories</td>
                                        </tr>
                                        <tr>
                                            <th>Mounting Type</th>
                                            <td> Mounted</td>
                                        </tr>
                                        <tr>
                                            <th>Compatible Products</th>
                                            <td> Switches & Sockets</td>
                                        </tr>
                                        <tr>
                                            <th>Material</th>
                                            <td>Urea / Polycarbonate</td>
                                        </tr>
                                        <tr>
                                            <th>Application</th>
                                            <td>Indoor</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- WHY CHOOSE -->
                        <div class="content mt-40">
                            <h3>Why Choose SM Switches – Accessories</h3>
                            <ul class="list-style-two mb-0">
                                <li><i class="fa fa-check-circle"></i>Designed to complement wiring systems</li>
                                <li><i class="fa fa-check-circle"></i>Manufactured using quality-tested materials</li>
                                <li><i class="fa fa-check-circle"></i>Wide compatibility across products</li>
                                <li><i class="fa fa-check-circle"></i>Trusted by electricians and installers</li>
                            </ul>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
