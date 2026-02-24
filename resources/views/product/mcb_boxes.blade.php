@extends('layouts.app')

@section('content')
    <section class="page-title" style="background-image:url({{asset('images/header_banner.jpeg')}});">
        <div class="auto-container text-center">
            <h1 class="title">MCB Boxes & Modular Distribution Boxes</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li>MCB Boxes</li>
            </ul>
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

                        <h3 class="mt-4">MCB Boxes & Modular Distribution Boxes</h3>

                        <p>
                            MCB boxes are designed to safely house miniature circuit breakers
                            and electrical protection devices for residential, commercial,
                            and industrial installations.
                        </p>

                        <p>
                            SM Switches offers a complete range of MCB boxes and modular
                            distribution boxes engineered for safety, durability, and
                            organized electrical distribution.
                        </p>

                        <!-- ================= AVAILABLE MCB BOX TYPES ================= -->
                        <div class="content mt-40">
                            <h4 class="color1">Available MCB Box Types</h4>
                            <div class="row clearfix">

                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/mcbboxs/Untitled-167.png') }}"
                                                alt="Night Lamp">
                                        </div>
                                        <div class="content">
                                            <h4><a>White Line (Double Door)</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/mcbboxs/Untitled-169.png') }}"
                                                alt="Night Lamp">
                                        </div>
                                        <div class="content">
                                            <h4><a>H-Type (Double Door)</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/mcbboxs/Untitled-172.png') }}"
                                                alt="Night Lamp">
                                        </div>
                                        <div class="content">
                                            <h4><a>Metallica (Double Door)</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/mcbboxs/Untitled-174.png') }}"
                                                alt="Night Lamp">
                                        </div>
                                        <div class="content">
                                            <h4><a>Single Door MCB Box</a></h4>
                                            <p>Available in 4-12 Way configurations.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/mcbboxs/Untitled-175.png') }}"
                                                alt="Night Lamp">
                                        </div>
                                        <div class="content">
                                            <h4><a>TPN MCB Box (Double Door)</a></h4>
                                            <p>Available in 4-8 Way configurations.</p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        
                        </div>

                        <!-- ================= MODULAR BOX VARIANTS ================= -->
                        <div class="content mt-40">
                            <h4 class="color1">Modular MCB Box Variants</h4>
                            <p>
                                Modular MCB boxes are available in multiple pole configurations
                                to support flexible modular wiring systems.
                            </p>

                            <div class="row clearfix">

                                <div class="product-block col-lg-4 col-md-6">
                                    
                                    <div class="inner-box">
                                           <div class="image">
                                            <img src="{{ asset('images/products/mcbboxs/Untitled-179.png') }}"
                                                alt="Night Lamp">
                                        </div>
                                        <div class="content">
                                            <h4>(1 + 2),(3 + 4) Pole Modular Box (PVC)</h4>
                                        </div>
                                    </div>
                                </div>

                  

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                               <div class="image">
                                            <img src="{{ asset('images/products/mcbboxs/Untitled-180.png') }}"
                                                alt="Night Lamp">
                                        </div>
                                        <div class="content">
                                            <h4>1 & 2 Pole Modular Box – Decor</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                               <div class="image">
                                            <img src="{{ asset('images/products/mcbboxs/Untitled-181.png') }}"
                                                alt="Night Lamp">
                                        </div>
                                        <div class="content">
                                            <h4>1 & 2 Pole Modular Box – Galaxy</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                                    <div class="image">
                                            <img src="{{ asset('images/products/mcbboxs/Untitled-182.png') }}"
                                                alt="Night Lamp">
                                        </div>
                                        <div class="content">
                                            <h4>2 & 4 Pole Modular Box – Galaxy</h4>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- ================= FEATURES & APPLICATIONS ================= -->
                        <div class="row clearfix">

                            <div class="col-lg-6">
                                <div class="content mt-40">
                                    <h3>Key Features</h3>
                                    <ul class="list-style-two">
                                        <li><i class="fa fa-check-circle"></i>Strong insulated body for enhanced electrical safety</li>
                                        <li><i class="fa fa-check-circle"></i>Secure enclosure for MCBs, RCCBs, and isolators</li>
                                        <li><i class="fa fa-check-circle"></i>Durable construction for long service life</li>
                                        <li><i class="fa fa-check-circle"></i>Neat internal layout for organized wiring</li>
                                        <li><i class="fa fa-check-circle"></i>Easy wall mounting and maintenance</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="content mt-40">
                                    <h3>Applications</h3>
                                    <ul class="list-style-two">
                                        <li><i class="fa fa-check-circle"></i>Residential electrical distribution panels</li>
                                        <li><i class="fa fa-check-circle"></i>Commercial buildings and offices</li>
                                        <li><i class="fa fa-check-circle"></i>Industrial control and power panels</li>
                                        <li><i class="fa fa-check-circle"></i>Retail shops and institutions</li>
                                        <li><i class="fa fa-check-circle"></i>Apartment and housing projects</li>
                                    </ul>
                                </div>
                            </div>

                        </div>

                        <!-- ================= TECHNICAL SPEC ================= -->
                        <div class="content mt-40">
                            <h3>Technical Specifications</h3>
                            <table class="table table-bordered table-striped">
                                <tbody>
                                    <tr>
                                        <th>Product Type</th>
                                        <td>MCB Boxes & Modular Distribution Boxes</td>
                                    </tr>
                                    <tr>
                                        <th>Door Type</th>
                                        <td>Single Door / Double Door</td>
                                    </tr>
                                    <tr>
                                        <th>Way Options</th>
                                        <td>    <ul class="list-style-two mb-0">
                                <li><strong>White Line (Double Door):</strong> Available from 4 Way to 14 Way</li>
                                <li><strong>H-Type (Double Door):</strong> Available from 4 Way to 16 Way</li>
                                <li><strong>Metallica (Double Door):</strong> Available from 4 Way to 16 Way</li>
                                <li><strong>Single Door MCB Box:</strong> Available from 4 Way to 12 Way</li>
                                <li><strong>TPN MCB Box (Double Door):</strong> H-Type & Metallica, 4 / 6 / 8 Way</li>
                            </ul></td>
                                    </tr>
                                    <tr>
                                        <th>Box Type</th>
                                        <td>White Line / H-Type / Metallica / TPN</td>
                                    </tr>
                                    <tr>
                                        <th>Modular Box Options</th>
                                        <td>1+2, 3+4, 1&2, 2&4 Pole</td>
                                    </tr>
                                    <tr>
                                        <th>Mounting Type</th>
                                        <td>Surface / Flush</td>
                                    </tr>
                                    <tr>
                                        <th>Material</th>
                                        <td>Metal / Powder Coated Steel / PVC</td>
                                    </tr>
                                    <tr>
                                        <th>Usage</th>
                                        <td>Indoor Electrical Distribution</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- ================= WHY CHOOSE ================= -->
                        <div class="content mt-40">
                            <h3>Why Choose SM Switches – MCB Boxes</h3>
                            <ul class="list-style-two">
                                <li><i class="fa fa-check-circle"></i>Wide range of MCB box sizes and configurations</li>
                                <li><i class="fa fa-check-circle"></i>Manufactured using quality-tested materials</li>
                                <li><i class="fa fa-check-circle"></i>Designed for safety, durability, and reliability</li>
                                <li><i class="fa fa-check-circle"></i>Trusted by electricians and contractors nationwide</li>
                            </ul>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
