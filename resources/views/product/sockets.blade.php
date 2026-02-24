@extends('layouts.app')

@section('content')
    <section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
        <div class="auto-container">
            <div class="title-outer text-center">
                <h1 class="title">Modular Sockets</h1>
                <ul class="page-breadcrumb">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li>Modular Sockets</li>
                </ul>
            </div>
        </div>
    </section>

    <!--Start Services Details-->
    <section class="services-details">
        <div class="container-fluid ">
            <div class="row">
                <!--Start Services Details Sidebar-->
                <div class="col-xl-3 col-lg-3">
                    @include('pages.partial.service_sidebar')
                </div>

                <!--Start Services Details Content-->
                <div class="col-xl-9 col-lg-9">
                    <div class="services-details__content">
                        <img src="images/resource/service-details.jpg" alt="">
                        <h3 class="mt-4">Modular Sockets</h3>
                        <p>
                            SM Switches electrical Modular sockets are designed to provide
                            safe, stable, and reliable power connections for homes,
                            offices, and commercial electrical installations.
                        </p>

                        <p>
                            Manufactured using quality materials, our sockets ensure
                            secure contact, long service life, and compatibility
                            with modern electrical wiring systems.
                        </p>

                        {{-- new content  --}}
                        <div class="content mt-40">
                            <div class="text">
                                <h3>Avaliable Options</h3>
                                <h4 class="color1">6A Socket Series</h4>
                                <p>
                                    6A sockets are suitable for light electrical loads and
                                    commonly used household and office appliances.
                                </p>
                            </div>

                            <div class="row clearfix">

                                <!-- 6A 2 Pin Socket -->
                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/socket/6a-2pin.PNG') }}"
                                                alt="6A 2 Pin Socket">
                                        </div>
                                        <div class="content">
                                            <h4><a>6A 2 Pin Socket</a></h4>
                                     
                                        </div>
                                    </div>
                                </div>

                                <!-- 6A 5 Pin Socket -->
                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/socket/6a-5pin.PNG') }}"
                                                alt="6A 5 Pin Socket">
                                        </div>
                                        <div class="content">
                                            <h4><a>6A 5 Pin Socket</a></h4>
                                       
                                        </div>
                                    </div>
                                </div>

                                <!-- 6A 5 Pin Porcelain Socket -->
                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/socket/6a-5pin-porcelain.PNG') }}"
                                                alt="6A 5 Pin Porcelain Socket">
                                        </div>
                                        <div class="content">
                                            <h4><a>6A 5 Pin Porcelain Socket</a></h4>
                                       
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="content mt-40">
                            <div class="text">
                                <h4 class="color1">Conversion Socket & Fuse Series</h4>
                                <p>
                                    Conversion sockets and fuse units provide flexible power
                                    connections and added protection for electrical circuits.
                                </p>
                            </div>

                            <div class="row clearfix">

                                <!-- 6A Conversion Socket -->
                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/socket/6a-conversion.png') }}"
                                                alt="6A Conversion Socket">
                                        </div>
                                        <div class="content">
                                            <h4><a>6A Conversion Socket</a></h4>
                                        </div>
                                    </div>
                                </div>

                                <!-- 13A Conversion Socket with Shutter -->
                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/socket/13a-conversion.png') }}"
                                                alt="13A Conversion Socket">
                                        </div>
                                        <div class="content">
                                            <h4><a>13A Conversion Socket</a></h4>
                                         
                                        </div>
                                    </div>
                                </div>

                                <!-- 10A Kitkat Fuse -->
                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/socket/kitkat-fuse.png') }}"
                                                alt="10A Kitkat Fuse">
                                        </div>
                                        <div class="content">
                                            <h4><a>10A Kitkat Fuse</a></h4>
                                         
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="content mt-40">
                            <div class="text">
                                <h4 class="color1">6A & 16A Multi Socket Series</h4>
                                <p>
                                    Multi sockets are designed to support different plug types,
                                    offering convenience and enhanced safety for daily usage.
                                </p>
                            </div>

                            <div class="row clearfix">

                                <!-- 6A & 16A Multi Socket -->
                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/socket/multi-6a16a.png') }}"
                                                alt="6A 16A Multi Socket">
                                        </div>
                                        <div class="content">
                                            <h4><a>6A & 16A Multi Socket</a></h4>

                                        </div>
                                    </div>
                                </div>

                                <!-- Multi Socket With Shutter -->
                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/socket/multi-shutter.png') }}"
                                                alt="Multi Socket With Shutter">
                                        </div>
                                        <div class="content">
                                            <h4><a>Multi Socket With Shutter</a></h4>
                                        </div>
                                    </div>
                                </div>

                                <!-- Multi Socket With Porcelain -->
                                <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/socket/multi-porcelain.png') }}"
                                                alt="Multi Socket Porcelain">
                                        </div>
                                        <div class="content">
                                            <h4><a>Multi Socket Porcelain</a></h4>
                                            <span class="price">MS-PORC</span>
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
                                        <li>
                                            <i class="fa fa-check-circle"></i>
                                            Strong and secure plug holding for stable power connections
                                        </li>
                                        <li>
                                            <i class="fa fa-check-circle"></i>
                                            High-quality insulating material for enhanced electrical safety
                                        </li>
                                        <li>
                                            <i class="fa fa-check-circle"></i>
                                            Durable construction ensuring long service life
                                        </li>
                                        <li>
                                            <i class="fa fa-check-circle"></i>
                                            Available in multiple pin configurations and load ratings
                                        </li>
                                        <li>
                                            <i class="fa fa-check-circle"></i>
                                            Compatible with modular plates and modern wiring systems
                                        </li>
                                    </ul>
                                </div>

                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 column">
                                <div class="content mt-40">
                                    <div class="text">
                                        <h3>Applications</h3>
                                    </div>
                                    <ul class="list-style-two mb-0">
                                        <li>
                                            <i class="fa fa-check-circle"></i>
                                            Residential homes and apartments
                                        </li>
                                        <li>
                                            <i class="fa fa-check-circle"></i>
                                            Commercial offices and retail shops
                                        </li>
                                        <li>
                                            <i class="fa fa-check-circle"></i>
                                            Hotels, hospitals, and institutional buildings
                                        </li>
                                        <li>
                                            <i class="fa fa-check-circle"></i>
                                            Electrical panels and indoor power points
                                        </li>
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
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Specification</th>
                                            <th>Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Product Type</td>
                                            <td>Modular Sockets</td>
                                        </tr>
                                        <tr>
                                            <td>Current Rating</td>
                                            <td>6A / 16A</td>
                                        </tr>
                                        <tr>
                                            <td>Socket Type</td>
                                            <td>2 Pin / 5 Pin / Multi Socket</td>
                                        </tr>
                                        <tr>
                                            <td>Special Variants</td>
                                            <td>Conversion Socket / Shutter / Porcelain</td>
                                        </tr>
                                        <tr>
                                            <td>Mounting Type</td>
                                            <td>Modular</td>
                                        </tr>
                                        <tr>
                                            <td>Application</td>
                                            <td>Indoor electrical installations</td>
                                        </tr>
                                        <tr>
                                            <td>Material</td>
                                            <td>High-quality insulating material</td>
                                        </tr>
                                        <tr>
                                            <td>Usage</td>
                                            <td>Residential & Commercial</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>




                        <div class="content mt-40">
                            <div class="text">
                                <h3>Why Choose SM Switches</h3>
                            </div>
                            <ul class="list-style-two mb-0">
                                <li>
                                    <i class="fa fa-check-circle"></i>
                                    Wide range of electrical sockets for residential and commercial applications
                                </li>
                                <li>
                                    <i class="fa fa-check-circle"></i>
                                    Designed for safe, secure, and reliable power connections
                                </li>
                                <li>
                                    <i class="fa fa-check-circle"></i>
                                    Manufactured using quality materials for long service life
                                </li>
                                <li>
                                    <i class="fa fa-check-circle"></i>
                                    Trusted by electricians, retailers, and electrical professionals
                                </li>
                            </ul>
                        </div>


                    </div>
                </div>
                <!--End Services Details Content-->
            </div>
        </div>
    </section>
@endsection
