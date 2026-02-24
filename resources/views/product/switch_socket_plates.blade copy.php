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

                            <!-- ===== 1. Camry Series ===== -->
                            <div class="row align-items-center mb-5">
                                <div class="col-lg-5">
                                    <img src="{{ asset('images/products/plates/camry.png') }}" class="img-fluid rounded"
                                        alt="Camry Series">
                                </div>
                                <div class="col-lg-7">
                                    <h4>Camry Series</h4>
                                  <div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Code</th>
                <th>Modules</th>
                <th>Plate Size</th>
                <th>Packing</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>052</td>
                <td>1 M</td>
                <td>3” × 3”</td>
                <td>10</td>
            </tr>
            <tr>
                <td>053</td>
                <td>2 M</td>
                <td>3” × 3”</td>
                <td>10</td>
            </tr>
            <tr>
                <td>054</td>
                <td>3 M</td>
                <td>4” × 3”</td>
                <td>10</td>
            </tr>
            <tr>
                <td>055</td>
                <td>4 M</td>
                <td>5” × 3”</td>
                <td>10</td>
            </tr>
            <tr>
                <td>056</td>
                <td>6 M</td>
                <td>8” × 3”</td>
                <td>10</td>
            </tr>
            <tr>
                <td>057</td>
                <td>8 M (Hz.)</td>
                <td>9” × 3”</td>
                <td>10</td>
            </tr>
            <tr>
                <td>058</td>
                <td>8 M (Sq.)</td>
                <td>5” × 5”</td>
                <td>10</td>
            </tr>
            <tr>
                <td>059</td>
                <td>12 M</td>
                <td>8” × 6”</td>
                <td>10</td>
            </tr>
            <tr>
                <td>060</td>
                <td>18 M</td>
                <td>9” × 8”</td>
                <td>05</td>
            </tr>
        </tbody>
    </table>
</div>

                                </div>
                            </div>

                            <!-- ===== 2. Luxur Series ===== -->
                            <div class="row align-items-center mb-5">
                                <div class="col-lg-5 order-lg-2">
                                    <img src="{{ asset('images/products/plates/luxur.png') }}" class="img-fluid rounded"
                                        alt="Luxur Series">
                                </div>
                                <div class="col-lg-7 order-lg-1">
                                    <h4>Luxur Series</h4>
                              <div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Code</th>
                <th>Modules</th>
                <th>Plate Size</th>
                <th>Packing</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>079</td>
                <td>1 M</td>
                <td>3” × 3”</td>
                <td>10</td>
            </tr>
            <tr>
                <td>080</td>
                <td>2 M</td>
                <td>3” × 3”</td>
                <td>10</td>
            </tr>
            <tr>
                <td>081</td>
                <td>3 M</td>
                <td>4” × 3”</td>
                <td>10</td>
            </tr>
            <tr>
                <td>082</td>
                <td>4 M</td>
                <td>5” × 3”</td>
                <td>10</td>
            </tr>
            <tr>
                <td>083</td>
                <td>6 M</td>
                <td>8” × 3”</td>
                <td>10</td>
            </tr>
            <tr>
                <td>084</td>
                <td>8 M (Hz.)</td>
                <td>9” × 3”</td>
                <td>10</td>
            </tr>
            <tr>
                <td>085</td>
                <td>8 M (Sq.)</td>
                <td>5” × 5”</td>
                <td>10</td>
            </tr>
            <tr>
                <td>086</td>
                <td>12 M</td>
                <td>8” × 6”</td>
                <td>10</td>
            </tr>
            <tr>
                <td>087</td>
                <td>18 M</td>
                <td>9” × 8”</td>
                <td>05</td>
            </tr>
        </tbody>
    </table>
