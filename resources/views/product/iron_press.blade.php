@extends('layouts.app')


@section('content')

<section class="page-title" style="background-image:url({{asset('images/header_banner.jpeg')}});">
    <div class="auto-container text-center">
        <h1 class="title">Iron Press</h1>
        <ul class="page-breadcrumb">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li>Iron Press</li>
        </ul>
    </div>
</section>

<section class="services-details">
    <div class="container-fluid">
        <div class="row">

            {{-- Sidebar --}}
            <div class="col-xl-3 col-lg-3">
                @include('pages.partial.service_sidebar')
            </div>

            {{-- Content --}}
            <div class="col-xl-9 col-lg-9">
                <div class="services-details__content">

       

                    <h3 class="mt-4">Iron Press</h3>

                    <p>
                        SM Switches electric iron presses are designed to deliver
                        consistent heat, smooth glide, and reliable performance
                        for everyday ironing needs.
                    </p>

                    <p>
                        Built with durable heating elements and strong outer body,
                        these irons ensure long life, energy efficiency, and
                        excellent crease removal.
                    </p>

                    {{-- Product Variants --}}
                    <div class="content mt-40">
                        <div class="text">
                            <h3>Available Models</h3>
                        </div>

                        <div class="row clearfix">

                
                          
                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/iron-press/Untitled-161.png') }}"
                                             alt="Meghna Iron">
                                    </div>
                                    <div class="content">
                                        <h4><a>Meghna</a></h4>
                                     
                                    </div>
                                </div>
                            </div>
                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/iron-press/Untitled-164.png') }}"
                                             alt="Meghna Iron">
                                    </div>
                                    <div class="content">
                                        <h4><a>Heritage</a></h4>
                                     
                                    </div>
                                </div>
                            </div>
                     
                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/iron-press/Untitled-162.png') }}"
                                             alt="Meghna Iron">
                                    </div>
                                    <div class="content">
                                        <h4><a>Ultra</a></h4>
                                     
                                    </div>
                                </div>
                            </div>
                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/iron-press/Untitled-165.png') }}"
                                             alt="Meghna Iron">
                                    </div>
                                    <div class="content">
                                        <h4><a>Steelco</a></h4>
                                     
                                    </div>
                                </div>
                            </div>
                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/iron-press/Untitled-163.png') }}"
                                             alt="Meghna Iron">
                                    </div>
                                    <div class="content">
                                        <h4><a>Victoria</a></h4>
                                     
                                    </div>
                                </div>
                            </div>
                            <div class="product-block col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <img src="{{ asset('images/products/iron-press/Untitled-166.png') }}"
                                             alt="Meghna Iron">
                                    </div>
                                    <div class="content">
                                        <h4><a>Plancha</a></h4>
                                     
                                    </div>
                                </div>
                            </div>
                     

                        </div>
                    </div>

                    {{-- Features & Applications --}}
                    <div class="row clearfix mt-40">
                        <div class="col-lg-6">
                            <h3>Key Features</h3>
                            <ul class="list-style-two">
                                <li><i class="fa fa-check-circle"></i> Fast and uniform heating</li>
                                <li><i class="fa fa-check-circle"></i> Smooth soleplate for easy glide</li>
                                <li><i class="fa fa-check-circle"></i> Durable and heat resistant body</li>
                                <li><i class="fa fa-check-circle"></i> Energy efficient performance</li>
                                <li><i class="fa fa-check-circle"></i> Suitable for daily household use</li>
                            </ul>
                        </div>

                        <div class="col-lg-6">
                            <h3>Applications</h3>
                            <ul class="list-style-two">
                                <li><i class="fa fa-check-circle"></i> Homes & Apartments</li>
                                <li><i class="fa fa-check-circle"></i> Tailoring Shops</li>
                                <li><i class="fa fa-check-circle"></i> Hotels & Hostels</li>
                                <li><i class="fa fa-check-circle"></i> Commercial Laundries</li>
                            </ul>
                        </div>
                    </div>

                    {{-- Specifications --}}
                    <div class="content mt-40">
                        <h3>Technical Specifications</h3>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <tr>
                                    <th>Product Type</th>
                                    <td>Electric Iron Press</td>
                                </tr>
                                <tr>
                                    <th>Heating Type</th>
                                    <td>Electric</td>
                                </tr>
                                <tr>
                                    <th>Body Material</th>
                                    <td>Heat Resistant Plastic</td>
                                </tr>
                                <tr>
                                    <th>Soleplate</th>
                                    <td>Polished Metal / Non-stick</td>
                                </tr>
                                <tr>
                                    <th>Usage</th>
                                    <td>Residential & Commercial</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection


