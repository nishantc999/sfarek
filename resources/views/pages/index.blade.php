@extends('layouts.app')

@section('content')
    <!--slider area start-->
    <section class="slider_section slider_s_three mb-100">
        <div class="slider_area owl-carousel">
            <div class="single_slider d-flex align-items-center" data-bgimg="{{ asset('assets/img/slider/1.jpeg') }}">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="slider_content slider_c_three">
                                <h2>New Arrival</h2>
                                <h1>Kids LED Light Shoes</h1>
                                <p>
                                    Stylish & Comfortable footwear for kids. <span>Available in multiple colors</span>
                                </p>
                                <a href="shop.html">View Collection</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="single_slider d-flex align-items-center" data-bgimg="{{ asset('assets/img/slider/2.jpeg') }}">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="slider_content slider_c_three">
                                <h2>Premium Collection</h2>
                                <h1>Trendy Sports Shoes</h1>
                                <p>
                                    Modern design with durable sole. <span>Perfect for everyday wear</span>
                                </p>
                                <a href="shop.html">Shop Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="single_slider d-flex align-items-center" data-bgimg="{{ asset('assets/img/slider/3.jpeg') }}">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="slider_content slider_c_three">
                                <h2>Latest Collection</h2>
                                <h1>Ladies Stylish Shoes</h1>
                                <p>
                                    Elegant & comfortable designs. <span>Perfect for daily & casual wear</span>
                                </p>
                                <a href="shop.html">Explore Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--slider area end-->

    <!--categories product area start-->
    <div class="categories_product_area   mb-98">
        <div class="container">
            <div class="row">
                <div class="product_carousel product_column4 owl-carousel">
                    <div class="col-lg-3">
                        <article class="single_categories">
                            <figure>
                                <div class="categories_thumb">
                                    <a href="product-details.html"><img src="assets/img/s-product/category5.jpg"
                                            alt=""></a>
                                </div>
                                <figcaption class="categories_content">
                                    <h4 class="product_name"><a href="shop.html">Run Shoes</a></h4>
                                    <div class="product_collection">
                                        <p>13 Products</p>
                                        <a href="shop.html">+ Shop Collection</a>
                                    </div>
                                </figcaption>
                            </figure>
                        </article>
                    </div>
                    <div class="col-lg-3">
                        <article class="single_categories">
                            <figure>
                                <div class="categories_thumb">
                                    <a href="product-details.html"><img src="assets/img/s-product/category6.jpg"
                                            alt=""></a>
                                </div>
                                <figcaption class="categories_content">
                                    <h4 class="product_name"><a href="shop.html">tennis Shoes</a></h4>
                                    <div class="product_collection">
                                        <p>13 Products</p>
                                        <a href="shop.html">+ Shop Collection</a>
                                    </div>
                                </figcaption>
                            </figure>
                        </article>
                    </div>
                    <div class="col-lg-3">
                        <article class="single_categories">
                            <figure>
                                <div class="categories_thumb">
                                    <a href="product-details.html"><img src="assets/img/s-product/category7.jpg"
                                            alt=""></a>
                                </div>
                                <figcaption class="categories_content">
                                    <h4 class="product_name"><a href="shop.html">Fitness shoes</a></h4>
                                    <div class="product_collection">
                                        <p>13 Products</p>
                                        <a href="shop.html">+ Shop Collection</a>
                                    </div>
                                </figcaption>
                            </figure>
                        </article>
                    </div>
                    <div class="col-lg-3">
                        <article class="single_categories">
                            <figure>
                                <div class="categories_thumb">
                                    <a href="product-details.html"><img src="assets/img/s-product/category8.jpg"
                                            alt=""></a>
                                </div>
                                <figcaption class="categories_content">
                                    <h4 class="product_name"><a href="shop.html">Football Shoes</a></h4>
                                    <div class="product_collection">
                                        <p>13 Products</p>
                                        <a href="shop.html">+ Shop Collection</a>
                                    </div>
                                </figcaption>
                            </figure>
                        </article>
                    </div>
                    <div class="col-lg-3">
                        <article class="single_categories">
                            <figure>
                                <div class="categories_thumb">
                                    <a href="product-details.html"><img src="assets/img/s-product/category6.jpg"
                                            alt=""></a>
                                </div>
                                <figcaption class="categories_content">
                                    <h4 class="product_name"><a href="shop.html">tennis Shoes</a></h4>
                                    <div class="product_collection">
                                        <p>13 Products</p>
                                        <a href="shop.html">+ Shop Collection</a>
                                    </div>
                                </figcaption>
                            </figure>
                        </article>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--categories product area end-->

    <!--shipping area start-->
    <div class="shipping_area shipping_two mb-95">
        <div class="container">
            <div class="shipping_container">
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="single_shipping">
                            <div class="shipping_icone">
                                <img src="assets/img/about/shipping1.png" alt="">
                            </div>
                            <div class="shipping_content">
                                <h3>Free Delivery</h3>
                                <p>Free shipping on all order</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="single_shipping">
                            <div class="shipping_icone">
                                <img src="assets/img/about/shipping2.png" alt="">
                            </div>
                            <div class="shipping_content">
                                <h3>Online Support 24/7</h3>
                                <p>Support online 24 hours a day</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="single_shipping">
                            <div class="shipping_icone">
                                <img src="assets/img/about/shipping3.png" alt="">
                            </div>
                            <div class="shipping_content">
                                <h3>Money Return</h3>
                                <p>Back guarantee under 7 days</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="single_shipping">
                            <div class="shipping_icone">
                                <img src="assets/img/about/shipping4.png" alt="">
                            </div>
                            <div class="shipping_content">
                                <h3>Member Discount</h3>
                                <p>Onevery order over $120.00</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--shipping area end-->

    <!--product area start-->
    <div class="product_area  mb-95">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section_title product_shop_title">
                        <h2>Featured clothes</h2>
                    </div>
                    <div class="product_shop_collection">
                        <a href="shop.html">Shop all collection</a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="product_carousel product_column5 owl-carousel">
                    <div class="col-lg-3">
                        <article class="single_product">
                            <figure>
                                <div class="product_thumb">
                                    <a class="primary_img" href="product-details.html"><img
                                            src="assets/img/product/product27.jpg" alt=""></a>
                                    <a class="secondary_img" href="product-details.html"><img
                                            src="assets/img/product/product28.jpg" alt=""></a>
                                    <div class="label_product">
                                        <span class="label_sale">Sale</span>
                                    </div>
                                    <div class="action_links">
                                        <ul>
                                            <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                    data-bs-target="#modal_box" title="quick view"> <span
                                                        class="pe-7s-search"></span></a></li>
                                            <li class="wishlist"><a href="wishlist.html" title="Add to Wishlist"><span
                                                        class="pe-7s-like"></span></a></li>
                                            <li class="compare"><a href="#" title="Add to Compare"><span
                                                        class="pe-7s-edit"></span></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <figcaption class="product_content">
                                    <div class="product_content_inner">
                                        <h4 class="product_name"><a href="product-details.html">Donec eu libero ac dapibus
                                                are urna placerat</a></h4>
                                        <div class="price_box">
                                            <span class="old_price">$87.00</span>
                                            <span class="current_price">$78.00</span>
                                        </div>
                                    </div>
                                    <div class="add_to_cart">
                                        <a href="cart.html">Add to cart</a>
                                    </div>
                                </figcaption>
                            </figure>
                        </article>
                    </div>
                    <div class="col-lg-3">
                        <article class="single_product">
                            <figure>
                                <div class="product_thumb">
                                    <a class="primary_img" href="product-details.html"><img
                                            src="assets/img/product/product29.jpg" alt=""></a>
                                    <a class="secondary_img" href="product-details.html"><img
                                            src="assets/img/product/product30.jpg" alt=""></a>
                                    <div class="action_links">
                                        <ul>
                                            <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                    data-bs-target="#modal_box" title="quick view"> <span
                                                        class="pe-7s-search"></span></a></li>
                                            <li class="wishlist"><a href="wishlist.html" title="Add to Wishlist"><span
                                                        class="pe-7s-like"></span></a></li>
                                            <li class="compare"><a href="#" title="Add to Compare"><span
                                                        class="pe-7s-edit"></span></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <figcaption class="product_content">
                                    <div class="product_content_inner">
                                        <h4 class="product_name"><a href="product-details.html">Eodem modo vel mattis ante
                                                facilisis</a></h4>
                                        <div class="price_box">
                                            <span class="old_price">$86.00</span>
                                            <span class="current_price">$82.00</span>
                                        </div>
                                    </div>
                                    <div class="add_to_cart">
                                        <a href="cart.html">Add to cart</a>
                                    </div>
                                </figcaption>
                            </figure>
                        </article>
                    </div>
                    <div class="col-lg-3">
                        <article class="single_product">
                            <figure>
                                <div class="product_thumb">
                                    <a class="primary_img" href="product-details.html"><img
                                            src="assets/img/product/product31.jpg" alt=""></a>
                                    <a class="secondary_img" href="product-details.html"><img
                                            src="assets/img/product/product32.jpg" alt=""></a>
                                    <div class="action_links">
                                        <ul>
                                            <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                    data-bs-target="#modal_box" title="quick view"> <span
                                                        class="pe-7s-search"></span></a></li>
                                            <li class="wishlist"><a href="wishlist.html" title="Add to Wishlist"><span
                                                        class="pe-7s-like"></span></a></li>
                                            <li class="compare"><a href="#" title="Add to Compare"><span
                                                        class="pe-7s-edit"></span></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <figcaption class="product_content">
                                    <div class="product_content_inner">
                                        <h4 class="product_name"><a href="product-details.html">Eodem modo vel mattis ante
                                                facilisis</a></h4>
                                        <div class="price_box">
                                            <span class="old_price">$86.00</span>
                                            <span class="current_price">$82.00</span>
                                        </div>
                                    </div>
                                    <div class="add_to_cart">
                                        <a href="cart.html">Add to cart</a>
                                    </div>
                                </figcaption>
                            </figure>
                        </article>
                    </div>
                    <div class="col-lg-3">
                        <article class="single_product">
                            <figure>
                                <div class="product_thumb">
                                    <a class="primary_img" href="product-details.html"><img
                                            src="assets/img/product/product33.jpg" alt=""></a>
                                    <a class="secondary_img" href="product-details.html"><img
                                            src="assets/img/product/product34.jpg" alt=""></a>
                                    <div class="label_product">
                                        <span class="label_sale">Sale</span>
                                    </div>
                                    <div class="action_links">
                                        <ul>
                                            <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                    data-bs-target="#modal_box" title="quick view"> <span
                                                        class="pe-7s-search"></span></a></li>
                                            <li class="wishlist"><a href="wishlist.html" title="Add to Wishlist"><span
                                                        class="pe-7s-like"></span></a></li>
                                            <li class="compare"><a href="#" title="Add to Compare"><span
                                                        class="pe-7s-edit"></span></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <figcaption class="product_content">
                                    <div class="product_content_inner">
                                        <h4 class="product_name"><a href="product-details.html">Epicuri per lobortis
                                                eleifend eget laoreet</a></h4>
                                        <div class="price_box">
                                            <span class="old_price">$82.00</span>
                                            <span class="current_price">$77.00</span>
                                        </div>
                                    </div>
                                    <div class="add_to_cart">
                                        <a href="cart.html">Add to cart</a>
                                    </div>
                                </figcaption>
                            </figure>
                        </article>
                    </div>
                    <div class="col-lg-3">
                        <article class="single_product">
                            <figure>
                                <div class="product_thumb">
                                    <a class="primary_img" href="product-details.html"><img
                                            src="assets/img/product/product30.jpg" alt=""></a>
                                    <a class="secondary_img" href="product-details.html"><img
                                            src="assets/img/product/product29.jpg" alt=""></a>
                                    <div class="label_product">
                                        <span class="label_sale">Sale</span>
                                    </div>
                                    <div class="action_links">
                                        <ul>
                                            <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                    data-bs-target="#modal_box" title="quick view"> <span
                                                        class="pe-7s-search"></span></a></li>
                                            <li class="wishlist"><a href="wishlist.html" title="Add to Wishlist"><span
                                                        class="pe-7s-like"></span></a></li>
                                            <li class="compare"><a href="#" title="Add to Compare"><span
                                                        class="pe-7s-edit"></span></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <figcaption class="product_content">
                                    <div class="product_content_inner">
                                        <h4 class="product_name"><a href="product-details.html">Kaoreet lobortis sagittis
                                                laoreet metus feugiat</a></h4>
                                        <div class="price_box">
                                            <span class="old_price">$94.00</span>
                                            <span class="current_price">$92.00</span>
                                        </div>
                                    </div>
                                    <div class="add_to_cart">
                                        <a href="cart.html">Add to cart</a>
                                    </div>
                                </figcaption>
                            </figure>
                        </article>
                    </div>
                    <div class="col-lg-3">
                        <article class="single_product">
                            <figure>
                                <div class="product_thumb">
                                    <a class="primary_img" href="product-details.html"><img
                                            src="assets/img/product/product32.jpg" alt=""></a>
                                    <a class="secondary_img" href="product-details.html"><img
                                            src="assets/img/product/product31.jpg" alt=""></a>
                                    <div class="action_links">
                                        <ul>
                                            <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                    data-bs-target="#modal_box" title="quick view"> <span
                                                        class="pe-7s-search"></span></a></li>
                                            <li class="wishlist"><a href="wishlist.html" title="Add to Wishlist"><span
                                                        class="pe-7s-like"></span></a></li>
                                            <li class="compare"><a href="#" title="Add to Compare"><span
                                                        class="pe-7s-edit"></span></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <figcaption class="product_content">
                                    <div class="product_content_inner">
                                        <h4 class="product_name"><a href="product-details.html">Ornare sed consequat nisl
                                                eget mi porttitor</a></h4>
                                        <div class="price_box">
                                            <span class="old_price">$76.00</span>
                                            <span class="current_price">$73.00</span>
                                        </div>
                                    </div>
                                    <div class="add_to_cart">
                                        <a href="cart.html">Add to cart</a>
                                    </div>
                                </figcaption>
                            </figure>
                        </article>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--product area end-->

    <!--banner area start-->
    <div class="banner_area banner_style3 mb-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 clo2">
                    <div class="single_banner">
                        <div class="banner_thumb">
                            <a href="shop.html"><img src="assets/img/bg/banner10.jpg" alt=""></a>
                        </div>
                        <div class="banner_text5 text5_col1">
                            <h3>big sale up to 39% off this sport sneaker.</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur cing elit. Suspe ndissesuscipit sagittis leo sit met
                                condimentum estibulum issim Loremipsum dolor sit amet</p>
                            <a href="shop.html">+ shop now</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 clo3">
                    <div class="single_banner banner2">
                        <div class="banner_text5 text5_col2">
                            <h3>Positivity & Optimism Gary vayne rchuk o1</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur cing elit. Suspe ndissesuscipit sagittis leo sit met
                                condimentum estibulum issim Loremipsum dolor sit amet</p>
                            <a href="shop.html">+ shop now</a>
                        </div>
                        <div class="banner_thumb">
                            <a href="shop.html"><img src="assets/img/bg/banner11.jpg" alt=""></a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--banner area end-->

    <!--banner area start-->
    <div class="banner_area banner_area3 mb-98">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single_banner">
                        <div class="banner_thumb">
                            <a href="shop.html"><img src="assets/img/bg/banner12.jpg" alt=""></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single_banner">
                        <div class="banner_thumb">
                            <a href="shop.html"><img src="assets/img/bg/banner13.jpg" alt=""></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single_banner col3">
                        <div class="banner_thumb">
                            <a href="shop.html"><img src="assets/img/bg/banner14.jpg" alt=""></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--banner area end-->

    <!--product area start-->
    <div class="product_area  mb-95">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="product_header">
                        <div class="section_title">
                            <h2>Our Categories</h2>
                        </div>
                        <div class="product_tab_btn">
                            <ul class="nav" role="tablist">
                                <li>
                                    <a class="active" data-bs-toggle="tab" href="#tennis" role="tab"
                                        aria-controls="tennis" aria-selected="true">
                                        + Tennis
                                    </a>
                                </li>
                                <li>
                                    <a data-bs-toggle="tab" href="#fitness" role="tab" aria-controls="fitness"
                                        aria-selected="false">
                                        + Fitness
                                    </a>
                                </li>
                                <li>
                                    <a data-bs-toggle="tab" href="#football" role="tab" aria-controls="football"
                                        aria-selected="false">
                                        + Football
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="product_container">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="tennis" role="tabpanel">
                        <div class="row">
                            <div class="product_carousel product_column5 owl-carousel">
                                <div class="col-lg-3">
                                    <article class="single_product">
                                        <figure>
                                            <div class="product_thumb">
                                                <a class="primary_img" href="product-details.html"><img
                                                        src="assets/img/product/product34.jpg" alt=""></a>
                                                <a class="secondary_img" href="product-details.html"><img
                                                        src="assets/img/product/product33.jpg" alt=""></a>
                                                <div class="action_links">
                                                    <ul>
                                                        <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#modal_box" title="quick view"> <span
                                                                    class="pe-7s-search"></span></a></li>
                                                        <li class="wishlist"><a href="wishlist.html"
                                                                title="Add to Wishlist"><span
                                                                    class="pe-7s-like"></span></a></li>
                                                        <li class="compare"><a href="#"
                                                                title="Add to Compare"><span
                                                                    class="pe-7s-edit"></span></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <figcaption class="product_content">
                                                <div class="product_content_inner">
                                                    <h4 class="product_name"><a href="product-details.html">Eodem modo vel
                                                            are mattis ante his facilisis</a></h4>
                                                    <div class="price_box">
                                                        <span class="old_price">$86.00</span>
                                                        <span class="current_price">$82.00</span>
                                                    </div>
                                                </div>
                                                <div class="add_to_cart">
                                                    <a href="cart.html">Add to cart</a>
                                                </div>
                                            </figcaption>
                                        </figure>
                                    </article>
                                </div>
                                <div class="col-lg-3">
                                    <article class="single_product">
                                        <figure>
                                            <div class="product_thumb">
                                                <a class="primary_img" href="product-details.html"><img
                                                        src="assets/img/product/product32.jpg" alt=""></a>
                                                <a class="secondary_img" href="product-details.html"><img
                                                        src="assets/img/product/product31.jpg" alt=""></a>
                                                <div class="label_product">
                                                    <span class="label_sale">Sale</span>
                                                </div>
                                                <div class="action_links">
                                                    <ul>
                                                        <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#modal_box" title="quick view"> <span
                                                                    class="pe-7s-search"></span></a></li>
                                                        <li class="wishlist"><a href="wishlist.html"
                                                                title="Add to Wishlist"><span
                                                                    class="pe-7s-like"></span></a></li>
                                                        <li class="compare"><a href="#"
                                                                title="Add to Compare"><span
                                                                    class="pe-7s-edit"></span></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <figcaption class="product_content">
                                                <div class="product_content_inner">
                                                    <h4 class="product_name"><a href="product-details.html">Epicuri per
                                                            lobortis eleifend eget laoreet</a></h4>
                                                    <div class="price_box">
                                                        <span class="old_price">$82.00</span>
                                                        <span class="current_price">$77.00</span>
                                                    </div>
                                                </div>
                                                <div class="add_to_cart">
                                                    <a href="cart.html">Add to cart</a>
                                                </div>
                                            </figcaption>
                                        </figure>
                                    </article>
                                </div>
                                <div class="col-lg-3">
                                    <article class="single_product">
                                        <figure>
                                            <div class="product_thumb">
                                                <a class="primary_img" href="product-details.html"><img
                                                        src="assets/img/product/product30.jpg" alt=""></a>
                                                <a class="secondary_img" href="product-details.html"><img
                                                        src="assets/img/product/product29.jpg" alt=""></a>
                                                <div class="label_product">
                                                    <span class="label_sale">Sale</span>
                                                </div>
                                                <div class="action_links">
                                                    <ul>
                                                        <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#modal_box" title="quick view"> <span
                                                                    class="pe-7s-search"></span></a></li>
                                                        <li class="wishlist"><a href="wishlist.html"
                                                                title="Add to Wishlist"><span
                                                                    class="pe-7s-like"></span></a></li>
                                                        <li class="compare"><a href="#"
                                                                title="Add to Compare"><span
                                                                    class="pe-7s-edit"></span></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <figcaption class="product_content">
                                                <div class="product_content_inner">
                                                    <h4 class="product_name"><a href="product-details.html">Kaoreet
                                                            lobortis sagittis laoreet metus feugiat</a></h4>
                                                    <div class="price_box">
                                                        <span class="old_price">$94.00</span>
                                                        <span class="current_price">$92.00</span>
                                                    </div>
                                                </div>
                                                <div class="add_to_cart">
                                                    <a href="cart.html">Add to cart</a>
                                                </div>
                                            </figcaption>
                                        </figure>
                                    </article>
                                </div>
                                <div class="col-lg-3">
                                    <article class="single_product">
                                        <figure>
                                            <div class="product_thumb">
                                                <a class="primary_img" href="product-details.html"><img
                                                        src="assets/img/product/product28.jpg" alt=""></a>
                                                <a class="secondary_img" href="product-details.html"><img
                                                        src="assets/img/product/product27.jpg" alt=""></a>
                                                <div class="action_links">
                                                    <ul>
                                                        <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#modal_box" title="quick view"> <span
                                                                    class="pe-7s-search"></span></a></li>
                                                        <li class="wishlist"><a href="wishlist.html"
                                                                title="Add to Wishlist"><span
                                                                    class="pe-7s-like"></span></a></li>
                                                        <li class="compare"><a href="#"
                                                                title="Add to Compare"><span
                                                                    class="pe-7s-edit"></span></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <figcaption class="product_content">
                                                <div class="product_content_inner">
                                                    <h4 class="product_name"><a href="product-details.html">Ornare sed
                                                            consequat nisl eget mi porttitor</a></h4>
                                                    <div class="price_box">
                                                        <span class="old_price">$76.00</span>
                                                        <span class="current_price">$73.00</span>
                                                    </div>
                                                </div>
                                                <div class="add_to_cart">
                                                    <a href="cart.html">Add to cart</a>
                                                </div>
                                            </figcaption>
                                        </figure>
                                    </article>
                                </div>
                                <div class="col-lg-3">
                                    <article class="single_product">
                                        <figure>
                                            <div class="product_thumb">
                                                <a class="primary_img" href="product-details.html"><img
                                                        src="assets/img/product/product30.jpg" alt=""></a>
                                                <a class="secondary_img" href="product-details.html"><img
                                                        src="assets/img/product/product31.jpg" alt=""></a>
                                                <div class="label_product">
                                                    <span class="label_sale">Sale</span>
                                                </div>
                                                <div class="action_links">
                                                    <ul>
                                                        <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#modal_box" title="quick view"> <span
                                                                    class="pe-7s-search"></span></a></li>
                                                        <li class="wishlist"><a href="wishlist.html"
                                                                title="Add to Wishlist"><span
                                                                    class="pe-7s-like"></span></a></li>
                                                        <li class="compare"><a href="#"
                                                                title="Add to Compare"><span
                                                                    class="pe-7s-edit"></span></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <figcaption class="product_content">
                                                <div class="product_content_inner">
                                                    <h4 class="product_name"><a href="product-details.html">Donec eu
                                                            libero ac dapibus urna placerat</a></h4>
                                                    <div class="price_box">
                                                        <span class="old_price">$87.00</span>
                                                        <span class="current_price">$78.00</span>
                                                    </div>
                                                </div>
                                                <div class="add_to_cart">
                                                    <a href="cart.html">Add to cart</a>
                                                </div>
                                            </figcaption>
                                        </figure>
                                    </article>
                                </div>
                                <div class="col-lg-3">
                                    <article class="single_product">
                                        <figure>
                                            <div class="product_thumb">
                                                <a class="primary_img" href="product-details.html"><img
                                                        src="assets/img/product/product32.jpg" alt=""></a>
                                                <a class="secondary_img" href="product-details.html"><img
                                                        src="assets/img/product/product33.jpg" alt=""></a>
                                                <div class="action_links">
                                                    <ul>
                                                        <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#modal_box" title="quick view"> <span
                                                                    class="pe-7s-search"></span></a></li>
                                                        <li class="wishlist"><a href="wishlist.html"
                                                                title="Add to Wishlist"><span
                                                                    class="pe-7s-like"></span></a></li>
                                                        <li class="compare"><a href="#"
                                                                title="Add to Compare"><span
                                                                    class="pe-7s-edit"></span></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <figcaption class="product_content">
                                                <div class="product_content_inner">
                                                    <h4 class="product_name"><a href="product-details.html">Eodem modo vel
                                                            mattis ante facilisis</a></h4>
                                                    <div class="price_box">
                                                        <span class="old_price">$86.00</span>
                                                        <span class="current_price">$82.00</span>
                                                    </div>
                                                </div>
                                                <div class="add_to_cart">
                                                    <a href="cart.html">Add to cart</a>
                                                </div>
                                            </figcaption>
                                        </figure>
                                    </article>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="fitness" role="tabpanel">
                        <div class="row">
                            <div class="product_carousel product_column5 owl-carousel">
                                <div class="col-lg-3">
                                    <article class="single_product">
                                        <figure>
                                            <div class="product_thumb">
                                                <a class="primary_img" href="product-details.html"><img
                                                        src="assets/img/product/product27.jpg" alt=""></a>
                                                <a class="secondary_img" href="product-details.html"><img
                                                        src="assets/img/product/product28.jpg" alt=""></a>
                                                <div class="label_product">
                                                    <span class="label_sale">Sale</span>
                                                </div>
                                                <div class="action_links">
                                                    <ul>
                                                        <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#modal_box" title="quick view"> <span
                                                                    class="pe-7s-search"></span></a></li>
                                                        <li class="wishlist"><a href="wishlist.html"
                                                                title="Add to Wishlist"><span
                                                                    class="pe-7s-like"></span></a></li>
                                                        <li class="compare"><a href="#"
                                                                title="Add to Compare"><span
                                                                    class="pe-7s-edit"></span></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <figcaption class="product_content">
                                                <div class="product_content_inner">
                                                    <h4 class="product_name"><a href="product-details.html">Donec eu
                                                            libero ac dapibus urna placerat</a></h4>
                                                    <div class="price_box">
                                                        <span class="old_price">$87.00</span>
                                                        <span class="current_price">$78.00</span>
                                                    </div>
                                                </div>
                                                <div class="add_to_cart">
                                                    <a href="cart.html">Add to cart</a>
                                                </div>
                                            </figcaption>
                                        </figure>
                                    </article>
                                </div>
                                <div class="col-lg-3">
                                    <article class="single_product">
                                        <figure>
                                            <div class="product_thumb">
                                                <a class="primary_img" href="product-details.html"><img
                                                        src="assets/img/product/product29.jpg" alt=""></a>
                                                <a class="secondary_img" href="product-details.html"><img
                                                        src="assets/img/product/product30.jpg" alt=""></a>
                                                <div class="action_links">
                                                    <ul>
                                                        <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#modal_box" title="quick view"> <span
                                                                    class="pe-7s-search"></span></a></li>
                                                        <li class="wishlist"><a href="wishlist.html"
                                                                title="Add to Wishlist"><span
                                                                    class="pe-7s-like"></span></a></li>
                                                        <li class="compare"><a href="#"
                                                                title="Add to Compare"><span
                                                                    class="pe-7s-edit"></span></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <figcaption class="product_content">
                                                <div class="product_content_inner">
                                                    <h4 class="product_name"><a href="product-details.html">Eodem modo vel
                                                            mattis ante facilisis</a></h4>
                                                    <div class="price_box">
                                                        <span class="old_price">$86.00</span>
                                                        <span class="current_price">$82.00</span>
                                                    </div>
                                                </div>
                                                <div class="add_to_cart">
                                                    <a href="cart.html">Add to cart</a>
                                                </div>
                                            </figcaption>
                                        </figure>
                                    </article>
                                </div>
                                <div class="col-lg-3">
                                    <article class="single_product">
                                        <figure>
                                            <div class="product_thumb">
                                                <a class="primary_img" href="product-details.html"><img
                                                        src="assets/img/product/product31.jpg" alt=""></a>
                                                <a class="secondary_img" href="product-details.html"><img
                                                        src="assets/img/product/product32.jpg" alt=""></a>
                                                <div class="action_links">
                                                    <ul>
                                                        <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#modal_box" title="quick view"> <span
                                                                    class="pe-7s-search"></span></a></li>
                                                        <li class="wishlist"><a href="wishlist.html"
                                                                title="Add to Wishlist"><span
                                                                    class="pe-7s-like"></span></a></li>
                                                        <li class="compare"><a href="#"
                                                                title="Add to Compare"><span
                                                                    class="pe-7s-edit"></span></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <figcaption class="product_content">
                                                <div class="product_content_inner">
                                                    <h4 class="product_name"><a href="product-details.html">Eodem modo vel
                                                            mattis ante facilisis</a></h4>
                                                    <div class="price_box">
                                                        <span class="old_price">$86.00</span>
                                                        <span class="current_price">$82.00</span>
                                                    </div>
                                                </div>
                                                <div class="add_to_cart">
                                                    <a href="cart.html">Add to cart</a>
                                                </div>
                                            </figcaption>
                                        </figure>
                                    </article>
                                </div>
                                <div class="col-lg-3">
                                    <article class="single_product">
                                        <figure>
                                            <div class="product_thumb">
                                                <a class="primary_img" href="product-details.html"><img
                                                        src="assets/img/product/product33.jpg" alt=""></a>
                                                <a class="secondary_img" href="product-details.html"><img
                                                        src="assets/img/product/product34.jpg" alt=""></a>
                                                <div class="label_product">
                                                    <span class="label_sale">Sale</span>
                                                </div>
                                                <div class="action_links">
                                                    <ul>
                                                        <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#modal_box" title="quick view"> <span
                                                                    class="pe-7s-search"></span></a></li>
                                                        <li class="wishlist"><a href="wishlist.html"
                                                                title="Add to Wishlist"><span
                                                                    class="pe-7s-like"></span></a></li>
                                                        <li class="compare"><a href="#"
                                                                title="Add to Compare"><span
                                                                    class="pe-7s-edit"></span></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <figcaption class="product_content">
                                                <div class="product_content_inner">
                                                    <h4 class="product_name"><a href="product-details.html">Epicuri per
                                                            lobortis eleifend eget laoreet</a></h4>
                                                    <div class="price_box">
                                                        <span class="old_price">$82.00</span>
                                                        <span class="current_price">$77.00</span>
                                                    </div>
                                                </div>
                                                <div class="add_to_cart">
                                                    <a href="cart.html">Add to cart</a>
                                                </div>
                                            </figcaption>
                                        </figure>
                                    </article>
                                </div>
                                <div class="col-lg-3">
                                    <article class="single_product">
                                        <figure>
                                            <div class="product_thumb">
                                                <a class="primary_img" href="product-details.html"><img
                                                        src="assets/img/product/product27.jpg" alt=""></a>
                                                <a class="secondary_img" href="product-details.html"><img
                                                        src="assets/img/product/product28.jpg" alt=""></a>
                                                <div class="label_product">
                                                    <span class="label_sale">Sale</span>
                                                </div>
                                                <div class="action_links">
                                                    <ul>
                                                        <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#modal_box" title="quick view"> <span
                                                                    class="pe-7s-search"></span></a></li>
                                                        <li class="wishlist"><a href="wishlist.html"
                                                                title="Add to Wishlist"><span
                                                                    class="pe-7s-like"></span></a></li>
                                                        <li class="compare"><a href="#"
                                                                title="Add to Compare"><span
                                                                    class="pe-7s-edit"></span></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <figcaption class="product_content">
                                                <div class="product_content_inner">
                                                    <h4 class="product_name"><a href="product-details.html">Kaoreet
                                                            lobortis sagittis laoreet metus feugiat</a></h4>
                                                    <div class="price_box">
                                                        <span class="old_price">$94.00</span>
                                                        <span class="current_price">$92.00</span>
                                                    </div>
                                                </div>
                                                <div class="add_to_cart">
                                                    <a href="cart.html">Add to cart</a>
                                                </div>
                                            </figcaption>
                                        </figure>
                                    </article>
                                </div>
                                <div class="col-lg-3">
                                    <article class="single_product">
                                        <figure>
                                            <div class="product_thumb">
                                                <a class="primary_img" href="product-details.html"><img
                                                        src="assets/img/product/product29.jpg" alt=""></a>
                                                <a class="secondary_img" href="product-details.html"><img
                                                        src="assets/img/product/product30.jpg" alt=""></a>
                                                <div class="action_links">
                                                    <ul>
                                                        <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#modal_box" title="quick view"> <span
                                                                    class="pe-7s-search"></span></a></li>
                                                        <li class="wishlist"><a href="wishlist.html"
                                                                title="Add to Wishlist"><span
                                                                    class="pe-7s-like"></span></a></li>
                                                        <li class="compare"><a href="#"
                                                                title="Add to Compare"><span
                                                                    class="pe-7s-edit"></span></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <figcaption class="product_content">
                                                <div class="product_content_inner">
                                                    <h4 class="product_name"><a href="product-details.html">Ornare sed
                                                            consequat nisl eget mi porttitor</a></h4>
                                                    <div class="price_box">
                                                        <span class="old_price">$76.00</span>
                                                        <span class="current_price">$73.00</span>
                                                    </div>
                                                </div>
                                                <div class="add_to_cart">
                                                    <a href="cart.html">Add to cart</a>
                                                </div>
                                            </figcaption>
                                        </figure>
                                    </article>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="football" role="tabpanel">
                        <div class="row">
                            <div class="product_carousel product_column5 owl-carousel">
                                <div class="col-lg-3">
                                    <article class="single_product">
                                        <figure>
                                            <div class="product_thumb">
                                                <a class="primary_img" href="product-details.html"><img
                                                        src="assets/img/product/product31.jpg" alt=""></a>
                                                <a class="secondary_img" href="product-details.html"><img
                                                        src="assets/img/product/product32.jpg" alt=""></a>
                                                <div class="label_product">
                                                    <span class="label_sale">Sale</span>
                                                </div>
                                                <div class="action_links">
                                                    <ul>
                                                        <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#modal_box" title="quick view"> <span
                                                                    class="pe-7s-search"></span></a></li>
                                                        <li class="wishlist"><a href="wishlist.html"
                                                                title="Add to Wishlist"><span
                                                                    class="pe-7s-like"></span></a></li>
                                                        <li class="compare"><a href="#"
                                                                title="Add to Compare"><span
                                                                    class="pe-7s-edit"></span></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <figcaption class="product_content">
                                                <div class="product_content_inner">
                                                    <h4 class="product_name"><a href="product-details.html">Kaoreet
                                                            lobortis sagittis laoreet metus feugiat</a></h4>
                                                    <div class="price_box">
                                                        <span class="old_price">$94.00</span>
                                                        <span class="current_price">$92.00</span>
                                                    </div>
                                                </div>
                                                <div class="add_to_cart">
                                                    <a href="cart.html">Add to cart</a>
                                                </div>
                                            </figcaption>
                                        </figure>
                                    </article>
                                </div>
                                <div class="col-lg-3">
                                    <article class="single_product">
                                        <figure>
                                            <div class="product_thumb">
                                                <a class="primary_img" href="product-details.html"><img
                                                        src="assets/img/product/product33.jpg" alt=""></a>
                                                <a class="secondary_img" href="product-details.html"><img
                                                        src="assets/img/product/product34.jpg" alt=""></a>
                                                <div class="action_links">
                                                    <ul>
                                                        <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#modal_box" title="quick view"> <span
                                                                    class="pe-7s-search"></span></a></li>
                                                        <li class="wishlist"><a href="wishlist.html"
                                                                title="Add to Wishlist"><span
                                                                    class="pe-7s-like"></span></a></li>
                                                        <li class="compare"><a href="#"
                                                                title="Add to Compare"><span
                                                                    class="pe-7s-edit"></span></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <figcaption class="product_content">
                                                <div class="product_content_inner">
                                                    <h4 class="product_name"><a href="product-details.html">Ornare sed
                                                            consequat nisl eget mi porttitor</a></h4>
                                                    <div class="price_box">
                                                        <span class="old_price">$76.00</span>
                                                        <span class="current_price">$73.00</span>
                                                    </div>
                                                </div>
                                                <div class="add_to_cart">
                                                    <a href="cart.html">Add to cart</a>
                                                </div>
                                            </figcaption>
                                        </figure>
                                    </article>
                                </div>
                                <div class="col-lg-3">
                                    <article class="single_product">
                                        <figure>
                                            <div class="product_thumb">
                                                <a class="primary_img" href="product-details.html"><img
                                                        src="assets/img/product/product28.jpg" alt=""></a>
                                                <a class="secondary_img" href="product-details.html"><img
                                                        src="assets/img/product/product27.jpg" alt=""></a>
                                                <div class="action_links">
                                                    <ul>
                                                        <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#modal_box" title="quick view"> <span
                                                                    class="pe-7s-search"></span></a></li>
                                                        <li class="wishlist"><a href="wishlist.html"
                                                                title="Add to Wishlist"><span
                                                                    class="pe-7s-like"></span></a></li>
                                                        <li class="compare"><a href="#"
                                                                title="Add to Compare"><span
                                                                    class="pe-7s-edit"></span></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <figcaption class="product_content">
                                                <div class="product_content_inner">
                                                    <h4 class="product_name"><a href="product-details.html">Eodem modo vel
                                                            mattis ante facilisis</a></h4>
                                                    <div class="price_box">
                                                        <span class="old_price">$86.00</span>
                                                        <span class="current_price">$82.00</span>
                                                    </div>
                                                </div>
                                                <div class="add_to_cart">
                                                    <a href="cart.html">Add to cart</a>
                                                </div>
                                            </figcaption>
                                        </figure>
                                    </article>
                                </div>
                                <div class="col-lg-3">
                                    <article class="single_product">
                                        <figure>
                                            <div class="product_thumb">
                                                <a class="primary_img" href="product-details.html"><img
                                                        src="assets/img/product/product30.jpg" alt=""></a>
                                                <a class="secondary_img" href="product-details.html"><img
                                                        src="assets/img/product/product29.jpg" alt=""></a>
                                                <div class="label_product">
                                                    <span class="label_sale">Sale</span>
                                                </div>
                                                <div class="action_links">
                                                    <ul>
                                                        <li class="quick_button"><a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#modal_box" title="quick view"> <span
                                                                    class="pe-7s-search"></span></a></li>
                                                        <li class="wishlist"><a href="wishlist.html"
                                                                title="Add to Wishlist"><span
                                                                    class="pe-7s-like"></span></a></li>
                                                        <li class="compare"><a href="#"
                                                                title="Add to Compare"><span
                                                                    class="pe-7s-edit"></span></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <figcaption class="product_content">
                                                <div class="product_content_inner">
                                                    <h4 class="product_name"><a href="product-details.html">Epicuri per
                                                            lobortis eleifend eget laoreet</a></h4>
                                                    <div class="price_box">
                                                        <span class="old_price">$82.00</span>
                                                        <span class="current_price">$77.00</span>
                                                    </div>
                                                </div>
                                                <div class="add_to_cart">
                                                    <a href="cart.html">Add to cart</a>
                                                </div>
                                            </figcaption>
                                        </figure>
                                    </article>
                                </div>

                                <div class="col-lg-3">
                                    <article class="single_product">
                                        <figure>
                                            <div class="product_thumb">
                                                <a class="primary_img" href="product-details.html"><img
                                                        src="assets/img/product/product32.jpg" alt=""></a>
                                                <a class="secondary_img" href="product-details.html"><img
                                                        src="assets/img/product/product31.jpg" alt=""></a>
                                                <div class="label_product">
                                                    <span class="label_sale">Sale</span>
                                                </div>
                                                <div class="action_links">
                                                    <ul>
                                                        <li class="quick_button"><a href="#"
                                                                data-bs-toggle="modal" data-bs-target="#modal_box"
                                                                title="quick view"> <span
                                                                    class="pe-7s-search"></span></a></li>
                                                        <li class="wishlist"><a href="wishlist.html"
                                                                title="Add to Wishlist"><span
                                                                    class="pe-7s-like"></span></a></li>
                                                        <li class="compare"><a href="#"
                                                                title="Add to Compare"><span
                                                                    class="pe-7s-edit"></span></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <figcaption class="product_content">
                                                <div class="product_content_inner">
                                                    <h4 class="product_name"><a href="product-details.html">Donec eu
                                                            libero ac dapibus urna placerat</a></h4>
                                                    <div class="price_box">
                                                        <span class="old_price">$87.00</span>
                                                        <span class="current_price">$78.00</span>
                                                    </div>
                                                </div>
                                                <div class="add_to_cart">
                                                    <a href="cart.html">Add to cart</a>
                                                </div>
                                            </figcaption>
                                        </figure>
                                    </article>
                                </div>
                                <div class="col-lg-3">
                                    <article class="single_product">
                                        <figure>
                                            <div class="product_thumb">
                                                <a class="primary_img" href="product-details.html"><img
                                                        src="assets/img/product/product34.jpg" alt=""></a>
                                                <a class="secondary_img" href="product-details.html"><img
                                                        src="assets/img/product/product33.jpg" alt=""></a>
                                                <div class="action_links">
                                                    <ul>
                                                        <li class="quick_button"><a href="#"
                                                                data-bs-toggle="modal" data-bs-target="#modal_box"
                                                                title="quick view"> <span
                                                                    class="pe-7s-search"></span></a></li>
                                                        <li class="wishlist"><a href="wishlist.html"
                                                                title="Add to Wishlist"><span
                                                                    class="pe-7s-like"></span></a></li>
                                                        <li class="compare"><a href="#"
                                                                title="Add to Compare"><span
                                                                    class="pe-7s-edit"></span></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <figcaption class="product_content">
                                                <div class="product_content_inner">
                                                    <h4 class="product_name"><a href="product-details.html">Eodem modo
                                                            vel mattis ante facilisis</a></h4>
                                                    <div class="price_box">
                                                        <span class="old_price">$86.00</span>
                                                        <span class="current_price">$82.00</span>
                                                    </div>
                                                </div>
                                                <div class="add_to_cart">
                                                    <a href="cart.html">Add to cart</a>
                                                </div>
                                            </figcaption>
                                        </figure>
                                    </article>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!--product area end-->

    <!--testimonial brand area-->
    <div class="testimonial_brand">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="testimonial_container testimonial_inner3">
                        <div class="testimonial_wrapper  testimonial_collumn1 owl-carousel">
                            <div class="single_testimonial">
                                <div class="testimonial_thumb">
                                    <img src="assets/img/about/testimonial1.png" alt="">
                                </div>
                                <div class="testimonial_content">
                                    <h3><a href="#">John Sullivan</a></h3>
                                    <span>Customer</span>
                                    <p>These guys have been absolutely outstanding. Perfect Themes and the best of all that
                                        you have many options to choose! Best Support team ever! Very fast responding! Thank
                                        you very much! I highly recommend this theme and these people!</p>

                                </div>
                            </div>
                            <div class="single_testimonial">
                                <div class="testimonial_thumb">
                                    <img src="assets/img/about/testimonial2.png" alt="">
                                </div>
                                <div class="testimonial_content">
                                    <h3><a href="#">Jenifer Brown</a></h3>
                                    <span>Customer</span>
                                    <p>These guys have been absolutely outstanding. Perfect Themes and the best of all that
                                        you have many options to choose! Best Support team ever! Very fast responding! Thank
                                        you very much! I highly recommend this theme and these people!</p>
                                </div>
                            </div>
                            <div class="single_testimonial">
                                <div class="testimonial_thumb">
                                    <img src="assets/img/about/testimonial3.png" alt="">
                                </div>
                                <div class="testimonial_content">
                                    <h3><a href="#">Kathy Young</a></h3>
                                    <span>Customer</span>
                                    <p>These guys have been absolutely outstanding. Perfect Themes and the best of all that
                                        you have many options to choose! Best Support team ever! Very fast responding! Thank
                                        you very much! I highly recommend this theme and these people!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="brand_container3 owl-carousel">
                        <div class="brand_items">
                            <div class="single_brand">
                                <a href="#"><img src="assets/img/brand/brand8.png" alt=""></a>
                            </div>
                            <div class="single_brand">
                                <a href="#"><img src="assets/img/brand/brand9.png" alt=""></a>
                            </div>
                            <div class="single_brand">
                                <a href="#"><img src="assets/img/brand/brand10.png" alt=""></a>
                            </div>

                        </div>
                        <div class="brand_items">
                            <div class="single_brand">
                                <a href="#"><img src="assets/img/brand/brand11.png" alt=""></a>
                            </div>
                            <div class="single_brand">
                                <a href="#"><img src="assets/img/brand/brand12.png" alt=""></a>
                            </div>
                            <div class="single_brand">
                                <a href="#"><img src="assets/img/brand/brand13.png" alt=""></a>
                            </div>
                        </div>
                        <div class="brand_items">
                            <div class="single_brand">
                                <a href="#"><img src="assets/img/brand/brand14.png" alt=""></a>
                            </div>
                            <div class="single_brand">
                                <a href="#"><img src="assets/img/brand/brand8.png" alt=""></a>
                            </div>
                            <div class="single_brand">
                                <a href="#"><img src="assets/img/brand/brand9.png" alt=""></a>
                            </div>
                        </div>
                        <div class="brand_items">
                            <div class="single_brand">
                                <a href="#"><img src="assets/img/brand/brand10.png" alt=""></a>
                            </div>
                            <div class="single_brand">
                                <a href="#"><img src="assets/img/brand/brand11.png" alt=""></a>
                            </div>
                            <div class="single_brand">
                                <a href="#"><img src="assets/img/brand/brand12.png" alt=""></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--testimonial brand area end-->

    <!--discount banner area start-->
    <div class="discount_banner_area mb-95">
        <div class="container-fluid p-0">
            <div class="banner_thumb">
                <a href="shop.html"><img src="assets/img/bg/banner15.jpg" alt=""></a>
                <div class="banner_text3 banner_text_three">
                    <h3>Minimalist Spring Collection</h3>
                    <h2>up TO 40% off</h2>
                    <p>An exclusive selection of this season’s trends. <span>Exclusively online!</span></p>
                    <a href="shop.html">shop now</a>
                </div>
            </div>
        </div>
    </div>
    <!--discount banner area end-->

    <!--blog area start-->
    <section class="blog_section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section_title product_shop_title">
                        <h2>latest Blogs</h2>
                    </div>
                    <div class="product_shop_collection">
                        <a href="blog.html">View all posts</a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="blog_carousel blog_column3 owl-carousel">
                    <div class="col-lg-4">
                        <div class="single_blog">
                            <div class="blog_thumb">
                                <a href="blog-details.html"><img src="assets/img/blog/blog1.jpg" alt=""></a>
                            </div>
                            <div class="blog_content_wrapper">
                                <div class="post_date">
                                    <p>24 <span>Apr</span></p>
                                </div>
                                <div class="blog_content">
                                    <h4><a href="blog-details.html">Blog image post (sticky)</a></h4>
                                    <span>By <a href="#">admin</a></span>
                                    <p>Donec vitae hendrerit arcu, sit amet faucibus nisl. Cras pretium arcu ex. Aenean
                                        posuere libero eu augue condimentum rhoncus. Praesent</p>
                                    <a href="blog-details.html">+ Read more</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="single_blog">
                            <div class="blog_thumb">
                                <a href="blog-details.html"><img src="assets/img/blog/blog2.jpg" alt=""></a>
                            </div>
                            <div class="blog_content_wrapper">
                                <div class="post_date">
                                    <p>24 <span>Apr</span></p>
                                </div>
                                <div class="blog_content">
                                    <h4><a href="blog-details.html">Post with Gallery</a></h4>
                                    <span>By <a href="#">admin</a></span>
                                    <p>Donec vitae hendrerit arcu, sit amet faucibus nisl. Cras pretium arcu ex. Aenean
                                        posuere libero eu augue condimentum rhoncus. Praesent</p>
                                    <a href="blog-details.html">+ Read more</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="single_blog">
                            <div class="blog_thumb">
                                <a href="blog-details.html"><img src="assets/img/blog/blog3.jpg" alt=""></a>
                            </div>
                            <div class="blog_content_wrapper">
                                <div class="post_date">
                                    <p>24 <span>Apr</span></p>
                                </div>
                                <div class="blog_content">
                                    <h4><a href="blog-details.html">Maecenas ultricies</a></h4>
                                    <span>By <a href="#">admin</a></span>
                                    <p>Donec vitae hendrerit arcu, sit amet faucibus nisl. Cras pretium arcu ex. Aenean
                                        posuere libero eu augue condimentum rhoncus. Praesent</p>
                                    <a href="blog-details.html">+ Read more</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="single_blog">
                            <div class="blog_thumb">
                                <a href="blog-details.html"><img src="assets/img/blog/blog4.jpg" alt=""></a>
                            </div>
                            <div class="blog_content_wrapper">
                                <div class="post_date">
                                    <p>24 <span>Apr</span></p>
                                </div>
                                <div class="blog_content">
                                    <h4><a href="blog-details.html">Praesent imperdie</a></h4>
                                    <span>By <a href="#">admin</a></span>
                                    <p>Donec vitae hendrerit arcu, sit amet faucibus nisl. Cras pretium arcu ex. Aenean
                                        posuere libero eu augue condimentum rhoncus. Praesent</p>
                                    <a href="blog-details.html">+ Read more</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--blog area end-->
@endsection
