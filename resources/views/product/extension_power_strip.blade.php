@extends('layouts.app')

@section('content')
    <section class="page-title" style="background-image:url({{asset('images/header_banner.jpeg')}});">
        <div class="auto-container text-center">
            <h1 class="title">Extension Cords & Power Strips</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li>Extension Cords & Power Strips</li>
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

                        <h3 class="mt-4">Extension Cords & Power Strips</h3>

                        <p>
                            SM Switches Extension Cords and Power Strips are designed to provide
                            safe, flexible, and reliable power distribution for homes, offices,
                            and commercial environments.
                        </p>

                        <p>
                            Built with quality wiring, strong sockets, and durable outer bodies,
                            these products ensure secure electrical connections for multiple devices.
                        </p>

                        <!-- ================= EXTENSION CORD SERIES ================= -->
                        <div class="content mt-40">
                            <h4 class="color1">Extension Cord Series</h4>
                            <p>
                                Portable extension cords designed for daily use with multiple socket
                                options and safe current handling.
                            </p>

                            <div class="row clearfix">

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/extension/empire.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>Empire Series</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/extension/kia.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>Kia Series</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/extension/cute.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>Cute Series</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/extension/classic.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>Classic Series</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/extension/nexon.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>Nexon Series</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/extension/forever.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>Forever Series</h4>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- ================= POWER STRIP SERIES ================= -->
                        <div class="content mt-40">
                            <h4 class="color1">Power Strip Series</h4>
                            <p>
                                Heavy-duty power strips designed for multiple device connectivity
                                with enhanced safety and long service life.
                            </p>

                            <div class="row clearfix">

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/power-strip/Rocket.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>Rocket</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/power-strip/Style.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>Style</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/power-strip/xuv.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>XUV</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/power-strip/thar.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>Thar</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/power-strip/smart.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>Smart</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/power-strip/AUDI.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>AUDI</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/power-strip/orchit.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4>Orchit</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/power-strip/grand.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>Grand</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/power-strip/usb.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>3+1 USB Strip</h4>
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
                                        <li><i class="fa fa-check-circle"></i>High-quality copper wiring for stable current flow</li>
                                        <li><i class="fa fa-check-circle"></i>Strong socket grip for secure plug connections</li>
                                        <li><i class="fa fa-check-circle"></i>Available with multi-socket and USB options</li>
                                        <li><i class="fa fa-check-circle"></i>Durable outer body for long-term usage</li>
                                        <li><i class="fa fa-check-circle"></i>Portable and easy-to-use design</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="content mt-40">
                                    <h3>Applications</h3>
                                    <ul class="list-style-two">
                                        <li><i class="fa fa-check-circle"></i>Home appliances and electronics</li>
                                        <li><i class="fa fa-check-circle"></i>Offices and workstations</li>
                                        <li><i class="fa fa-check-circle"></i>Shops and commercial spaces</li>
                                        <li><i class="fa fa-check-circle"></i>Workshops and service areas</li>
                                        <li><i class="fa fa-check-circle"></i>Temporary and portable power needs</li>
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
                                        <td>Extension Cords & Power Strips</td>
                                    </tr>
                                    <tr>
                                        <th>Current Rating</th>
                                        <td>6A / 16A</td>
                                    </tr>
                                    <tr>
                                        <th>Voltage</th>
                                        <td>220–240V AC</td>
                                    </tr>
                                    <tr>
                                        <th>Socket Type</th>
                                        <td>Universal / Multi Pin</td>
                                    </tr>
                                    <tr>
                                        <th>Cable Length</th>
                                        <td>2.5 Yard / 4 Yard / 6 Yard / 7 Yard</td>
                                    </tr>
                                    <tr>
                                        <th>Special Options</th>
                                        <td>USB Ports / Indicator / Metal Body</td>
                                    </tr>
                                    <tr>
                                        <th>Usage</th>
                                        <td>Indoor</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- ================= WHY CHOOSE ================= -->
                        <div class="content mt-40">
                            <h3>Why Choose SM Switches – Extension & Power Strips</h3>
                            <ul class="list-style-two">
                                <li><i class="fa fa-check-circle"></i>Wide range of extension cords and power strip designs</li>
                                <li><i class="fa fa-check-circle"></i>Manufactured using quality-tested electrical components</li>
                                <li><i class="fa fa-check-circle"></i>Designed for safety, durability, and convenience</li>
                                <li><i class="fa fa-check-circle"></i>Trusted by households and professionals nationwide</li>
                            </ul>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
