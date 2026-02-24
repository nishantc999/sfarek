@extends('layouts.app')

@section('content')
    <section class="page-title" style="background-image:url({{asset('images/header_banner.jpeg')}});">
        <div class="auto-container text-center">
            <h1 class="title">Door Bells</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li>Door Bells</li>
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

                        <h3 class="mt-4">Door Bells</h3>

                        <p>
                            SM Switches Door Bells are designed to provide clear, pleasant,
                            and reliable alerts for homes, offices, and commercial spaces.
                        </p>

                        <p>
                            Our door bells are available in multiple designs, sound tones,
                            and operating types to suit different installation needs.
                        </p>

                        <!-- ================= AVAILABLE SERIES ================= -->
                        <div class="content mt-40">
                            <h4 class="color1">Available Door Bell Variants</h4>
                            <p>
                                A complete range of wired, remote, musical, and specialty door bells
                                designed for everyday use.
                            </p>

                            <div class="row clearfix">

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/doorbell/water-alarm-avril.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4>Water Alarm Avril</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/doorbell/water-alarm-conch.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4>Water Alarm Conch</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/doorbell/bulbul.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>Bulbul Bell</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/doorbell/remote-bell.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4>Remote Bell</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/doorbell/dingdong.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>Ding Dong Bell</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/doorbell/dingdong-flower.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4>Ding Dong Flower</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/doorbell/elle.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>Elle Musical Bell</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/doorbell/fish-bell.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>Fish Bell</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/doorbell/alec.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4>Alec Musical Bell</h4>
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
                                        <li>Clear and loud sound output</li>
                                        <li>Multiple tone and music options</li>
                                        <li>Available in wired and remote models</li>
                                        <li>Durable body with quality components</li>
                                        <li>Easy installation and low maintenance</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="content mt-40">
                                    <h3>Applications</h3>
                                    <ul class="list-style-two">
                                        <li>Residential homes and apartments</li>
                                        <li>Offices and commercial buildings</li>
                                        <li>Shops and retail entrances</li>
                                        <li>Schools and institutions</li>
                                        <li>Indoor alert and calling systems</li>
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
                                        <td>Door Bells</td>
                                    </tr>
                                    <tr>
                                        <th>Operating Voltage</th>
                                        <td>220–240V AC</td>
                                    </tr>
                                    <tr>
                                        <th>Sound Type</th>
                                        <td>Single Tone / Multi Tone / Musical</td>
                                    </tr>
                                    <tr>
                                        <th>Mounting</th>
                                        <td>Wall Mounted</td>
                                    </tr>
                                    <tr>
                                        <th>Special Variants</th>
                                        <td>Remote / Water Alarm</td>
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
                            <h3>Why Choose SM Switches – Door Bells</h3>
                            <ul class="list-style-two">
                                <li>Wide range of door bell designs and tones</li>
                                <li>Manufactured with quality-tested materials</li>
                                <li>Reliable performance with long service life</li>
                                <li>Trusted brand for residential and commercial use</li>
                            </ul>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
