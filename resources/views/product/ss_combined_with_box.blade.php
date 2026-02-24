@extends('layouts.app')

@section('content')
    <section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
        <div class="auto-container">
            <div class="title-outer text-center">
                <h1 class="title">SS Combined with Box</h1>
                <ul class="page-breadcrumb">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li>SS Combined with Box</li>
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

                        <img src="{{ asset('images/products/ss-combined/banner.png') }}" alt="">
                        <h3 class="mt-4">SS Combined with Box</h3>

                        <p>
                            SS Combined with Box products are factory-assembled switch and socket
                            combinations supplied with a sturdy outer box for surface mounting.
                        </p>

                        <p>
                            These units reduce wiring effort, ensure safe connections, and are ideal
                            for quick electrical installations in homes, shops, and commercial spaces.
                        </p>

                        <!-- ================= AVAILABLE OPTIONS ================= -->
                        <div class="content mt-40">
                            <div class="text">
                                <h3>Available Options</h3>
                                <p>
                                    A wide range of switch–socket combinations designed to support
                                    different electrical requirements in a single unit.
                                </p>
                            </div>

                            <div class="row clearfix">
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/ss-combined/440.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>1+2 6A SS Combined with Box</h4>
                                            <span class="price">Orla</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Variant 2 -->
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/ss-combined/441.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>1+3 6A SS Combined with Box</h4>
                                            <span class="price">Rio</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Variant 3 -->
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/ss-combined/442.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>6+1 6–16A SS Combined with Box</h4>
                                            <span class="price">Kia</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Variant 4 -->
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/ss-combined/443.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>6–16A SS Combined with Indicator</h4>
                                            <span class="price">Ninja</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Variant 5 -->
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/ss-combined/444.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>6+2 6–16A SS Combined with Box</h4>
                                            <span class="price">Kia</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Variant 6 -->
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/ss-combined/445.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>5+1 SS Combined with Box</h4>
                                            <span class="price">Avril</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Variant 7 -->
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/ss-combined/446.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>6 & 16A 2+3 SS Combined</h4>
                                        </div>
                                    </div>
                                </div>

                                <!-- Variant 8 -->
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/ss-combined/447.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>6 & 16A 2+2 SS Combined</h4>
                                        </div>
                                    </div>
                                </div>

                                <!-- Variant 9 -->
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/ss-combined/448.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>6A 4+4 SS Combined with Regulator</h4>
                                        </div>
                                    </div>
                                </div>

                                <!-- Variant 10 -->
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/ss-combined/449.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>6A 4+5 SS Combined with Box</h4>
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
                                        <li><i class="fa fa-check-circle"></i>Pre-wired and ready-to-install design</li>
                                        <li><i class="fa fa-check-circle"></i>Strong outer box for surface mounting</li>
                                        <li><i class="fa fa-check-circle"></i>Secure socket grip and smooth switches</li>
                                        <li><i class="fa fa-check-circle"></i>Available with indicator and regulator</li>
                                        <li><i class="fa fa-check-circle"></i>Long-lasting and safe electrical performance
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-12 column">
                                <div class="content mt-40">
                                    <h3>Applications</h3>
                                    <ul class="list-style-two mb-0">
                                        <li><i class="fa fa-check-circle"></i>Residential rooms and kitchens</li>
                                        <li><i class="fa fa-check-circle"></i>Shops and commercial counters</li>
                                        <li><i class="fa fa-check-circle"></i>Workshops and utility areas</li>
                                        <li><i class="fa fa-check-circle"></i>Surface wiring installations</li>
                                        <li><i class="fa fa-check-circle"></i>Quick renovation projects</li>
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
                                            <td>Surface Switch Socket Combined</td>
                                        </tr>
                                        <tr>
                                            <th>Mounting</th>
                                            <td>Surface Mounted</td>
                                        </tr>
                                        <tr>
                                            <th>Current Rating</th>
                                            <td>6A / 16A</td>
                                        </tr>
                                        <tr>
                                            <th>Configurations</th>
                                            <td>1+2 to 6+5 combinations</td>
                                        </tr>
                                        <tr>
                                            <th>Material</th>
                                            <td>High-grade insulating plastic</td>
                                        </tr>
                                        <tr>
                                            <th>Usage</th>
                                            <td>Indoor electrical installations</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- ================= WHY CHOOSE ================= -->
                        <div class="content mt-40">
                            <h3>Why Choose SM Switches – SS Combined with Box</h3>
                            <ul class="list-style-two mb-0">
                                <li><i class="fa fa-check-circle"></i>Factory-tested assembled combinations</li>
                                <li><i class="fa fa-check-circle"></i>Reduces wiring time and installation effort</li>
                                <li><i class="fa fa-check-circle"></i>Safe, durable, and reliable construction</li>
                                <li><i class="fa fa-check-circle"></i>Trusted choice for electricians and contractors</li>
                            </ul>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
