@extends('layouts.app')

@section('content')
    <section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
        <div class="auto-container">
            <div class="title-outer text-center">
                <h1 class="title">Modular Switches</h1>
                <ul class="page-breadcrumb">
                    <li><a href="index.html">Home</a></li>
                    <li>Modular Switches</li>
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
                        <h3 class="mt-4">Modular Switches</h3>
                        <p>
                            SM Switches modular switches are designed to deliver smooth operation,
                            reliable performance, and a modern look for residential and commercial
                            electrical installations.
                        </p>
                        <p>
                            Our modular switches are manufactured using quality materials and
                            precision engineering to ensure safety, durability, and long service life.
                            They are suitable for homes, offices, shops, and commercial buildings.
                        </p>

                        {{-- new content  --}}


                        {{-- new content  end --}}
                        {{-- <div class="content mt-40">
                            <div class="text">
                                <h3>Available Series</h3>
                                <h3>Cute Series</h3>

                                <p>
                                    Cute Series switches feature a clean and compact design,
                                    making them ideal for modern interiors with a minimal look.
                                </p>

                            </div>

                            <div class="feature-list mt-4">
                                <div class="row clearfix mb-5">
                                    <div class="col-lg-5 mb-3 mb-lg-0">
                                        <img src="{{asset('images/resource/service-d1.jpg') }}" class="img-fluid rounded"
                                            alt="6A 1 Way Switch - Cute Series">
                                    </div>

                                    <!-- Content Right -->
                                    <div class="col-lg-7">
                                        <h4>6A 1 Way Switch</h4>
                                        <p>
                                            This 6A 1 Way switch is ideal for lighting applications
                                            in residential and commercial spaces, providing smooth
                                            and consistent switching.
                                        </p>
                                        <ul>
                                            <li>Current Rating: 6 Amp</li>
                                            <li>Type: 1 Way</li>
                                            <li>Application: Lighting circuits</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="row align-items-center mb-5">
                                    <!-- Content Left -->
                                    <div class="col-lg-7 order-2 order-lg-1">
                                        <h4>10A 2 Way Switch</h4>
                                        <p>
                                            The 10A 2 Way switch allows control of a single light
                                            point from two locations, commonly used in staircases
                                            and corridors.
                                        </p>
                                        <ul>
                                            <li>Current Rating: 10 Amp</li>
                                            <li>Type: 2 Way</li>
                                            <li>Application: Staircase & corridors</li>
                                        </ul>
                                    </div>

                                    <!-- Image Right -->
                                    <div class="col-lg-5 order-1 order-lg-2 mb-3 mb-lg-0">
                                        <img src="{{asset('images/resource/service-d1.jpg') }}" class="img-fluid rounded"
                                            alt="10A 2 Way Switch - Cute Series">
                                    </div>
                                </div>

                                <!-- ================== VARIANT 3 ================== -->
                                <div class="row align-items-center mb-5">
                                    <!-- Image Left -->
                                    <div class="col-lg-5 mb-3 mb-lg-0">
                                        <img src="{{asset('images/resource/service-d1.jpg') }}" class="img-fluid rounded"
                                            alt="Bell Push Switch - Cute Series">
                                    </div>

                                    <!-- Content Right -->
                                    <div class="col-lg-7">
                                        <h4>Bell Push Switch</h4>
                                        <p>
                                            Bell Push switch is designed for doorbell and signaling
                                            purposes, offering quick response and long service life.
                                        </p>
                                        <ul>
                                            <li>Type: Momentary</li>
                                            <li>Application: Door bell & signaling</li>
                                            <li>Design: Compact modular</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                        <div class="content mt-40">
                            <div class="text">
                                <h3>Series Options</h3>
                                <h4 class="color1">Cute Series</h4>

                                <p>
                                    Cute Series modular switches are designed with a compact and minimal
                                    appearance, making them suitable for modern interiors. These switches
                                    offer smooth operation and reliable performance for daily electrical use.
                                </p>
                                {{-- <blockquote class="blockquote-one">Lorem ipsum dolor sit amet, consectetur notted
                                    adipisicing elit sed do eiusmod remaining essentially unchanged Lorem ipsum dolor sit
                                    amet consec tetur</blockquote> --}}
                            </div>
                            <div class="feature-list mt-4">
                                <div class="row clearfix">



                                    <!-- 10A 1 Way Switch -->
                                    <div class="product-block all  pantry fruit col-lg-4 col-md-4 col-sm-12">
                                        <div class="inner-box">
                                            <div class="image">
                                                <img src="{{asset('images/products/ms/2.PNG') }}"
                                                    alt="10A 1 Way Switch - Cute Series">
                                            </div>
                                            <div class="content">
                                                <h4><a>10A 1 Way Switch</a></h4>
                                                {{-- <span class="price">CS-10A-1W</span> --}}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- 10A 2 Way Switch -->
                                    <div class="product-block all  pantry fruit col-lg-4 col-md-4 col-sm-12">
                                        <div class="inner-box">
                                            <div class="image">
                                                <img src="{{asset('images/products/ms/3.PNG') }}"
                                                    alt="10A 2 Way Switch - Cute Series">
                                            </div>
                                            <div class="content">
                                                <h4><a>10A 2 Way Switch</a></h4>
                                                {{-- <span class="price">CS-10A-2W</span> --}}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- 16A 1 Way Switch -->
                                    <div class="product-block all  pantry fruit col-lg-4 col-md-4 col-sm-12">
                                        <div class="inner-box">
                                            <div class="image">
                                                <img src="{{asset('images/products/ms/4.PNG') }}"
                                                    alt="16A 1 Way Switch - Cute Series">
                                            </div>
                                            <div class="content">
                                                <h4><a>16A 1 Way Switch</a></h4>
                                                {{-- <span class="price">CS-16A-1W</span> --}}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- 20A 1 Way Switch -->
                                    <div class="product-block all  pantry fruit col-lg-4 col-md-4 col-sm-12">
                                        <div class="inner-box">
                                            <div class="image">
                                                <img src="{{asset('images/products/ms/1.PNG') }}"
                                                    alt="20A 1 Way Switch - Cute Series">
                                            </div>
                                            <div class="content">
                                                <h4><a>20A 1 Way Switch</a></h4>
                                                {{-- <span class="price">CS-20A-1W</span> --}}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Bell Push Switch -->
                                    <div class="product-block all pantry fruit col-lg-4 col-md-4 col-sm-12">
                                        <div class="inner-box">
                                            <div class="image">
                                                <img src="{{asset('images/products/ms/2.PNG') }}"
                                                    alt="Bell Push Switch - Cute Series">
                                            </div>
                                            <div class="content">
                                                <h4><a>10A Bell Push Switch</a></h4>
                                                {{-- <span class="price">CS-BELL</span> --}}
                                            </div>
                                        </div>
                                    </div>


                                    {{-- <div class="col-lg-6 col-md-6 col-sm-12 column">
                                        <img class="mb-3" src="{{asset('images/resource/service-d1.jpg') }}"
                                            alt="images" />
                                        <p>Lorem ipsum dolor sit amet consec adipis elit Dolor repellat pariatur temporibus
                                            doloribus hic conse quatur copy typing refreshing</p>
                                    </div> --}}
                                </div>
                            </div>
                        </div>
                        <div class="content mt-40">
                            <div class="text">

                                <h4 class="color1">Flat Seriess</h4>

                                <p>
                                    Flat Series modular switches are designed with a sleek flat-surface finish,
                                    giving a premium and modern appearance. These switches offer smooth operation,
                                    strong build quality, and are suitable for residential as well as commercial
                                    electrical installations.
                                </p>

                            </div>
                            <div class="feature-list mt-4">
                                <div class="row clearfix">
                                    <!-- 6A 1 Way Switch -->


                                    <!-- 10A 1 Way Switch -->
                                    <!-- 10A 1 Way Switch -->
                                    <div class="product-block all pantry fruit col-lg-4 col-md-4 col-sm-12">
                                        <div class="inner-box">
                                            <div class="image">
                                                <img src="{{asset('images/products/ms/5.PNG') }}"
                                                    alt="10A 1 Way Switch - Flat Series">
                                            </div>
                                            <div class="content">
                                                <h4><a>10A 1 Way Switch</a></h4>
                                                {{-- <span class="price">FS-10A-1W</span> --}}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- 10A 2 Way Switch -->
                                    <div class="product-block all pantry fruit col-lg-4 col-md-4 col-sm-12">
                                        <div class="inner-box">
                                            <div class="image">
                                                <img src="{{asset('images/products/ms/6.PNG') }}"
                                                    alt="10A 2 Way Switch - Flat Series">
                                            </div>
                                            <div class="content">
                                                <h4><a>10A 2 Way Switch</a></h4>
                                                {{-- <span class="price">FS-10A-2W</span> --}}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- 16A 1 Way Switch -->
                                    <div class="product-block all pantry fruit col-lg-4 col-md-4 col-sm-12">
                                        <div class="inner-box">
                                            <div class="image">
                                                <img src="{{asset('images/products/ms/7.PNG') }}"
                                                    alt="16A 1 Way Switch - Flat Series">
                                            </div>
                                            <div class="content">
                                                <h4><a>16A 1 Way Switch</a></h4>
                                                {{-- <span class="price">FS-16A-1W</span> --}}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- 16A 2 Way Switch -->


                                    <!-- 25A Porcelain Switch -->
                                    <div class="product-block all pantry fruit col-lg-4 col-md-4 col-sm-12">
                                        <div class="inner-box">
                                            <div class="image">
                                                <img src="{{asset('images/products/ms/8.PNG') }}"
                                                    alt="25A Porcelain Switch - Flat Series">
                                            </div>
                                            <div class="content">
                                                <h4><a>25A Porcelain Switch</a></h4>
                                                {{-- <span class="price">FS-25A-P</span> --}}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Bell Push Switch -->
                                    <div class="product-block all pantry fruit col-lg-4 col-md-4 col-sm-12">
                                        <div class="inner-box">
                                            <div class="image">
                                                <img src="{{asset('images/products/ms/5.PNG') }}"
                                                    alt="Bell Push Switch - Flat Series">
                                            </div>
                                            <div class="content">
                                                <h4><a>10A Bell Push Switch</a></h4>
                                                {{-- <span class="price">FS-BELL</span> --}}
                                            </div>
                                        </div>
                                    </div>




                                </div>
                            </div>
                        </div>
                        <div class="content mt-40">
                            <div class="text">

                                <h4 class="color1">Yuvi Series</h4>

                                <p>
                                    Yuvi Series modular switches are crafted with a modern and stylish design,
                                    offering a balance of appearance and performance. These switches provide
                                    smooth operation, reliable durability, and are ideal for premium residential
                                    and commercial electrical fittings.
                                </p>

                            </div>
                            <div class="feature-list mt-4">
                                <div class="row clearfix">
                                    <!-- 6A 1 Way Switch -->


                                    <!-- 6A 1 Way Switch -->
                                    <div class="product-block all pantry fruit col-lg-4 col-md-4 col-sm-12">
                                        <div class="inner-box">
                                            <div class="image">
                                                <img src="{{asset('images/products/ms/12.PNG') }}"
                                                    alt="6A 1 Way Switch - Yuvi Series">
                                            </div>
                                            <div class="content">
                                                <h4><a>6A 1 Way Switch</a></h4>
                                                {{-- <span class="price">YS-6A-1W</span> --}}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- 6A 2 Way Switch -->
                                    <div class="product-block all pantry fruit col-lg-4 col-md-4 col-sm-12">
                                        <div class="inner-box">
                                            <div class="image">
                                                <img src="{{asset('images/products/ms/11.PNG') }}"
                                                    alt="6A 2 Way Switch - Yuvi Series">
                                            </div>
                                            <div class="content">
                                                <h4><a>6A 2 Way Switch</a></h4>
                                                {{-- <span class="price">YS-6A-2W</span> --}}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- 10A 1 Way Switch -->


                                    <!-- 16A 1 Way Switch -->
                                    <div class="product-block all pantry fruit col-lg-4 col-md-4 col-sm-12">
                                        <div class="inner-box">
                                            <div class="image">
                                                <img src="{{asset('images/products/ms/9.PNG') }}"
                                                    alt="16A 1 Way Switch - Yuvi Series">
                                            </div>
                                            <div class="content">
                                                <h4><a>16A 1 Way Switch</a></h4>
                                                {{-- <span class="price">YS-16A-1W</span> --}}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Bell Push Switch -->
                                    <div class="product-block all pantry fruit col-lg-4 col-md-4 col-sm-12">
                                        <div class="inner-box">
                                            <div class="image">
                                                <img src="{{asset('images/products/ms/10.PNG') }}"
                                                    alt="Bell Push Switch - Yuvi Series">
                                            </div>
                                            <div class="content">
                                                <h4><a>6A Bell Push Switch</a></h4>
                                                {{-- <span class="price">YS-BELL</span> --}}
                                            </div>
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
                                        <li><i class="fa fa-check-circle"></i>Smooth and reliable switching mechanism</li>
                                        <li><i class="fa fa-check-circle"></i>High-quality insulating material for safety
                                        </li>
                                        <li><i class="fa fa-check-circle"></i>Durable construction for long service life
                                        </li>
                                        <li><i class="fa fa-check-circle"></i>Modern design compatible with modular plates
                                        </li>
                                        <li><i class="fa fa-check-circle"></i>Easy installation and low maintenance</li>

                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 column">
                                <div class="content mt-40">
                                    <div class="text">
                                        <h3>Applications</h3>
                                    </div>
                                    <ul class="list-style-two mb-0">
                                        <li> <i class="fa fa-check-circle"></i>Residential homes and apartments</li>
                                        <li> <i class="fa fa-check-circle"></i>Commercial offices and shops</li>
                                        <li> <i class="fa fa-check-circle"></i>Hotels, hospitals, and institutions</li>
                                        <li> <i class="fa fa-check-circle"></i>Retail and commercial buildings</li>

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
                                            <td>Modular Switches</td>
                                        </tr>
                                        <tr>
                                            <td>Current Rating</td>
                                            <td>6A / 10A / 16A / 20A / 25A</td>
                                        </tr>
                                        <tr>
                                            <td>Switch Type</td>
                                            <td>1 Way / 2 Way / Bell Push</td>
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
                                            <td>Finish Options</td>
                                            <td>Standard & selected porcelain variants</td>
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

                                <li> <i class="fa fa-check-circle"></i>Wide range of modular switches and variants</li>
                                <li> <i class="fa fa-check-circle"></i>Consistent quality and reliable performance</li>
                                <li> <i class="fa fa-check-circle"></i>Trusted by electricians, retailers, and contractors
                                </li>
                                <li> <i class="fa fa-check-circle"></i>Suitable for residential and commercial projects
                                </li>
                            </ul>
                        </div>
                        {{-- <div class="innerpage mt-25">
                            <h3>Frequently Asked Question</h3>
                            <p>Lorem ipsum is simply free text used by copytyping refreshing. Neque porro est qui dolorem
                                ipsum quia quaed inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.
                            </p>
                            <ul class="accordion-box wow fadeInRight">
                                <!--Block-->
                                <li class="accordion block">
                                    <div class="acc-btn">Is my technology allowed on tech?
                                        <div class="icon fa fa-plus"></div>
                                    </div>
                                    <div class="acc-content">
                                        <div class="content">
                                            <div class="text">There are many variations of passages the majority have
                                                suffered alteration in some fo injected humour, or randomised words
                                                believable.</div>
                                        </div>
                                    </div>
                                </li>
                                <!--Block-->
                                <li class="accordion block active-block">
                                    <div class="acc-btn active">How to soft launch your business?
                                        <div class="icon fa fa-plus"></div>
                                    </div>
                                    <div class="acc-content current">
                                        <div class="content">
                                            <div class="text">There are many variations of passages the majority have
                                                suffered alteration in some fo injected humour, or randomised words
                                                believable.</div>
                                        </div>
                                    </div>
                                </li>
                                <!--Block-->
                                <li class="accordion block">
                                    <div class="acc-btn">How to turn visitors into contributors
                                        <div class="icon fa fa-plus"></div>
                                    </div>
                                    <div class="acc-content">
                                        <div class="content">
                                            <div class="text">There are many variations of passages the majority have
                                                suffered alteration in some fo injected humour, or randomised words
                                                believable.</div>
                                        </div>
                                    </div>
                                </li>
                                <!--Block-->
                                <li class="accordion block">
                                    <div class="acc-btn">How can i find my solutions?
                                        <div class="icon fa fa-plus"></div>
                                    </div>
                                    <div class="acc-content">
                                        <div class="content">
                                            <div class="text">There are many variations of passages the majority have
                                                suffered alteration in some fo injected humour, or randomised words
                                                believable.</div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div> --}}
                    </div>
                </div>
                <!--End Services Details Content-->
            </div>
        </div>
    </section>
@endsection
