@extends('layouts.app')

@section('content')
    <section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
        <div class="auto-container">
            <div class="title-outer text-center">
                <h1 class="title">Modular Junction & Surface Boxes</h1>
                <ul class="page-breadcrumb">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li>Modular Junction & Surface Boxes</li>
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

                        <h3 class="mt-4">Modular Junction & Surface Boxes</h3>

                        <p>
                            SM Switches Modular Junction and Surface Boxes are designed to provide
                            a strong, safe, and durable housing solution for modular electrical
                            wiring systems. These boxes ensure secure wire management and long-term
                            performance in residential and commercial installations.
                        </p>

                        <!-- INNER PRODUCTS (ONLY 2) -->
                        <div class="content mt-40">

                                   <div class="text">
                                <h3>Avaliable Options</h3>
                          
                            <h4 class="color1">Modular Junction & Surface Box Series</h4>
                               
                            </div>
                            <div class="row clearfix">

                                <div class="product-block col-lg-6 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/gang-box/metal.png') }}" alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Modular Metal Junction Box</a></h4>
                                         
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-6 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/gang-box/surface.png') }}"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <h4><a>Modular Surface Box</a></h4>
                                      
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
                                    <ul class="list-style-two">
                                        <li><i class="fa fa-check-circle"></i>Available in metal and surface mounting
                                            options</li>
                                        <li><i class="fa fa-check-circle"></i>Strong and durable construction</li>
                                        <li><i class="fa fa-check-circle"></i>Supports all modular switch & socket fittings
                                        </li>
                                        <li><i class="fa fa-check-circle"></i>Accurate cut-outs for easy wiring</li>
                                        <li><i class="fa fa-check-circle"></i>Long-lasting and corrosion resistant</li>

                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 column">
                                <div class="content mt-40">
                                    <div class="text">
                                        <h3>Applications</h3>
                                    </div>

                                    <ul class="list-style-two">
                                        <li><i class="fa fa-check-circle"></i>Residential electrical installations</li>
                                        <li><i class="fa fa-check-circle"></i>Commercial and office wiring</li>
                                        <li><i class="fa fa-check-circle"></i>Surface and concealed wiring systems</li>
                                        <li><i class="fa fa-check-circle"></i>Modular switch & socket setups</li>
                                    </ul>

                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- KEY FEATURES -->


                        <!-- TECHNICAL SPECIFICATIONS -->
                        <div class="content mt-40">
                            <h3>Technical Specifications</h3>

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Product Type</th>
                                            <th>Module Size</th>
                                            <th>Available Dimensions</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <tr>
                                            <td rowspan="9"><strong>Modular Metal Junction Box</strong></td>
                                            <td>1M</td>
                                            <td>3” × 3”</td>
                                        </tr>
                                        <tr>
                                            <td>2M</td>
                                            <td>3” × 3”</td>
                                        </tr>
                                        <tr>
                                            <td>3M</td>
                                            <td>4” × 3”</td>
                                        </tr>
                                        <tr>
                                            <td>4M</td>
                                            <td>5” × 3”</td>
                                        </tr>
                                        <tr>
                                            <td>6M</td>
                                            <td>8” × 3”</td>
                                        </tr>
                                        <tr>
                                            <td>8M (HZ)</td>
                                            <td>9” × 3”</td>
                                        </tr>
                                        <tr>
                                            <td>8M (SQ)</td>
                                            <td>5” × 5”</td>
                                        </tr>
                                        <tr>
                                            <td>12M</td>
                                            <td>8” × 6”</td>
                                        </tr>
                                        <tr>
                                            <td>18M</td>
                                            <td>8” × 8”</td>
                                        </tr>

                                        <tr>
                                            <td rowspan="9"><strong>Modular Surface Box</strong></td>
                                            <td>1M</td>
                                            <td>3” × 3”</td>
                                        </tr>
                                        <tr>
                                            <td>2M</td>
                                            <td>3” × 3”</td>
                                        </tr>
                                        <tr>
                                            <td>3M</td>
                                            <td>4” × 3”</td>
                                        </tr>
                                        <tr>
                                            <td>4M</td>
                                            <td>5” × 3”</td>
                                        </tr>
                                        <tr>
                                            <td>6M</td>
                                            <td>8” × 3”</td>
                                        </tr>
                                        <tr>
                                            <td>8M (HZ)</td>
                                            <td>10” × 3”</td>
                                        </tr>
                                        <tr>
                                            <td>8M (SQ)</td>
                                            <td>5” × 5”</td>
                                        </tr>
                                        <tr>
                                            <td>12M</td>
                                            <td>8” × 6”</td>
                                        </tr>
                                        <tr>
                                            <td>18M</td>
                                            <td>8” × 8”</td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- WHY CHOOSE -->
                        <div class="content mt-40">
                            <h3>Why Choose SM Switches</h3>
                            <ul class="list-style-two">
                                <li><i class="fa fa-check-circle"></i>Precision engineered electrical accessories</li>
                                <li><i class="fa fa-check-circle"></i>Compatible with all modular systems</li>
                                <li><i class="fa fa-check-circle"></i>Trusted by electricians and contractors</li>
                                <li><i class="fa fa-check-circle"></i>Designed for safety and durability</li>
                            </ul>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
