@extends('layouts.app')

@section('content')
    <section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
        <div class="auto-container">
            <div class="title-outer text-center">
                <h1 class="title">Electrical Holders</h1>
                <ul class="page-breadcrumb">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li>Electrical Holders</li>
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

                        <h3 class="mt-4">Electrical Holders</h3>

                        <p>
                            Electrical holders are essential wiring accessories used for safely
                            mounting lamps and bulbs in residential, commercial, and industrial
                            electrical installations.
                        </p>

                        <p>
                            SM Switches offers a wide range of electrical holders manufactured
                            using quality insulating materials to ensure safety, durability,
                            and reliable performance.
                        </p>
                        <!-- ================= SERIES 3 ================= -->
                        <div class="content mt-40">
                            <h4 class="color1">Angle & Batten Holders</h4>
                            <p>
                                Angle and batten holders are designed for wall and ceiling
                                mounting, providing flexible lighting installation options.
                            </p>

                            <div class="row clearfix">
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/Cute.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Fancy AH/BH B. Body Cute</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/Zigma.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Fancy AH/BH B. Body Zigma</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/Jumbo.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Jumbo BH Fancy B. Body Jumbo</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/Roux.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Roux</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/Piano.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Piano</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/Casino.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Casino</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/Elle.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Elle</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/angle-Cute.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Ceiling Rose Cute</a></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ================= SERIES 4 ================= -->
                        <div class="content mt-40">
                            <h4 class="color1">Modular & Decorative Holders</h4>
                            <p>
                                Modular and decorative holders are designed for modern interiors,
                                offering compatibility with modular plates and fittings.
                            </p>

                            <div class="row clearfix">
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/modularSquare.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Ceiling Rose Square</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/modularElle.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Batten Holder Elle</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/modularDecor.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Batten Holder Decor </a></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ================= SERIES 1 ================= -->
                        <div class="content mt-40">
                            <h4 class="color1">Heavy Ring Holders</h4>
                            <p>
                                Heavy ring holders are designed for strong grip and stable lamp
                                support, suitable for daily lighting applications.
                            </p>

                            <div class="row clearfix">
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/zi.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Pendent Holder Zigma</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/hero-m.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Multi Holder Zigma</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/hero.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Pendent Holder Hero</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/hero-m.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Multi Holder Hero</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/style.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Pendent Holder Polypack Style</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/hero-m.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Multi Holder Polypack Style</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/heavy-Cute.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Pendent Holder Polypack Cute</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/heavy-CuteMulti.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Multi Holder Polypack Cute</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/heavy-Cute.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Pendent Holder Casino</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/heavy-CuteMulti.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Multi Holder Casino</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/Wood.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Pendent Holder Poly Pack Wood</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/multi-Wood.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Multi Holder Poly Pack Wood</a></h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/Untitled-78.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Pendent Holder Fancy Polypack</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/Untitled-79.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Multi Holder Fancy Polypack</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/Untitled-80.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Skirt Holder Crazy Poly Pack</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/Untitled-81.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Skirt Multi Holder Crazy Poly Pack</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/Untitled-82.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Skirt Holder Orange</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/Untitled-83.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Skirt Holder Raddix</a></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ================= SERIES 2 ================= -->
                        <div class="content mt-40">
                            <h4 class="color1">ADAPTORS</h4>
                            <p>
                                ADAPTORS are designed to convert standard holders for
                                specialized lamp fittings, enhancing versatility in lighting
                                installations.
                            </p>

                            <div class="row clearfix">
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/Untitled-84.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Parallel Adaptor</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/Untitled-85.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>2 Pin Parallel Adaptor</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/Untitled-86.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Single Adaptor PC Canna Heavy Brass</a></h4>
                                        </div>
                                    </div>
                                </div>
                           
                            </div>
                        </div>
                        <div class="content mt-40">
                            <h4 class="color1">BURFI HOLDERS (Polycarbonate)</h4>
                            <p>
                                Polycarbonate BURFI HOLDERS offer enhanced strength and
                                long service life for demanding electrical environments.
                            </p>

                            <div class="row clearfix">
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/Victoria.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Burfi Holder Victoria</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/001.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Burfi Holder 001</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/002.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Burfi Holder 002</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/holders/spcket_holder.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Socket Type Sheet Holder</a></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>







                        <!-- FEATURES & APPLICATIONS -->
                        <div class="row clearfix">
                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <div class="content mt-40">
                                    <h3>Key Features</h3>
                                    <ul class="list-style-two mb-0">
                                        <li><i class="fa fa-check-circle"></i>Secure bulb holding and stable electrical
                                            contact</li>
                                        <li><i class="fa fa-check-circle"></i>Manufactured using quality insulating
                                            materials</li>
                                        <li><i class="fa fa-check-circle"></i>Available in urea and polycarbonate options
                                        </li>
                                        <li><i class="fa fa-check-circle"></i>Designed for long service life</li>
                                        <li><i class="fa fa-check-circle"></i>Compatible with various lighting applications
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <div class="content mt-40">
                                    <h3>Applications</h3>
                                    <ul class="list-style-two mb-0">
                                        <li><i class="fa fa-check-circle"></i>Residential lighting installations</li>
                                        <li><i class="fa fa-check-circle"></i>Commercial and office lighting</li>
                                        <li><i class="fa fa-check-circle"></i>Industrial electrical setups</li>
                                        <li><i class="fa fa-check-circle"></i>Decorative and functional lighting</li>
                                        <li><i class="fa fa-check-circle"></i>Ceiling and wall mounted fixtures</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- TECHNICAL SPECIFICATIONS -->
                        <div class="content mt-40">
                            <h3>Technical Specifications</h3>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped align-middle">
                                    <tbody>
                                        <tr>
                                            <th>Product Type</th>
                                            <td>Electrical Holders</td>
                                        </tr>
                                        <tr>
                                            <th>Mounting Type</th>
                                            <td>Ceiling / Wall Mounted</td>
                                        </tr>
                                        <tr>
                                            <th>Material</th>
                                            <td>Urea / Polycarbonate</td>
                                        </tr>
                                        <tr>
                                            <th>Application</th>
                                            <td>Indoor Lighting Installations</td>
                                        </tr>
                                        <tr>
                                            <th>Usage</th>
                                            <td>Residential & Commercial</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- WHY CHOOSE -->
                        <div class="content mt-40">
                            <h3>Why Choose SM Switches – Electrical Holders</h3>
                            <ul class="list-style-two mb-0">
                                <li><i class="fa fa-check-circle"></i>Wide range of holder designs and types</li>
                                <li><i class="fa fa-check-circle"></i>Designed for safety and durability</li>
                                <li><i class="fa fa-check-circle"></i>Trusted quality across lighting applications</li>
                                <li><i class="fa fa-check-circle"></i>Preferred by electricians and installers</li>
                            </ul>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
