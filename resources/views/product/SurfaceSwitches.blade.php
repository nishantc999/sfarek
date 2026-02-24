@extends('layouts.app')

@section('content')
    <section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
        <div class="auto-container">
            <div class="title-outer text-center">
                <h1 class="title">Surface Switches</h1>
                <ul class="page-breadcrumb">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li>Surface Switches</li>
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

                        <h3 class="mt-4">Surface Switches</h3>

                        <p>
                            Surface switches are non-modular wiring accessories designed for direct
                            surface mounting without modular plates. These switches are commonly used
                            in residential and commercial electrical installations.
                        </p>

                        <p>
                            SM Switches offers a reliable range of surface switches manufactured using
                            quality urea and polycarbonate materials to ensure durability, safety, and
                            smooth operation.
                        </p>

                        <!-- ===== SERIES 1 ===== -->
                        <div class="content mt-40">
                            <h4 class="color1">A to Z Urea Series</h4>
                            <p>
                                A to Z Urea Series surface switches are designed for everyday electrical
                                use, offering dependable performance and strong urea construction.
                            </p>

                            <div class="row clearfix">

                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/surface-switch/10.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>6A 1 Way Switch</a></h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/surface-switch/11.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>6A 2 Way Switch</a></h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/surface-switch/12.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Bell Push Switch</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/surface-switch/5.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>16A 1 Way Switch</a></h4>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- ===== SERIES 2 ===== -->
                        <div class="content mt-40">
                            <h4 class="color1">Glare Urea Series</h4>
                            <p>
                                Glare Urea Series features a clean appearance with reliable switching
                                performance, suitable for homes, shops, and offices.
                            </p>

                            <div class="row clearfix">

                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/surface-switch/6.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>6A 1 Way Switch</a></h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/surface-switch/7.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>6A 2 Way Switch</a></h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/surface-switch/6.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Bell Push Switch</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/surface-switch/5.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>16A 1 Way Switch</a></h4>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- ===== SERIES 3 ===== -->
                        <div class="content mt-40">
                            <h4 class="color1">ARIC Polycarbonate Series</h4>
                            <p>
                                ARIC Polycarbonate Series surface switches are built for enhanced
                                strength and long-term usage, making them ideal for heavy-duty
                                electrical applications.
                            </p>

                            <div class="row clearfix">

                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/surface-switch/1.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>6A 1 Way Switch</a></h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/surface-switch/2.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>6A 2 Way Switch</a></h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/surface-switch/3.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Bell Push Switch</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/surface-switch/4.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>16A 1 Way Switch</a></h4>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>


                        <div class="row clearfix">
                            <div class="col-lg-6 col-md-6 col-sm-12 column">
                                <div class="content mt-40">
                                    <div class="text">
                                        <h3>Key Features</h3>
                                    </div>
                                    <ul class="list-style-two mb-0">
                                        <li><i class="fa fa-check-circle"></i>Strong and durable urea and polycarbonate body
                                            construction</li>
                                        <li><i class="fa fa-check-circle"></i>Smooth and reliable switching mechanism</li>
                                        <li><i class="fa fa-check-circle"></i>Designed for direct surface mounting
                                            installations</li>
                                        <li><i class="fa fa-check-circle"></i>Safe electrical performance for daily usage
                                        </li>
                                        <li><i class="fa fa-check-circle"></i>Easy installation and low maintenance</li>
                                    </ul>
                                </div>


                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 column">
                                <div class="content mt-40">
                                    <div class="text">
                                        <h3>Applications</h3>
                                    </div>
                                    <ul class="list-style-two mb-0">
                                        <li><i class="fa fa-check-circle"></i>Residential homes and apartments</li>
                                        <li><i class="fa fa-check-circle"></i>Shops and retail outlets</li>
                                        <li><i class="fa fa-check-circle"></i>Commercial offices and workspaces</li>
                                        <li><i class="fa fa-check-circle"></i>Electrical panels and utility areas</li>
                                        <li><i class="fa fa-check-circle"></i>Surface wiring and renovation projects</li>
                                    </ul>
                                </div>


                            </div>
                        </div>
                        <div class="content mt-40">
                            <div class="text">
                                <h3>Technical Specifications</h3>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped align-middle">
                                    <tbody>
                                        <tr>
                                            <th>Product Type</th>
                                            <td>Surface Switches</td>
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
                                            <th>Switch Type</th>
                                            <td>1 Way / 2 Way / Bell Push</td>
                                        </tr>
                                        <tr>
                                            <th>Material</th>
                                            <td>Urea / Polycarbonate</td>
                                        </tr>
                                        <tr>
                                            <th>Color Options</th>
                                            <td>White / Ivory / Brown (Series Dependent)</td>
                                        </tr>
                                        <tr>
                                            <th>Operating Voltage</th>
                                            <td>220–240V AC</td>
                                        </tr>
                                        <tr>
                                            <th>Application</th>
                                            <td>Residential & Commercial Electrical Installations</td>
                                        </tr>
                                        <tr>
                                            <th>Usage</th>
                                            <td>Indoor</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="content mt-40">
                            <div class="text">
                                <h3>Why Choose SM Switches – Surface Switches</h3>
                            </div>
                            <ul class="list-style-two mb-0">
                                <li><i class="fa fa-check-circle"></i>Manufactured using quality-tested materials</li>
                                <li><i class="fa fa-check-circle"></i>Wide range of surface switch series and options</li>
                                <li><i class="fa fa-check-circle"></i>Trusted by electricians and electrical professionals
                                </li>
                                <li><i class="fa fa-check-circle"></i>Designed for safety, durability, and long service
                                    life</li>
                            </ul>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
