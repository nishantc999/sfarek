@extends('layouts.app')

@section('content')
<section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
    <div class="auto-container">
        <div class="title-outer text-center">
            <h1 class="title">Plug Tops</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li>Plug Tops</li>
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

                    <h3 class="mt-4">Plug Tops</h3>

                    <p>
                        Plug tops are essential electrical accessories used to connect appliances
                        safely to power sources. They ensure stable current flow and protect
                        electrical connections during daily use.
                    </p>

                    <p>
                        SM Switches plug tops are manufactured using quality materials and
                        precision engineering to deliver safety, durability, and dependable
                        performance for residential and commercial applications.
                    </p>

                    <!-- ================= SERIES 1 ================= -->
                    <div class="content mt-40">
                        <h4 class="color1">2 Pin Top (Male Pin)</h4>
                        <p>
                            2 Pin top plugs are designed for low-power appliances and general
                            household electrical usage.
                        </p>

                        <div class="row clearfix">
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/Untitled-190.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Hero</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/2.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Magic</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/Untitled-3.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Piano</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/Untitled-3.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Casino</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/Untitled-4png.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Pearl</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/Untitled-5.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Eva</a></h4></div></div></div>
                        </div>
                    </div>

                    <!-- ================= SERIES 2 ================= -->
                    <div class="content mt-40">
                        <h4 class="color1">2 Pin Top – 3 Part Super Pin</h4>
                        <p>
                            3 Part super pin plug tops provide enhanced grip and stronger
                            internal connections for improved safety.
                        </p>

                        <div class="row clearfix">
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/Untitled-6.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Flower</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/Untitled-7.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Pansy</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/Untitled-8.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Champion</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/Untitled-9.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Alec</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/Untitled-10.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>AR-02</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/Untitled-1112.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Jio</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/Untitled-12.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Regal</a></h4></div></div></div>
                        </div>
                    </div>

                    <!-- ================= SERIES 3 ================= -->
                    <div class="content mt-40">
                        <h4 class="color1">Male / Female Plug Tops</h4>
                        <p>
                            Male and female plug tops are used for extension and connection
                            flexibility in electrical setups.
                        </p>

                        <div class="row clearfix">
                            {{-- <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/bell-push.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Hero</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/bell-push.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Magic</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/bell-push.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Piano</a></h4></div></div></div> --}}
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/Untitled-103.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Casino</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/Untitled-104.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Flower</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/Untitled-105.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Pansy</a></h4></div></div></div>
                            {{-- <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/Unt.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Champion</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/bell.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Alec</a></h4></div></div></div> --}}
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/Untitled-106.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>AR-02</a></h4></div></div></div>
                        </div>
                    </div>

                    <!-- ================= SERIES 4 ================= -->
                    <div class="content mt-40">
                        <h4 class="color1">3 Pin Plug Tops</h4>
                        <p>
                            3 Pin plug tops are designed for appliances requiring earthing
                            and higher current handling capacity.
                        </p>

                        <div class="row clearfix">
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/Untitled-11.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Colour</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/Untitled-1.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Piano</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/Untitled-109.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Glamour</a></h4></div></div></div>
                            <div class="product-block col-lg-3 col-md-4 col-sm-12"><div class="inner-box"> <div class="image"><img src="{{ asset('images/products/plug/Untitled-1111.png') }}"alt="2M Bell Push Switch"></div><div class="content"><h4><a>Kia</a></h4></div></div></div>
                        </div>
                    </div>

                    <!-- FEATURES & APPLICATIONS -->
                    <div class="row clearfix">
                        <div class="col-lg-6">
                            <div class="content mt-40">
                                <h3>Key Features</h3>
                                <ul class="list-style-two">
                                    <li><i class="fa fa-check-circle"></i>Strong and secure pin connections</li>
                                    <li><i class="fa fa-check-circle"></i>High quality insulating body</li>
                                    <li><i class="fa fa-check-circle"></i>Designed for long service life</li>
                                    <li><i class="fa fa-check-circle"></i>Safe electrical performance</li>
                                    <li><i class="fa fa-check-circle"></i>Wide range of designs and styles</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="content mt-40">
                                <h3>Applications</h3>
                                <ul class="list-style-two">
                                    <li><i class="fa fa-check-circle"></i>Household appliances</li>
                                    <li><i class="fa fa-check-circle"></i>Electrical extension boards</li>
                                    <li><i class="fa fa-check-circle"></i>Commercial electrical setups</li>
                                    <li><i class="fa fa-check-circle"></i>Low and medium power devices</li>
                                    <li><i class="fa fa-check-circle"></i>Indoor electrical usage</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- TECHNICAL SPECIFICATIONS -->
                    <div class="content mt-40">
                        <h3>Technical Specifications</h3>
                        <table class="table table-bordered table-striped">
                            <tbody>
                                <tr><th>Product Type</th><td>Plug Tops</td></tr>
                                <tr><th>Pin Type</th><td>2 Pin / 3 Pin / Male & Female</td></tr>
                                <tr><th>Material</th><td>Urea / Polycarbonate</td></tr>
                                <tr><th>Application</th><td>Indoor Electrical Use</td></tr>
                                <tr><th>Usage</th><td>Residential & Commercial</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- WHY CHOOSE -->
                    <div class="content mt-40">
                        <h3>Why Choose SM Switches – Plug Tops</h3>
                        <ul class="list-style-two">
                            <li><i class="fa fa-check-circle"></i>Reliable and safe electrical connectivity</li>
                            <li><i class="fa fa-check-circle"></i>Manufactured using quality-tested materials</li>
                            <li><i class="fa fa-check-circle"></i>Wide variety of designs and ratings</li>
                            <li><i class="fa fa-check-circle"></i>Trusted brand in electrical accessories</li>
                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
@endsection