</div>

                                </div>
                            </div>

                            <!-- ===== 3. Elvin Black & White ===== -->
                            <div class="row align-items-center mb-5">
                                <div class="col-lg-5">
                                    <img src="{{ asset('images/products/plates/elvin-bw.png') }}" class="img-fluid rounded"
                                        alt="Elvin Black & White">
                                </div>
                                <div class="col-lg-7">
                                    <h4>Elvin Series – Black & White</h4>
                                    <table class="table table-bordered table-striped">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Code</th>
                                                <th>Modules</th>
                                                <th>Plate Size</th>
                                                <th>Packing</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>070</td>
                                                <td>1 Module</td>
                                                <td>3” × 3”</td>
                                                <td>10 Pcs</td>
                                            </tr>
                                            <tr>
                                                <td>071</td>
                                                <td>2 Module</td>
                                                <td>3” × 3”</td>
                                                <td>10 Pcs</td>
                                            </tr>
                                            <tr>
                                                <td>072</td>
                                                <td>3 Module</td>
                                                <td>4” × 3”</td>
                                                <td>10 Pcs</td>
                                            </tr>
                                            <tr>
                                                <td>073</td>
                                                <td>4 Module</td>
                                                <td>5” × 3”</td>
                                                <td>10 Pcs</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- ===== 4. Elvin Silverline ===== -->
                            <div class="row align-items-center mb-5">
                                <div class="col-lg-5 order-lg-2">
                                    <img src="{{ asset('images/products/plates/elvin-silverline.png') }}"
                                        class="img-fluid rounded" alt="Elvin Silverline">
                                </div>
                                <div class="col-lg-7 order-lg-1">
                                    <h4>Elvin Series – Silverline</h4>
                                      <table class="table table-bordered table-striped">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Code</th>
                                                <th>Modules</th>
                                                <th>Plate Size</th>
                                                <th>Packing</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>070</td>
                                                <td>1 Module</td>
                                                <td>3” × 3”</td>
                                                <td>10 Pcs</td>
                                            </tr>
                                            <tr>
                                                <td>071</td>
                                                <td>2 Module</td>
                                                <td>3” × 3”</td>
                                                <td>10 Pcs</td>
                                            </tr>
                                            <tr>
                                                <td>072</td>
                                                <td>3 Module</td>
                                                <td>4” × 3”</td>
                                                <td>10 Pcs</td>
                                            </tr>
                                            <tr>
                                                <td>073</td>
                                                <td>4 Module</td>
                                                <td>5” × 3”</td>
                                                <td>10 Pcs</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- ===== 5. Decor Conversion ===== -->
                            <div class="row align-items-center mb-5">
                                <div class="col-lg-5">
                                    <img src="{{ asset('images/products/plates/decor-conversion.png') }}"
                                        class="img-fluid rounded" alt="Decor Conversion">
                                </div>
                                <div class="col-lg-7">
                                    <h4>Decor Conversion Series</h4>
                                    <table class="table table-bordered table-striped">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Code</th>
                                                <th>Modules</th>
                                                <th>Plate Size</th>
                                                <th>Packing</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>090</td>
                                                <td>Conversion</td>
                                                <td>Standard</td>
                                                <td>10 Pcs</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- ===== 6–11. Metallic & Wood Variants (Grouped) ===== -->
                            <!-- ===== 6. Elvin Metallic Series ===== -->


                            <!-- ===== 7. Elvin Wood Finish Series ===== -->
                            <div class="row align-items-center mb-5">
                                <div class="col-lg-5 order-lg-2">
                                    <img src="{{ asset('images/products/plates/elvin-wood.png') }}"
                                        class="img-fluid rounded" alt="Elvin Wood Finish Series">
                                </div>
                                <div class="col-lg-7 order-lg-1">
                                    <h4>Elvin Series – Wood Finish</h4>
                                    <table class="table table-bordered table-striped">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Finish</th>
                                                <th>Modules</th>
                                                <th>Plate Size</th>
                                                <th>Packing</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Teak Wood</td>
                                                <td>1–4 Module</td>
                                                <td>Standard</td>
                                                <td>10 Pcs</td>
                                            </tr>
                                            <tr>
                                                <td>Teak Wood & Silver</td>
                                                <td>1–4 Module</td>
                                                <td>Standard</td>
                                                <td>10 Pcs</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="row align-items-center mb-5">
                                <div class="col-lg-5">
                                    <img src="{{ asset('images/products/plates/elvin-metallic.png') }}"
                                        class="img-fluid rounded" alt="Elvin Metallic Series">
                                </div>
                                <div class="col-lg-7">
                                    <h4>Elvin Series – Metallic Finish</h4>
                                    <table class="table table-bordered table-striped">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Finish</th>
                                                <th>Modules</th>
                                                <th>Plate Size</th>
                                                <th>Packing</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Metallic Red</td>
                                                <td>1–4 Module</td>
                                                <td>Standard</td>
                                                <td>10 Pcs</td>
                                            </tr>
                                            <tr>
                                                <td>Metallic Grey</td>
                                                <td>1–4 Module</td>
                                                <td>Standard</td>
                                                <td>10 Pcs</td>
                                            </tr>
                                            <tr>
                                                <td>Metallic – Switch Layout</td>
                                                <td>Custom</td>
                                                <td>Standard</td>
                                                <td>10 Pcs</td>
                                            </tr>
                                            <tr>
                                                <td>Metallic – Socket Layout</td>
                                                <td>Custom</td>
                                                <td>Standard</td>
                                                <td>10 Pcs</td>
                                            </tr>
                                        </tbody>
                                    </table>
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
                                <li><i class="fa fa-check-circle"></i>Manufactured with quality materials and standards</li>
                                <li><i class="fa fa-check-circle"></i>Trusted by electricians and interior designers</li>
                            </ul>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
