@extends('layouts.app')

@section('content')
    <section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
        <div class="auto-container text-center">
            <h1 class="title">Modular Gang Box</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li>Modular Gang Box</li>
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

                        <h3 class="mt-4">Modular Gang Box</h3>

                        <p>
                            SM Switches Modular Gang Boxes are designed for safe and convenient surface
                            mounting of modular switches, sockets, and accessories.
                        </p>

                        <p>
                            These gang boxes offer durable construction, precise module alignment, and
                            aesthetic finish suitable for residential and commercial installations.
                        </p>

                        <!-- ================= AVAILABLE VARIANTS ================= -->
                        <div class="content mt-40">
                            <h3>Available Options</h3>

                            <div class="row clearfix">

                                <!-- WHITE -->
                                <div class="product-block col-lg-6 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/gang-box/Untitled-1.png') }}"
                                                alt="Modular Gang Box White">
                                        </div>
                                        <div class="content">
                                            <h4><a>Modular Gang Box – Elvin White</a></h4>
                                         <span class="price">Avaliable Size: 1M to 18M</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- SILVERLINE -->
                                <div class="product-block col-lg-6 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/gang-box/Untitled-6.png') }}"
                                                alt="Modular Gang Box Silverline">
                                        </div>
                                        <div class="content">
                                            <h4><a>Modular Gang Box – Elvin Silverline</a></h4>
                                               <span class="price">Avaliable Size: 1M to 18M</span>
                                    
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-6 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/gang-box/pvc.png') }}"
                                                alt="Modular Gang Box Silverline">
                                        </div>
                                        <div class="content">
                                            <h4><a>PVC Gang Box</a></h4>
                                    
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- ================= KEY FEATURES ================= -->
                        <div class="row clearfix mt-40">
                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <h3>Key Features</h3>
                                <ul class="list-style-two">
                                    <li><i class="fa fa-check-circle"></i>Strong and durable surface mounting design</li>
                                    <li><i class="fa fa-check-circle"></i>Compatible with modular switches and sockets</li>
                                    <li><i class="fa fa-check-circle"></i>Neat module alignment for clean installation</li>
                                    <li><i class="fa fa-check-circle"></i>High-quality insulating material</li>
                                    <li><i class="fa fa-check-circle"></i>Available in elegant White and Silverline finishes</li>
                                </ul>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <h3>Applications</h3>
                                <ul class="list-style-two">
                                    <li><i class="fa fa-check-circle"></i>Residential electrical installations</li>
                                    <li><i class="fa fa-check-circle"></i>Commercial offices and shops</li>
                                    <li><i class="fa fa-check-circle"></i>Surface wiring applications</li>
                                    <li><i class="fa fa-check-circle"></i>Renovation and retrofit projects</li>
                                    <li><i class="fa fa-check-circle"></i>Utility and service areas</li>
                                </ul>
                            </div>
                        </div>

                        <!-- ================= TECHNICAL SPECIFICATION ================= -->
                        <div class="content mt-40">
                            <h3>Technical Specifications</h3>

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Finish</th>
                                            <th>Module Size</th>
                                            <th>Available Options</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <tr>
                                            <td rowspan="9"><strong>Elvin White</strong></td>
                                            <td>1 Module</td>
                                            <td>1M</td>
                                        </tr>
                                        <tr>
                                            <td>2 Module</td>
                                            <td>2M</td>
                                        </tr>
                                        <tr>
                                            <td>3 Module</td>
                                            <td>3M</td>
                                        </tr>
                                        <tr>
                                            <td>4 Module</td>
                                            <td>4M</td>
                                        </tr>
                                        <tr>
                                            <td>6 Module</td>
                                            <td>6M</td>
                                        </tr>
                                        <tr>
                                            <td>8 Module (Horizontal)</td>
                                            <td>8M HZ</td>
                                        </tr>
                                        <tr>
                                            <td>8 Module (Square)</td>
                                            <td>8M SQ</td>
                                        </tr>
                                        <tr>
                                            <td>12 Module</td>
                                            <td>12M</td>
                                        </tr>
                                        <tr>
                                            <td>18 Module</td>
                                            <td>18M</td>
                                        </tr>

                                        <tr>
                                            <td rowspan="8"><strong>Elvin Silverline</strong></td>
                                            <td>2 Module</td>
                                            <td>2M</td>
                                        </tr>
                                        <tr>
                                            <td>3 Module</td>
                                            <td>3M</td>
                                        </tr>
                                        <tr>
                                            <td>4 Module</td>
                                            <td>4M</td>
                                        </tr>
                                        <tr>
                                            <td>6 Module</td>
                                            <td>6M</td>
                                        </tr>
                                        <tr>
                                            <td>8 Module (Horizontal)</td>
                                            <td>8M HZ</td>
                                        </tr>
                                        <tr>
                                            <td>8 Module (Square)</td>
                                            <td>8M SQ</td>
                                        </tr>
                                        <tr>
                                            <td>12 Module</td>
                                            <td>12M</td>
                                        </tr>
                                        <tr>
                                        
                                            <td>18 Module</td>
                                            <td>18M</td>
                                        </tr>
 <tr>
                <td rowspan="10"><strong>PVC Gang Box</strong></td>
                <td>1 Way Gang Box</td>
                <td>1 Way</td>
            </tr>
            <tr><td>2 Way Gang Box</td><td>2 Way</td></tr>
            <tr><td>3 Way Gang Box</td><td>3 Way</td></tr>
            <tr><td>4 Way Gang Box</td><td>4 Way</td></tr>
            <tr><td>5 Way Gang Box</td><td>5 Way</td></tr>
            <tr><td>6 Way Gang Box</td><td>6 Way</td></tr>
            <tr><td>7 Way Gang Box</td><td>7 Way</td></tr>
            <tr><td>8 Way Gang Box</td><td>8 Way</td></tr>
            <tr><td>15A Gang Box</td><td>15A – 1 Way</td></tr>
            <tr><td>15A Gang Box</td><td>15A – 2 Way</td></tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- ================= WHY CHOOSE ================= -->
                        <div class="content mt-40">
                            <h3>Why Choose SM Switches – Modular Gang Box</h3>
                            <ul class="list-style-two">
                                <li><i class="fa fa-check-circle"></i>Precision engineered for modular fittings</li>
                                <li><i class="fa fa-check-circle"></i>Reliable surface mounting solution</li>
                                <li><i class="fa fa-check-circle"></i>Durable build with premium finish</li>
                                <li><i class="fa fa-check-circle"></i>Trusted quality for long-term installations</li>
                            </ul>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
