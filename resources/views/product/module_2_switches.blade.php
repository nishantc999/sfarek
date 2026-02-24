@extends('layouts.app')

@section('content')
    <section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
        <div class="auto-container">
            <div class="title-outer text-center">
                <h1 class="title">2 Module Switches</h1>
                <ul class="page-breadcrumb">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li>2 Module Switches</li>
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

                        <h3 class="mt-4">2 Module Switches</h3>

                        <p>
                            SM Switches 2 module switches are engineered for applications
                            that require higher current handling, wider switching mechanisms,
                            and enhanced operational reliability.
                        </p>

                        <p>
                            These switches are commonly used in power circuits, heavy-load
                            appliances, and control points where durability, safety,
                            and consistent performance are essential.
                        </p>

                        <div class="content mt-40">
                            <div class="text">
                                <h3>Available Options</h3>
                                <h4 class="color1">2 Module Switch Series</h4>
                                <p>
                                    The 2 module switch range includes heavy-duty switching
                                    options with indicator support, suitable for demanding
                                    residential and commercial electrical installations.
                                </p>
                            </div>

                            <div class="row clearfix">

                                <div class="product-block col-lg-6 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image"><img src="{{ asset('images/products/2m-switches/bell-push.png') }}"alt="2M Bell Push Switch"></div>
                                        <div class="content">
                                            <h4><a>2M Bell Push Switch</a></h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-6 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/2m-switches/flat-bell-push.png') }}"
                                                alt="2M Flat Bell Push Switch">
                                        </div>
                                        <div class="content">
                                            <h4><a>2M Flat Bell Push Switch</a></h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-6 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/2m-switches/16a-indicator.png') }}"
                                                alt="16A Switch with Indicator">
                                        </div>
                                        <div class="content">
                                            <h4><a>16A Switch with Indicator</a></h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-6 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/2m-switches/32a-dpss.png') }}"
                                                alt="32A DP Switch with Indicator">
                                        </div>
                                        <div class="content">
                                            <h4><a>32A DP Switch with Indicator</a></h4>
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
                                        <li><i class="fa fa-check-circle"></i>Designed for higher current load applications
                                        </li>
                                        <li><i class="fa fa-check-circle"></i>Robust switching mechanism for frequent use
                                        </li>
                                        <li><i class="fa fa-check-circle"></i>Indicator options for clear power status</li>
                                        <li><i class="fa fa-check-circle"></i>Compatible with standard modular plates</li>
                                        <li><i class="fa fa-check-circle"></i>Durable construction for long service life
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <div class="content mt-40">
                                    <h3>Applications</h3>
                                    <ul class="list-style-two mb-0">
                                        <li><i class="fa fa-check-circle"></i>Power circuits and heavy-load appliances</li>
                                        <li><i class="fa fa-check-circle"></i>Residential switch boards</li>
                                        <li><i class="fa fa-check-circle"></i>Commercial offices and shops</li>
                                        <li><i class="fa fa-check-circle"></i>Industrial control panels</li>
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
                                        <td>2 Module Switches</td>
                                    </tr>
                                    <tr>
                                        <th>Current Rating</th>
                                        <td>16A / 32A</td>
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
                                        <th>Usage</th>
                                        <td>Residential & Commercial</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <div class="content mt-40">
                            <h3>Why Choose SM Switches – 2 Module Switches</h3>
                            <ul class="list-style-two mb-0">
                                <li>
                                    <i class="fa fa-check-circle"></i>
                                    Designed to handle higher electrical loads with consistent performance
                                </li>
                                <li>
                                    <i class="fa fa-check-circle"></i>
                                    Manufactured using quality materials for long-term durability
                                </li>
                                <li>
                                    <i class="fa fa-check-circle"></i>
                                    Compatible with modern modular switch plates and wiring systems
                                </li>
                                <li>
                                    <i class="fa fa-check-circle"></i>
                                    Trusted by electricians and contractors for heavy-duty applications
                                </li>
                            </ul>
                        </div>


                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
