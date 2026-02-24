@extends('layouts.app')
@section('content')
    <!-- Start main-content -->
    <section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
        <div class="auto-container">
            <div class="title-outer text-center">
                <h1 class="title">About Us</h1>
                <ul class="page-breadcrumb">
                    <li><a href="{{route('home')}}">Home</a></li>
                    <li>About Us</li>
                </ul>
            </div>
        </div>
    </section>
    <!-- end main-content -->

    <!-- About Section -->
    <section class="about-section-eight style-two pt-120">
        <div class="auto-container">
            <div class="row">
                <div class="content-column col-xl-6 col-lg-7 col-md-12 col-sm-12 order-2 wow fadeInRight"
                    data-wow-delay="600ms">
                    <div class="inner-column">
                        <div class="sec-title">
                            <span class="sub-title">About Us</span>
                            <h2>Delivering Reliable Electrical Solutions</h2>
                            <div class="text">
                                SM Switches is a trusted manufacturer and supplier of high-quality
                                electrical products designed for safety, durability, and everyday
                                performance. Our product range is developed to meet the evolving needs
                                of residential, commercial, and industrial electrical installations,
                                backed by consistent quality control and modern manufacturing practices.
                            </div>
                        </div>

                        <ul class="list-style-two">
                            <li>
                                <i class="fa fa-check-circle"></i>
                                Wide range of modular and surface electrical products
                            </li>
                            <li>
                                <i class="fa fa-check-circle"></i>
                                Focused on quality manufacturing and safety standards
                            </li>
                            <li>
                                <i class="fa fa-check-circle"></i>
                                Trusted by electricians, retailers, and industry professionals
                            </li>
                        </ul>



                    </div>
                </div>

                <!-- Image Column -->
                <div class="image-column col-xl-6 col-lg-5 col-md-12 col-sm-12">
                    <div class="inner-column wow fadeInLeft">
                        <figure class="image-1 overlay-anim wow fadeInUp"><img src="{{asset('images/about/500by600.jpg')}}"
                                alt=""></figure>
                        <figure class="image-2 overlay-anim wow fadeInRight"><img src="{{asset('images/about/215.jpeg')}}"
                                alt=""></figure>
                        <div class="experience bounce-y">
                            <div class="inner">
                                <i class="icon flaticon-023-telephone-socket"></i>
                                <div class="text"><strong>30+</strong> Years of <br />experience</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="about-section-eight style-two pt-120">
        <div class="auto-container">
            <div class="row">
                <div class="content-column col-xl-6 col-lg-7 col-md-12 col-sm-12 order-2 wow fadeInRight"
                    data-wow-delay="600ms">
                    <div class="inner-column">
                        <div class="sec-title">
                            <span class="sub-title">WHO WE ARE</span>
                            <h2>Trusted Manufacturer of
                                Switches & Electrical Products</h2>
                            <div class="text">SM Switches is a quality-driven electrical manufacturing company specializing in switches, 
							MCB distribution boards, and junction boxes. We focus on delivering safe, durable, and 
							performance-oriented products that meet modern electrical standards for residential, 
							commercial, and industrial applications across diverse environments.</div>
                        </div>

                        <ul class="list-style-two">
                       <li><i class="fa fa-check-circle"></i> Manufacturing Excellence</li>
						<li><i class="fa fa-check-circle"></i> Quality Control & Safety</li>
						<li><i class="fa fa-check-circle"></i> Reliable & Long-Lasting Electrical Solutions</li>

                        </ul>

                        {{-- <div class="btn-box">
                            <div class="founder-info">
                                <div class="thumb"><img src="images/resource/about1-thumb2.jpg" alt=""></div>
                                <h5 class="name">Jessica brown</h5>
                                <span class="designation">Founder of company</span>
                            </div>
                            <a href="page-about.html" class="theme-btn btn-style-one bg-dark"><span
                                    class="btn-title">Explore now</span></a>
                        </div> --}}
                    </div>
                </div>

                <!-- Image Column -->
                <div class="image-column col-xl-6 col-lg-5 col-md-12 col-sm-12">
                    <div class="inner-column wow fadeInLeft">
                        <figure class="image-1 overlay-anim wow fadeInUp"><img src="{{asset('images/about/2.jpg')}}"
                                alt=""></figure>
                        <figure class="image-2 overlay-anim wow fadeInRight"><img src="{{asset('images/resource/about3-2.jpg')}}"
                                alt=""></figure>
                        {{-- <div class="experience bounce-y">
                            <div class="inner">
                                <i class="icon flaticon-023-telephone-socket"></i>
                                <div class="text"><strong>30+</strong> Years of <br />experience</div>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Emd About Section -->

    <!-- Services Section -->
    {{-- <section class="services-section-two">
        <div class="bg bg-image" style="background-image: url(images/background/7.jpg)"></div>
        <div class="auto-container">
            <div class="sec-title text-center">
                <span class="sub-title">WHAT WE DO</span>
                <h2 class="service-title">We Offer Cost Efficient <br />Electrical Services</h2>
            </div>
            <div class="services-carousel owl-carousel owl-theme default-dots">

                <!-- Service Block -->
                <div class="service-block-two">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-service-details.html"><img
                                        src="images/resource/service2-1.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <div class="inner"> <i class="icon flaticon-049-wiring"></i>
                                <h4 class="title"><a href="page-service-details.html">Wiring Solutions</a></h4>
                                <div class="text">Safe, efficient wiring installation and repair for residential and
                                    commercial properties.</div>
                            </div>
                            <a href="page-service-details.html" class="theme-btn btn-style-one dark-bg"><span
                                    class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>

                <!-- Service Block -->
                <div class="service-block-two">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-service-details.html"><img
                                        src="images/resource/service2-2.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <div class="inner"> <i class="icon flaticon-024-socket"></i>
                                <h4 class="title"><a href="page-service-details.html">Air Conditioning</a></h4>
                                <div class="text">Inspections and upgrades to protect from electrical hazards and ensure
                                    compliance.</div>
                            </div>
                            <a href="page-service-details.html" class="theme-btn btn-style-one dark-bg"><span
                                    class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>

                <!-- Service Block -->
                <div class="service-block-two">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-service-details.html"><img
                                        src="images/resource/service2-3.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <div class="inner"> <i class="icon flaticon-001-light-bulb"></i>
                                <h4 class="title"><a href="page-service-details.html">Indoor Lighting</a></h4>
                                <div class="text">Install surge protectors to safeguard appliances and electronics from
                                    power surges.</div>
                            </div>
                            <a href="page-service-details.html" class="theme-btn btn-style-one dark-bg"><span
                                    class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>

                <div class="service-block-two">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-service-details.html"><img
                                        src="images/resource/service2-1.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <div class="inner"> <i class="icon flaticon-049-wiring"></i>
                                <h4 class="title"><a href="page-service-details.html">House Maintenance</a></h4>
                                <div class="text">Professional installation and maintenance of backup generators for
                                    uninterrupted power.</div>
                            </div>
                            <a href="page-service-details.html" class="theme-btn btn-style-one dark-bg"><span
                                    class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>

                <!-- Service Block -->
                <div class="service-block-two">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-service-details.html"><img
                                        src="images/resource/service2-2.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <div class="inner"> <i class="icon flaticon-024-socket"></i>
                                <h4 class="title"><a href="page-service-details.html">Air Conditioning</a></h4>
                                <div class="text">Modernize electrical panels to handle increased power demands and
                                    improve reliability.</div>
                            </div>
                            <a href="page-service-details.html" class="theme-btn btn-style-one dark-bg"><span
                                    class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>

                <!-- Service Block -->
                <div class="service-block-two">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-service-details.html"><img
                                        src="images/resource/service2-3.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <div class="inner"> <i class="icon flaticon-001-light-bulb"></i>
                                <h4 class="title"><a href="page-service-details.html">Indoor Lighting</a></h4>
                                <div class="text">Comprehensive solutions for flickering lights and new fixture
                                    installations.</div>
                            </div>
                            <a href="page-service-details.html" class="theme-btn btn-style-one dark-bg"><span
                                    class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>

                <div class="service-block-two">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-service-details.html"><img
                                        src="images/resource/service2-1.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <div class="inner"> <i class="icon flaticon-049-wiring"></i>
                                <h4 class="title"><a href="page-service-details.html">House Maintenance</a></h4>
                                <div class="text">Quick, reliable repairs for faulty circuits to restore power and
                                    prevent hazards.</div>
                            </div>
                            <a href="page-service-details.html" class="theme-btn btn-style-one dark-bg"><span
                                    class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>

                <!-- Service Block -->
                <div class="service-block-two">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-service-details.html"><img
                                        src="images/resource/service2-2.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <div class="inner"> <i class="icon flaticon-024-socket"></i>
                                <h4 class="title"><a href="page-service-details.html">Air Conditioning</a></h4>
                                <div class="text">Professional setup of power systems, including new circuits and
                                    electrical panels.</div>
                            </div>
                            <a href="page-service-details.html" class="theme-btn btn-style-one dark-bg"><span
                                    class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>

                <!-- Service Block -->
                <div class="service-block-two">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-service-details.html"><img
                                        src="images/resource/service2-3.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <div class="inner"> <i class="icon flaticon-001-light-bulb"></i>
                                <h4 class="title"><a href="page-service-details.html">Indoor Lighting</a></h4>
                                <div class="text">Inspections and upgrades to protect from electrical hazards and ensure
                                    compliance.</div>
                            </div>
                            <a href="page-service-details.html" class="theme-btn btn-style-one dark-bg"><span
                                    class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
    <!-- End Services Section-->

    <!-- Why Choose Us -->
    <div class="video-section-two">
        <div class="bg bg-image" style="background-image: url({{asset('images/background/11.jpg')}});"></div>
        <div class="auto-container">
            <div class="row align-items-end">
                <div class="content-column col-xl-5 order-2">
              <div class="sec-title style-three">
    <span class="sub-title">OUR BENEFITS</span>
    <h2>Why You Should <br />Choose Us</h2>
    <div class="text">
        With a strong focus on quality, safety, and innovation, <br />
        we manufacture reliable electrical products that meet <br />
        industry standards and customer expectations.
    </div>
</div>

<ul class="list-style-four">
    <li>High-quality electrical products with strict quality control.</li>
    <li>Durable, safe, and performance-tested manufacturing.</li>
    <li>Trusted solutions for residential, commercial, and industrial use.</li>
</ul>
                </div>
                <div class="image-column col-xl-7 order-xl-2">
                    <div class="inner-column">
                        <figure class="image mb-0"><img src="{{asset('images/background/10.jpg')}}" alt="Image"></figure>
                        <div class="video-box">
                            <div class="btn-box">
                                <a href="https://www.youtube.com/watch?v=Fvae8nxzVz4" class="play-now lightbox-image"
                                    data-fancybox="gallery" data-caption="">
                                    <i class="icon fa fa-play" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                        <div class="experience">
                            <div class="inner">
                                <i class="icon flaticon-023-telephone-socket"></i>
                                <h5 title="title">Highly Skilled & Quality-Focused Manufacturing Team</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Why Choose Us -->

    <!-- Project Section -->
    {{-- <section class="project-section">
        <!-- <div class="bg bg-image" style="background-image: url(./images/background/2.jpg)"></div> -->
        <div class="auto-container">
            <div class="sec-title text-center light">
                <span class="sub-title">OUR WORK</span>
                <h2>We Offer Cost Efficient <br />Electrical Services</h2>
            </div>
        </div>
        <div class="outer-box">
            <div class="projects-carousel owl-carousel owl-theme default-dots">

                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-project-details.html"><img
                                        src="images/resource/project1-1.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <a href="page-project-details.html" class="theme-btn read-more"><i
                                    class="fa far fa-arrow-up"></i></a><br />
                            <h4 class="title"><a href="page-project-details.html">Wiring Solutions</a></h4>
                            <span class="cat">Electrical Company</span>
                        </div>
                        <div class="overlay-1"></div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-project-details.html"><img
                                        src="images/resource/project1-2.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <a href="page-project-details.html" class="theme-btn read-more"><i
                                    class="fa far fa-arrow-up"></i></a><br />
                            <h4 class="title"><a href="page-project-details.html">Power Install</a></h4>
                            <span class="cat">Electrical Company</span>
                        </div>
                        <div class="overlay-1"></div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-project-details.html"><img
                                        src="images/resource/project1-3.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <a href="page-project-details.html" class="theme-btn read-more"><i
                                    class="fa far fa-arrow-up"></i></a><br />
                            <h4 class="title"><a href="page-project-details.html">Circuit Repair</a></h4>
                            <span class="cat">Electrical Company</span>
                        </div>
                        <div class="overlay-1"></div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-project-details.html"><img
                                        src="images/resource/project1-4.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <a href="page-project-details.html" class="theme-btn read-more"><i
                                    class="fa far fa-arrow-up"></i></a><br />
                            <h4 class="title"><a href="page-project-details.html">Wiring Solutions</a></h4>
                            <span class="cat">Electrical Company</span>
                        </div>
                        <div class="overlay-1"></div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-project-details.html"><img
                                        src="images/resource/project1-5.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <a href="page-project-details.html" class="theme-btn read-more"><i
                                    class="fa far fa-arrow-up"></i></a><br />
                            <h4 class="title"><a href="page-project-details.html">Power Install</a></h4>
                            <span class="cat">Electrical Company</span>
                        </div>
                        <div class="overlay-1"></div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-project-details.html"><img
                                        src="images/resource/project1-3.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <a href="page-project-details.html" class="theme-btn read-more"><i
                                    class="fa far fa-arrow-up"></i></a><br />
                            <h4 class="title"><a href="page-project-details.html">Circuit Repair</a></h4>
                            <span class="cat">Electrical Company</span>
                        </div>
                        <div class="overlay-1"></div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-project-details.html"><img
                                        src="images/resource/project1-1.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <a href="page-project-details.html" class="theme-btn read-more"><i
                                    class="fa far fa-arrow-up"></i></a><br />
                            <h4 class="title"><a href="page-project-details.html">Wiring Solutions</a></h4>
                            <span class="cat">Electrical Company</span>
                        </div>
                        <div class="overlay-1"></div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-project-details.html"><img
                                        src="images/resource/project1-2.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <a href="page-project-details.html" class="theme-btn read-more"><i
                                    class="fa far fa-arrow-up"></i></a><br />
                            <h4 class="title"><a href="page-project-details.html">Power Install</a></h4>
                            <span class="cat">Electrical Company</span>
                        </div>
                        <div class="overlay-1"></div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-project-details.html"><img
                                        src="images/resource/project1-3.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <a href="page-project-details.html" class="theme-btn read-more"><i
                                    class="fa far fa-arrow-up"></i></a><br />
                            <h4 class="title"><a href="page-project-details.html">Circuit Repair</a></h4>
                            <span class="cat">Electrical Company</span>
                        </div>
                        <div class="overlay-1"></div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-project-details.html"><img
                                        src="images/resource/project1-4.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <a href="page-project-details.html" class="theme-btn read-more"><i
                                    class="fa far fa-arrow-up"></i></a><br />
                            <h4 class="title"><a href="page-project-details.html">Wiring Solutions</a></h4>
                            <span class="cat">Electrical Company</span>
                        </div>
                        <div class="overlay-1"></div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-project-details.html"><img
                                        src="images/resource/project1-5.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <a href="page-project-details.html" class="theme-btn read-more"><i
                                    class="fa far fa-arrow-up"></i></a><br />
                            <h4 class="title"><a href="page-project-details.html">Power Install</a></h4>
                            <span class="cat">Electrical Company</span>
                        </div>
                        <div class="overlay-1"></div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-project-details.html"><img
                                        src="images/resource/project1-3.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <a href="page-project-details.html" class="theme-btn read-more"><i
                                    class="fa far fa-arrow-up"></i></a><br />
                            <h4 class="title"><a href="page-project-details.html">Circuit Repair</a></h4>
                            <span class="cat">Electrical Company</span>
                        </div>
                        <div class="overlay-1"></div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-project-details.html"><img
                                        src="images/resource/project1-1.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <a href="page-project-details.html" class="theme-btn read-more"><i
                                    class="fa far fa-arrow-up"></i></a><br />
                            <h4 class="title"><a href="page-project-details.html">Wiring Solutions</a></h4>
                            <span class="cat">Electrical Company</span>
                        </div>
                        <div class="overlay-1"></div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-project-details.html"><img
                                        src="images/resource/project1-2.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <a href="page-project-details.html" class="theme-btn read-more"><i
                                    class="fa far fa-arrow-up"></i></a><br />
                            <h4 class="title"><a href="page-project-details.html">Power Install</a></h4>
                            <span class="cat">Electrical Company</span>
                        </div>
                        <div class="overlay-1"></div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-project-details.html"><img
                                        src="images/resource/project1-3.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <a href="page-project-details.html" class="theme-btn read-more"><i
                                    class="fa far fa-arrow-up"></i></a><br />
                            <h4 class="title"><a href="page-project-details.html">Circuit Repair</a></h4>
                            <span class="cat">Electrical Company</span>
                        </div>
                        <div class="overlay-1"></div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-project-details.html"><img
                                        src="images/resource/project1-4.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <a href="page-project-details.html" class="theme-btn read-more"><i
                                    class="fa far fa-arrow-up"></i></a><br />
                            <h4 class="title"><a href="page-project-details.html">Wiring Solutions</a></h4>
                            <span class="cat">Electrical Company</span>
                        </div>
                        <div class="overlay-1"></div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-project-details.html"><img
                                        src="images/resource/project1-5.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <a href="page-project-details.html" class="theme-btn read-more"><i
                                    class="fa far fa-arrow-up"></i></a><br />
                            <h4 class="title"><a href="page-project-details.html">Power Install</a></h4>
                            <span class="cat">Electrical Company</span>
                        </div>
                        <div class="overlay-1"></div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="page-project-details.html"><img
                                        src="images/resource/project1-3.jpg" alt="Image"></a></figure>
                        </div>
                        <div class="content-box">
                            <a href="page-project-details.html" class="theme-btn read-more"><i
                                    class="fa far fa-arrow-up"></i></a><br />
                            <h4 class="title"><a href="page-project-details.html">Circuit Repair</a></h4>
                            <span class="cat">Electrical Company</span>
                        </div>
                        <div class="overlay-1"></div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
    @include('pages.partial.testmonial')
    <!--End Project Section -->
@endsection
