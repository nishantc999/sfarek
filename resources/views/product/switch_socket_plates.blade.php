@extends('layouts.app')

@section('content')
    <section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
        <div class="auto-container">
            <div class="title-outer text-center">
                <h1 class="title">Modular Switch / Socket Plates</h1>
                <ul class="page-breadcrumb">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li>Modular Switch / Socket Plates</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="services-details">
        <div class="container-fluid">
            <div class="row">

                <div class="col-xl-3 col-lg-3">
                    @include('pages.partial.service_sidebar')
                </div>

                <div class="col-xl-9 col-lg-9">
                    <div class="services-details__content">

                        <h3 class="mt-4">Modular Switch / Socket Plates</h3>

                        <p>
                            SM Switches modular switch and socket plates are designed to enhance
                            the appearance, safety, and organization of modern electrical
                            installations in residential and commercial spaces.
                        </p>

                        <p>
                            Available in multiple designs, finishes, and module sizes, these
                            plates provide a perfect fit for switches, sockets, and modular
                            accessories while adding a premium decorative touch.
                        </p>

                        <div class="content mt-40">
                            <div class="text">
                                <h3>Available Options</h3>
                                <h4 class="color1">Plate Design Series</h4>
                                <p>
                                    SM Switches modular switch and socket plates are available in multiple
                                    premium design series, finishes, and layouts to match different interior styles.
                                </p>
                            </div>


                            <div class="row clearfix">

                                <div class="product-block col-lg-6 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/plates/Untitled-1.png') }}"
                                                alt="Camry Series">
                                        </div>
                                        <div class="content">
                                            <h4><a>Camry Series</a></h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-6 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/plates/Untitled-2.png') }}"
                                                alt="Luxur Series">
                                        </div>
                                        <div class="content">
                                            <h4><a>Luxur Series</a></h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-6 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/plates/Untitled-3.png') }}"
                                                alt="Elvin Series – Black & White">
                                        </div>
                                        <div class="content">
                                            <h4><a>Elvin Series – Black & White</a></h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-block col-lg-6 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/plates/Untitled-4.png') }}"
                                                alt="Elvin Series – Silverline">
                                        </div>
                                        <div class="content">
                                            <h4><a>Elvin Series – Silverline</a></h4>
                                        </div>
                                    </div>
                                </div>

                            </div>



                            <!-- ===== 1. Camry Series ===== -->
                            <div class="row align-items-center mb-5">

                                <div class="col-lg-12">
                                    <div class="text">
                                        <h4 class="mt-5">Camry, Luxur & Elvin Classic Series</h4>
                                        <p class="mb-3">
                                            The following plate sizes and module configurations are common across
                                            Camry, Luxur, Elvin Black & White, and Elvin Silverline series.
                                        </p>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped">
                                            <thead class="table-dark">
                                                <tr>

                                                    <th>Modules</th>
                                                    <th>Plate Size</th>
                                                    <th>Packing</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>

                                                    <td>1 M</td>
                                                    <td>3” × 3”</td>
                                                    <td>10</td>
                                                </tr>
                                                <tr>

                                                    <td>2 M</td>
                                                    <td>3” × 3”</td>
                                                    <td>10</td>
                                                </tr>
                                                <tr>

                                                    <td>3 M</td>
                                                    <td>4” × 3”</td>
                                                    <td>10</td>
                                                </tr>
                                                <tr>

                                                    <td>4 M</td>
                                                    <td>5” × 3”</td>
                                                    <td>10</td>
                                                </tr>
                                                <tr>

                                                    <td>6 M</td>
                                                    <td>8” × 3”</td>
                                                    <td>10</td>
                                                </tr>
                                                <tr>

                                                    <td>8 M (Hz.)</td>
                                                    <td>9” × 3”</td>
                                                    <td>10</td>
                                                </tr>
                                                <tr>

                                                    <td>8 M (Sq.)</td>
                                                    <td>5” × 5”</td>
                                                    <td>10</td>
                                                </tr>
                                                <tr>

                                                    <td>12 M</td>
                                                    <td>8” × 6”</td>
                                                    <td>10</td>
                                                </tr>
                                                <tr>

                                                    <td>18 M</td>
                                                    <td>9” × 8”</td>
                                                    <td>05</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>


                                </div>
                            </div>


                            <!-- ===== 5. Decor Conversion ===== -->
                            <div class="row align-items-center mb-5">

                                <div class="product-block col-lg-5">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/plates/Untitled-5.png') }}"
                                                alt="Elvin Series – Silverline">
                                        </div>
                                        <div class="content">
                                            <h4><a>Decor Conversion</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-7">
                                    <h4>Decor Conversion Series</h4>
                                    <div class="table-responsive">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th>Modules</th>
                                                        <th>Box Size</th>
                                                        <th>Plate Size</th>
                                                        <th>Packing</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1 M</td>
                                                        <td>4” × 4”</td>
                                                        <td>5” × 5”</td>
                                                        <td>10</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2 M</td>
                                                        <td>4” × 4”</td>
                                                        <td>5” × 5”</td>
                                                        <td>10</td>
                                                    </tr>
                                                    <tr>
                                                        <td>3 M</td>
                                                        <td>4” × 4”</td>
                                                        <td>5” × 5”</td>
                                                        <td>10</td>
                                                    </tr>
                                                    <tr>
                                                        <td>4 M</td>
                                                        <td>4” × 5”</td>
                                                        <td>5” × 6”</td>
                                                        <td>10</td>
                                                    </tr>
                                                    <tr>
                                                        <td>6 M</td>
                                                        <td>7” × 4”</td>
                                                        <td>8” × 5”</td>
                                                        <td>10</td>
                                                    </tr>
                                                    <tr>
                                                        <td>8 M (Hz.)</td>
                                                        <td>9” × 4”</td>
                                                        <td>10” × 5”</td>
                                                        <td>10</td>
                                                    </tr>
                                                    <tr>
                                                        <td>8 M (Sq.)</td>
                                                        <td>5” × 5”</td>
                                                        <td>6” × 6”</td>
                                                        <td>10</td>
                                                    </tr>
                                                    <tr>
                                                        <td>10 M</td>
                                                        <td>12” × 4”</td>
                                                        <td>13” × 5”</td>
                                                        <td>10</td>
                                                    </tr>
                                                    <tr>
                                                        <td>12 M (Hz.)</td>
                                                        <td>8” × 6”</td>
                                                        <td>9” × 7”</td>
                                                        <td>10</td>
                                                    </tr>
                                                    <tr>
                                                        <td>12 M (Sq.)</td>
                                                        <td>6” × 8”</td>
                                                        <td>7” × 9”</td>
                                                        <td>10</td>
                                                    </tr>
                                                    <tr>
                                                        <td>18 M (Hz.)</td>
                                                        <td>10” × 8”</td>
                                                        <td>11” × 9”</td>
                                                        <td>10</td>
                                                    </tr>
                                                    <tr>
                                                        <td>18 M (Sq.)</td>
                                                        <td>8” × 10”</td>
                                                        <td>9” × 11”</td>
                                                        <td>10</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <!-- ===== 6–11. Metallic & Wood Variants (Grouped) ===== -->
                            <!-- ===== 6. Elvin Metallic Series ===== -->


                            <!-- ===== 7. Elvin Wood Finish Series ===== -->
                            <div class="row align-items-center mb-5">


                                <div class="product-block col-lg-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/2m-switches/32a-dpw.png') }}"
                                                alt="Elvin Series – Silverline">
                                        </div>
                                        <div class="content">
                                            <h4><a>Elvin Teak Wood</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/2m-switches/32a-dps.png') }}"
                                                alt="Elvin Series – Silverline">
                                        </div>
                                        <div class="content">
                                            <h4><a>Elvin Wood & Silver</a></h4>
                                        </div>
                                    </div>
                                </div>

                             
                       
                   
                               
                        


                                <div class="product-block col-lg-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/2m-switches/32a-dp.png') }}"
                                                alt="Elvin Series – Silverline">
                                        </div>
                                        <div class="content">
                                            <h4><a>Elvin Metallic Grey</a></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block col-lg-6">
                                    <div class="inner-box">
                                        <div class="image">
                                            <img src="{{ asset('images/products/2m-switches/32a-dpr.png') }}"
                                                alt="Elvin Series – Silverline">
                                        </div>
                                        <div class="content">
                                            <h4><a>Elvin Metallic Red</a></h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <h4><a>Elvin Series – Metallic/Wood Finish</a></h4>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped align-middle">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>Modules</th>
                                                    <th>Plate Size</th>
                                                    <th>Packing</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1 M</td>
                                                    <td>3” × 3”</td>
                                                    <td>10</td>
                                                </tr>
                                                <tr>
                                                    <td>2 M</td>
                                                    <td>3” × 3”</td>
                                                    <td>10</td>
                                                </tr>
                                                <tr>
                                                    <td>3 M</td>
                                                    <td>4” × 3”</td>
                                                    <td>10</td>
                                                </tr>
                                                <tr>
                                                    <td>4 M</td>
                                                    <td>5” × 3”</td>
                                                    <td>10</td>
                                                </tr>
                                                <tr>
                                                    <td>6 M</td>
                                                    <td>8” × 3”</td>
                                                    <td>10</td>
                                                </tr>
                                                <tr>
                                                    <td>8 M (Hz.)</td>
                                                    <td>9” × 3”</td>
                                                    <td>10</td>
                                                </tr>
                                                <tr>
                                                    <td>8 M (Sq.)</td>
                                                    <td>5” × 5”</td>
                                                    <td>10</td>
                                                </tr>
                                                <tr>
                                                    <td>12 M</td>
                                                    <td>8” × 6”</td>
                                                    <td>10</td>
                                                </tr>
                                                <tr>
                                                    <td>18 M</td>
                                                    <td>9” × 8”</td>
                                                    <td>05</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>


                                </div>
                            </div>
                        </div>


                        <div class="row clearfix">
                            <div class="col-lg-6">
                                <div class="content mt-40">
                                    <h3>Key Features</h3>
                                    <ul class="list-style-two">
                                        <li><i class="fa fa-check-circle"></i>Premium decorative finishes for modern
                                            interiors</li>
                                        <li><i class="fa fa-check-circle"></i>Compatible with modular switches and sockets
                                        </li>
                                        <li><i class="fa fa-check-circle"></i>Available in multiple module sizes</li>
                                        <li><i class="fa fa-check-circle"></i>Strong build quality and precise fitting</li>
                                        <li><i class="fa fa-check-circle"></i>Easy installation and clean appearance</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="content mt-40">
                                    <h3>Applications</h3>
                                    <ul class="list-style-two">
                                        <li><i class="fa fa-check-circle"></i>Residential homes and apartments</li>
                                        <li><i class="fa fa-check-circle"></i>Commercial offices and retail spaces</li>
                                        <li><i class="fa fa-check-circle"></i>Hotels and hospitality interiors</li>
                                        <li><i class="fa fa-check-circle"></i>Modern electrical switch boards</li>
                                        <li><i class="fa fa-check-circle"></i>Decorative interior electrical fittings</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="content mt-40">
                            <h3>Why Choose SM Switches – Modular Switch / Socket Plates</h3>
                            <ul class="list-style-two">
                                <li><i class="fa fa-check-circle"></i>Wide range of designs and premium finishes</li>
                                <li><i class="fa fa-check-circle"></i>Perfect compatibility with SM modular systems</li>
                                <li><i class="fa fa-check-circle"></i>Manufactured with quality materials and standards
                                </li>
                                <li><i class="fa fa-check-circle"></i>Trusted by electricians and interior designers</li>
                            </ul>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
