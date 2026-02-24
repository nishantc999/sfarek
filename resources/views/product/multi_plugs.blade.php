@extends('layouts.app')

@section('content')
<section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
    <div class="auto-container">
        <div class="title-outer text-center">
            <h1 class="title">Multi Plugs</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li>Multi Plugs</li>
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

                    <h3 class="mt-4">Multi Plugs</h3>

                    <p>
                        Multi plugs are practical electrical accessories designed to connect
                        multiple appliances through a single wall socket. They provide
                        convenience, flexibility, and efficient power distribution.
                    </p>

                    <p>
                        SM Switches multi plugs are manufactured using high-quality materials
                        to ensure safety, strong grip, and reliable electrical performance
                        for everyday residential and commercial usage.
                    </p>

                    <!-- ================= SERIES 1 ================= -->
                    <div class="content mt-40">
                        <h4 class="color1">5 Pin Multi Plug Series</h4>
                        <p>
                            5 Pin multi plugs are suitable for standard household appliances
                            and support multiple plug configurations.
                        </p>

                        <div class="row clearfix">
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"><div class="image"><img src="{{ asset('images/products/multiplug/Untitled-111.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Casino</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"><div class="image"><img src="{{ asset('images/products/multiplug/Untitled-112.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Euro</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"><div class="image"><img src="{{ asset('images/products/multiplug/Untitled-114.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Peony</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"><div class="image"><img src="{{ asset('images/products/multiplug/1.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Pansy</a></h4></div></div></div>
                        </div>
                    </div>

                    <!-- ================= SERIES 2 ================= -->
                    <div class="content mt-40">
                        <h4 class="color1">Coloured & PC Multi Plug Series</h4>
                        <p>
                            Coloured and polycarbonate multi plugs offer durability with
                            attractive appearance for modern interiors.
                        </p>

                        <div class="row clearfix">
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"><div class="image"><img src="{{ asset('images/products/multiplug/Untitled-116.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>2x5 Coloured</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"><div class="image"><img src="{{ asset('images/products/multiplug/Untitled-117.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>3x5 Coloured</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"><div class="image"><img src="{{ asset('images/products/multiplug/Untitled-115.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>3x5 PC</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"><div class="image"><img src="{{ asset('images/products/multiplug/Untitled-118.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>2x3 PC</a></h4></div></div></div>
                        </div>
                    </div>

                    <!-- ================= SERIES 3 ================= -->
                    <div class="content mt-40">
                        <h4 class="color1">Conversion Multi Plug Series</h4>
                        <p>
                            Conversion multi plugs are designed to support different plug
                            standards, making them ideal for versatile appliance usage.
                        </p>

                        <div class="row clearfix">
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"><div class="image"><img src="{{ asset('images/products/multiplug/Untitled-113.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>13A Conversion</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"><div class="image"><img src="{{ asset('images/products/multiplug/Untitled-119-Recovered.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>6 & 16A Conversion Poco</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"><div class="image"><img src="{{ asset('images/products/multiplug/Untitled-120.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Elle Conversion</a></h4></div></div></div>
                        </div>
                    </div>

                    <!-- FEATURES & APPLICATIONS -->
                    <div class="row clearfix">
                        <div class="col-lg-6">
                            <div class="content mt-40">
                                <h3>Key Features</h3>
                                <ul class="list-style-two">
                                    <li><i class="fa fa-check-circle"></i>Supports multiple appliances from single socket</li>
                                    <li><i class="fa fa-check-circle"></i>Strong internal connections for safety</li>
                                    <li><i class="fa fa-check-circle"></i>Durable body construction</li>
                                    <li><i class="fa fa-check-circle"></i>Compact and easy to use design</li>
                                    <li><i class="fa fa-check-circle"></i>Available in multiple configurations</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="content mt-40">
                                <h3>Applications</h3>
                                <ul class="list-style-two">
                                    <li><i class="fa fa-check-circle"></i>Household electrical appliances</li>
                                    <li><i class="fa fa-check-circle"></i>Kitchen and living room usage</li>
                                    <li><i class="fa fa-check-circle"></i>Offices and workstations</li>
                                    <li><i class="fa fa-check-circle"></i>Temporary power extension needs</li>
                                    <li><i class="fa fa-check-circle"></i>Indoor electrical installations</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- TECHNICAL SPECIFICATIONS -->
                    <div class="content mt-40">
                        <h3>Technical Specifications</h3>
                        <table class="table table-bordered table-striped">
                            <tbody>
                                <tr><th>Product Type</th><td>Multi Plugs</td></tr>
                                <tr><th>Pin Type</th><td>5 Pin / Conversion / Multi Configuration</td></tr>
                                <tr><th>Material</th><td>Urea / Polycarbonate</td></tr>
                                <tr><th>Application</th><td>Indoor Electrical Use</td></tr>
                                <tr><th>Usage</th><td>Residential & Commercial</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- WHY CHOOSE -->
                    <div class="content mt-40">
                        <h3>Why Choose SM Switches – Multi Plugs</h3>
                        <ul class="list-style-two">
                            <li><i class="fa fa-check-circle"></i>Designed for safe multi-appliance usage</li>
                            <li><i class="fa fa-check-circle"></i>Manufactured using quality materials</li>
                            <li><i class="fa fa-check-circle"></i>Wide variety of plug combinations</li>
                            <li><i class="fa fa-check-circle"></i>Trusted brand in electrical accessories</li>
                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
@endsection
