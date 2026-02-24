@extends('layouts.app')

@section('content')


   <section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
        <div class="auto-container">
            <div class="title-outer text-center">
               <h1 class="title">Foot Lights</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li>Foot Lights</li>
                </ul>
            </div>
        </div>
    </section>
 <section class="services-details">
        <div class="container-fluid ">
            <div class="row">
                <!--Start Services Details Sidebar-->
            

            <div class="col-xl-3 col-lg-3">
                @include('pages.partial.service_sidebar')
            </div>

            <div class="col-xl-9 col-lg-9">
                <div class="services-details__content">

                    <h3 class="mt-4">Foot Lights</h3>

                    <p>
                        SM Switches foot lights are designed to provide soft illumination
                        in low-light areas, enhancing visibility, safety, and aesthetics
                        across modern indoor spaces.
                    </p>

                    <p>
                        These lights are commonly installed along staircases, corridors,
                        pathways, and wall panels to ensure safe movement while adding
                        a subtle decorative touch to interiors.
                    </p>

                    <div class="content mt-40">
                        <div class="text">
                            <h3>Available Options</h3>
                            <h4 class="color1">Foot Light Series</h4>
                            <p>
                                The foot light range includes multiple module sizes and
                                night lamp options designed to integrate seamlessly with
                                modular electrical switch plates.
                            </p>
                        </div>

                        <div class="row clearfix">

                            <div class="product-block col-lg-6 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/foot-lights/night-lamp.png') }}"
                                             alt="Night Lamp">
                                    </div>
                                    <div class="content">
                                        <h4><a>Night Lamp</a></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="product-block col-lg-6 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/foot-lights/2m-foot-light.png') }}"
                                             alt="2 Module Foot Light">
                                    </div>
                                    <div class="content">
                                        <h4><a>2 Module Foot Light</a></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="product-block col-lg-6 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/foot-lights/3m-foot-light.png') }}"
                                             alt="3 Module Foot Light">
                                    </div>
                                    <div class="content">
                                        <h4><a>3 Module Foot Light</a></h4>
                                    </div>
                                </div>
                            </div>

                            <div class="product-block col-lg-6 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/foot-lights/Crabtree-ATHENA-4-M-Led-Footlight.png') }}"
                                             alt="4 Module Foot Light">
                                    </div>
                                    <div class="content">
                                        <h4><a>4 Module Foot Light</a></h4>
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
                                    <li><i class="fa fa-check-circle"></i>Provides soft and comfortable illumination</li>
                                    <li><i class="fa fa-check-circle"></i>Enhances safety in low-light indoor areas</li>
                                    <li><i class="fa fa-check-circle"></i>Compatible with modular electrical plates</li>
                                    <li><i class="fa fa-check-circle"></i>Energy-efficient and long-lasting performance</li>
                                    <li><i class="fa fa-check-circle"></i>Clean design suitable for modern interiors</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="content mt-40">
                                <h3>Applications</h3>
                                <ul class="list-style-two mb-0">
                                    <li><i class="fa fa-check-circle"></i>Staircases and passage areas</li>
                                    <li><i class="fa fa-check-circle"></i>Residential corridors and hallways</li>
                                    <li><i class="fa fa-check-circle"></i>Hotels and hospitality interiors</li>
                                    <li><i class="fa fa-check-circle"></i>Commercial walkways and offices</li>
                                    <li><i class="fa fa-check-circle"></i>Indoor decorative lighting applications</li>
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
                                    <td>Foot Lights</td>
                                </tr>
                                <tr>
                                    <th>Mounting Type</th>
                                    <td>Modular</td>
                                </tr>
                                <tr>
                                    <th>Application</th>
                                    <td>Indoor lighting</td>
                                </tr>
                                <tr>
                                    <th>Light Type</th>
                                    <td>LED / Night Lamp</td>
                                </tr>
                                <tr>
                                    <th>Usage</th>
                                    <td>Residential & Commercial</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="content mt-40">
                        <h3>Why Choose SM Switches – Foot Lights</h3>
                        <ul class="list-style-two mb-0">
                            <li><i class="fa fa-check-circle"></i>Trusted brand for safe and decorative lighting</li>
                            <li><i class="fa fa-check-circle"></i>Designed for smooth illumination and long life</li>
                            <li><i class="fa fa-check-circle"></i>Seamless integration with modular switch systems</li>
                            <li><i class="fa fa-check-circle"></i>Preferred by designers and electricians</li>
                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection
