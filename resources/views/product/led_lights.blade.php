@extends('layouts.app')

@section('content')
    <section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
        <div class="auto-container text-center">
            <h1 class="title">LED Lights</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li>LED Lights</li>
            </ul>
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

                        <h3 class="mt-4">LED Lights</h3>

                        <p>
                            SM Switches LED Lights are designed to deliver superior illumination with
                            high energy efficiency, long life, and modern aesthetics.
                        </p>

                        <p>
                            Our LED lighting range is ideal for homes, offices, hotels, hospitals,
                            retail spaces, and commercial interiors.
                        </p>

                        <!-- ================= SLIM PANEL ================= -->
                        <div class="content mt-40">
                                    <h3>Available Options</h3>
            
                            <h4 class="color1">LED Panel</h4>
                            <p>Ultra-slim recessed LED panels offering uniform brightness and elegant finish.</p>

                            <div class="row">
                            
                                    <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                        <div class="inner-box">
                                            <div class="image">
                                                <img src="{{ asset('images/products/led/Untitled-199.png') }}" alt="">
                                            </div>
                                            <div class="content">
                                                <h4><a>Slim Panel</a></h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                        <div class="inner-box">
                                            <div class="image">
                                                <img src="{{ asset('images/products/led/Untitled-200.png') }}" alt="">
                                            </div>
                                            <div class="content">
                                                <h4><a>Surface Panel</a></h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                        <div class="inner-box">
                                            <div class="image">
                                                <img src="{{ asset('images/products/led/Untitled-201.png') }}" alt="">
                                            </div>
                                            <div class="content">
                                                <h4><a>Down Light</a></h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                        <div class="inner-box">
                                            <div class="image">
                                                <img src="{{ asset('images/products/led/Untitled-2011.png') }}" alt="">
                                            </div>
                                            <div class="content">
                                                <h4><a>COB</a></h4>
                                            </div>
                                        </div>
                                    </div>
                                   <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                        <div class="inner-box">
                                            <div class="image">
                                                <img src="{{ asset('images/products/led/Untitled-2011.png') }}" alt="">
                                            </div>
                                            <div class="content">
                                                <h4><a> Deep Light</a></h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                        <div class="inner-box">
                                            <div class="image">
                                                <img src="{{ asset('images/products/led/spot.png') }}" alt="">
                                            </div>
                                            <div class="content">
                                                <h4><a> Spot Light</a></h4>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                        </div>

                        <!-- ================= SURFACE PANEL ================= -->
           

                        <!-- ================= DEEP & SPOT ================= -->
        
                        <!-- ================= FEATURES & APPLICATION ================= -->
                        <div class="row mt-40">
                            <div class="col-lg-6">
                                <h3>Key Features</h3>
                                <ul class="list-style-two">
                                    <li><i class="fa fa-check-circle"></i>Energy saving LED technology</li>
                                    <li><i class="fa fa-check-circle"></i>High lumen output with low power consumption</li>
                                    <li><i class="fa fa-check-circle"></i>Long operational life</li>
                                    <li><i class="fa fa-check-circle"></i>Low heat generation</li>
                                    <li><i class="fa fa-check-circle"></i>Available in round and square designs</li>
                                </ul>
                            </div>

                            <div class="col-lg-6">
                                <h3>Applications</h3>
                                <ul class="list-style-two">
                                    <li><i class="fa fa-check-circle"></i>Residential interiors</li>
                                    <li><i class="fa fa-check-circle"></i>Commercial offices</li>
                                    <li><i class="fa fa-check-circle"></i>Hotels & hospitals</li>
                                    <li><i class="fa fa-check-circle"></i>Retail stores & showrooms</li>
                                    <li><i class="fa fa-check-circle"></i>False ceiling lighting</li>
                                </ul>
                            </div>
                        </div>

                        <!-- ================= TECHNICAL SPEC ================= -->
                        <div class="content mt-40">
                            <h3>Technical Specifications</h3>

                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tr>
                                        <th>Input Voltage</th>
                                        <td>130–265V AC</td>
                                    </tr>
                                    <tr>
                                        <th>Frequency</th>
                                        <td>50Hz</td>
                                    </tr>
                                    <tr>
                                        <th>Power Factor</th>
                                        <td>> 0.9</td>
                                    </tr>
                                    <tr>
                                        <th>CRI</th>
                                        <td>> 80</td>
                                    </tr>
                                    <tr>
                                        <th>Color Temperature</th>
                                        <td>Warm White / Natural / Cool White</td>
                                    </tr>
                                    <tr>
                                        <th>Efficiency</th>
                                        <td>> 100 lm/W</td>
                                    </tr>
                                    <tr>
                                        <th>Protection</th>
                                        <td>Short circuit & overload protection</td>
                                    </tr>
                                    <tr>
                                        <th>Mounting</th>
                                        <td>Recessed / Surface</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <!-- ================= WHY CHOOSE ================= -->
                        <div class="content mt-40">
                            <h3>Why Choose SM Switches – LED Lights</h3>
                            <ul class="list-style-two">
                                <li><i class="fa fa-check-circle"></i>Reliable LED lighting solutions</li>
                                <li><i class="fa fa-check-circle"></i>Consistent brightness and color quality</li>
                                <li><i class="fa fa-check-circle"></i>Durable construction with modern design</li>
                                <li><i class="fa fa-check-circle"></i>Trusted brand for electrical professionals</li>
                            </ul>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
