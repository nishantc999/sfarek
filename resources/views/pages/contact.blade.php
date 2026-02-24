@extends('layouts.app')
@section('content')
    <!-- Start main-content -->
    <section class="page-title" style="background-image: url({{asset('images/header_banner.jpeg')}});">
        <div class="auto-container">
            <div class="title-outer text-center">
                <h1 class="title">Contact Us</h1>
                <ul class="page-breadcrumb">
                    <li><a href="{{route('home')}}">Home</a></li>
                    <li>Contact</li>
                </ul>
            </div>
        </div>
    </section>
    <!-- end main-content -->

    <!--Contact Details Start-->
    <section class="contact-details">
        <div class="container ">
            <div class="row">
                <div class="col-xl-7 col-lg-6">
                    <div class="sec-title">
                        <span class="sub-title">Send us email</span>
                        <h2>Feel free to write</h2>
                    </div>
                    <!-- Contact Form -->
                    <form id="contact-form" name="contact_form" method="post">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <input name="name" class="form-control" type="text" placeholder="Enter Name">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <input name="email" class="form-control required email" type="email"
                                        placeholder="Enter Email">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                          
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <input name="phone" class="form-control" type="text" placeholder="Enter Phone">
                                </div>
                            </div>
                              <div class="col-sm-6">
                                <div class="mb-3">
                                    <input name="subject" class="form-control required" type="text"
                                        placeholder="Enter Subject">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <textarea name="message" class="form-control required" rows="7" placeholder="Enter Message"></textarea>
                        </div>
                        <div class="mb-5">
                            <input name="form_botcheck" class="form-control" type="hidden" value="" />
                            <button type="submit" class="theme-btn btn-style-two mb-3 mb-sm-0"
                                data-loading-text="Please wait..."><span class="btn-title">Send message</span></button>
                            <button type="reset" class="theme-btn btn-style-two"><span
                                    class="btn-title">Reset</span></button>
                        </div>
                    </form>
                    <!-- Contact Form Validation-->
                </div>
                <div class="col-xl-5 col-lg-6">
                    <div class="contact-details__right">
                        <div class="sec-title">
                            <span class="sub-title">Need any help?</span>
                            <h2>Get in touch with us</h2>
                            <div class="text">
                                Have questions about our products or need expert guidance?
                                Fill out the form and our team will get back to you with the right solution.
                            </div>
                        </div>
                        <ul class="list-unstyled contact-details__info">
                            <li class="d-block d-sm-flex align-items-sm-center ">
                                <div class="icon">
                                    <span class="lnr-icon-phone-plus"></span>
                                </div>
                                <div class="text ml-xs--0 mt-xs-10">
                                    <h6>Have any question?</h6>
                                    <a href="tel:{{ env('C_MOBILE') }}">{{ env('C_MOBILE') }}</a>
                                </div>
                            </li>
                            <li class="d-block d-sm-flex align-items-sm-center ">
                                <div class="icon">
                                    <span class="lnr-icon-envelope1"></span>
                                </div>
                                <div class="text ml-xs--0 mt-xs-10">
                                    <h6>Write email</h6>
                                    <a href="mailto:{{ env('C_EMAIL') }}"><span
                                            class="__cf_email__">{{ env('C_EMAIL') }}</span></a>
                                </div>
                            </li>
                            <li class="d-block d-sm-flex align-items-sm-center ">
                                <div class="icon">
                                    <span class="lnr-icon-location"></span>
                                </div>
                                <div class="text ml-xs--0 mt-xs-10">
                                    <h6>Visit anytime</h6>
                                    <span>{{ env('C_ADDRESS') }}</span>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Contact Details End-->

    <!-- Map Section-->
    <section class="map-section">
        <iframe class="map w-100"
            src="https://maps.google.com/maps?width=100%25&amp;height=600&amp;hl=en&amp;q=1%20Grafton%20Street,%20Dublin,%20Ireland+(My%20Business%20Name)&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"></iframe>
    </section>
@endsection
