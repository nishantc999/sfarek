 {{-- <div class="preloader"></div>


 
    <header class="main-header header-style-one">
     <!-- Header Top -->
     <div class="header-top">
         <div class="inner-container">
             <div class="top-left">
                 <ul class="social-icon-one light">



                     @if (!empty(env('X')) && env('X') !== '#')
                         <li>
                             <a href="{{ env('X') }}" target="_blank">
                                 <i class="fa fa-x"></i>
                             </a>
                         </li>
                     @endif

                     @if (!empty(env('INSTA')) && env('INSTA') !== '#')
                         <li>
                             <a href="{{ env('INSTA') }}" target="_blank">
                                 <i class="fab fa-instagram"></i>
                             </a>
                         </li>
                     @endif

                     @if (!empty(env('FB')) && env('FB') !== '#')
                         <li>
                             <a href="{{ env('FB') }}" target="_blank">
                                 <i class="fab fa-facebook-f"></i>
                             </a>
                         </li>
                     @endif

                     @if (!empty(env('LINKEDIN')) && env('LINKEDIN') !== '#')
                         <li>
                             <a href="{{ env('LINKEDIN') }}" target="_blank">
                                 <i class="fab fa-linkedin-in"></i>
                             </a>
                         </li>
                     @endif

                 </ul>
             </div>
             <div class="top-center">
                 <!-- Info List -->
                 <ul class="list-style-one light">
                     <li><i class="far fa-envelope"></i>
                         <a href="mailto:{{ env('C_EMAIL') }}"><span
                                 class="__cf_email__">{{ env('C_EMAIL') }}</span></a>
                     </li>
                     <li><i class="far fa-map-marker"></i> <a href="tel:{{ env('C_MOBILE') }}"><span
                                 class="__cf_email__">{{ env('C_MOBILE') }}</span></a></li>
                 </ul>
             </div>
             <div class="top-right">
           
             </div>
         </div>
     </div>
     <!-- Header Top -->

     <div class="header-lower">
         <!-- Main box -->
         <div class="main-box">
             <div class="logo-box">
                 <div class="logo"><a href="{{ route('home') }}"><img src="{{asset('images/logo-2.png')}}" alt="Logo"></a>
                 </div>
             </div>

             <!--Nav Box-->
             <div class="nav-outer">
                 <nav class="nav main-menu">
                     <ul class="navigation">
                         <li><a href="{{ route('home') }}">Home</a></li>
                         <li><a href="{{ route('about') }}">About Us</a></li>
               
                         <li class="dropdown">
                             <a href="#">Products</a>
                             <ul>

                                 <li class="dropdown">
                                     <a href="#">Switches</a>
                                     <ul>
                                         <li><a href="{{ route('modular_switches') }}">Modular Switches</a></li>
                                         <li><a href="{{ route('module_2_switches') }}">2 Module Switches</a></li>
                                         <li><a href="{{ route('surface_switches') }}">Surface Switches</a></li>
                                         <li><a href="{{ route('bed_switches') }}">Bed Switches</a></li>

                                     </ul>
                                 </li>
                                 <li class="dropdown">
                                     <a href="#">Sockets</a>
                                     <ul>
                                         <li><a href="{{ route('sockets') }}">Modular Sockets</a></li>
                                         <li><a href="{{ route('surface_sockets') }}">Surface Sockets</a></li>
                                     </ul>
                                 </li>
                                 <li><a href="{{ route('surface_switch_socket_combined') }}">Switch Socket
                                         Combined</a></li>
                                 <li class="dropdown">
                                     <a href="#">MCB, RCCB & MCB Boxes</a>
                                     <ul>
                                         <li><a href="{{ route('mcb') }}">MCB</a></li>
                                         <li><a href="{{ route('mcb_devices') }}">MCB, RCCB & Protection Device</a>
                                         </li>
                                         <li><a href="{{ route('mcb_boxes') }}">MCB Boxes & Distribution Boards</a>
                                         </li>
                                     </ul>
                                 </li>
                                 <li class="dropdown">
                                     <a href="#">Modular Ancillaries</a>
                                     <ul>
                                         <li><a href="{{ route('ancillaries_1_module') }}">Modular Ancillaries 1
                                                 Module</a></li>

                                         <li><a href="{{ route('ancillaries_2_module') }}">Modular Ancillaries 2
                                                 Module</a></li>
                                     </ul>
                                 </li>

                                 <li class="dropdown">
                                     <a href="#">Plugs & Extension Cords</a>
                                     <ul>
                                         <li><a href="{{ route('plug_tops') }}">Plug Tops</a></li>
                                         <li><a href="{{ route('multi_plugs') }}">Multi Plugs</a></li>
                                         <li><a href="{{ route('extension_power_strip') }}">Extension Cords & Power
                                                 Strips</a></li>
                                         <li><a href="{{ route('ss_combined_with_box') }}">SS Combined With Box</a>
                                         </li>
                                     </ul>
                                 </li>
                                 <li class="dropdown">
                                     <a href="#">Modular Gang & Junction Box</a>
                                     <ul>
                                         <li><a href="{{ route('modular_gang_box') }}">Modular Gang Box</a></li>
                                         <li><a href="{{ route('modular_junction_boxes') }}">Modular Junction & Surface
                                                 Boxes</a></li>
                                     </ul>
                                 </li>
                                 <li class="dropdown">
                                     <a href="#">Dimmers & Regulators</a>
                                     <ul>
                                         <li><a href="{{ route('dimmers_regulators') }}">Modular Dimmers &
                                                 Regulators</a></li>
                                         <li><a href="{{ route('surface_dimmer_regulator') }}">Surface Dimmer &
                                                 Regulator</a></li>
                                     </ul>
                                 </li>
                                 <li class="dropdown">
                                     <a href="#">Foot & LED Lights</a>
                                     <ul>
                                         <li><a href="{{ route('foot_lights') }}">Foot Lights</a></li>
                                         <li><a href="{{ route('led_lights') }}">LED Lights</a></li>
                                     </ul>
                                 </li>
                                 <li class="dropdown">
                                     <a href="#">Indicator & Holders</a>
                                     <ul>

                                         <li><a href="{{ route('surface_indicator') }}">Surface Indicator</a></li>
                                         <li><a href="{{ route('electrical_holders') }}">Electrical Holders</a></li>
                                     </ul>
                                 </li>



                                 <li><a href="{{ route('switch_socket_plates') }}">Modular Switch Socket Plates</a>
                                 </li>



                                 <li><a href="{{ route('door_bells') }}">Door Bells</a></li>
                                 <li><a href="{{ route('iron_press') }}">Iron Press </a></li>
                                 <li><a href="{{ route('accessories') }}">Accessories</a></li>



                             </ul>
                         </li>

                         <li><a href="{{ route('contact') }}">Contact</a></li>
                     </ul>
                 </nav>
             </div>
             <!-- Main Menu End-->

             <!-- Outer Box -->
             <div class="outer-box">

                 <!-- Btn Box -->
                 <div class="btn-box">
                     <a href="{{ route('contact') }}" class="theme-btn btn-style-one bg-dark"><span
                             class="btn-title">Contact
                             Now</span></a>
                 </div>

                 <!-- Mobile Nav toggler -->
                 <div class="mobile-nav-toggler"><span class="icon lnr-icon-bars"></span></div>
             </div>
         </div>
     </div>

     <!-- Mobile Menu  -->
     <div class="mobile-menu">
         <div class="menu-backdrop"></div>

         <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
         <nav class="menu-box">
             <div class="upper-box">
                 <div class="nav-logo"><a href="{{ route('home') }}"><img src="{{asset('images/logo.png')}}" alt=""
                             title=""></a></div>
                 <div class="close-btn"><i class="icon fa fa-times"></i></div>
             </div>

             <ul class="navigation clearfix">
                 <!--Keep This Empty / Menu will come through Javascript-->
             </ul>
             <ul class="contact-list-one">
                 <li>
                     <i class="icon lnr-icon-phone-handset"></i>
                     <span class="title">Call Now</span>
                     <div class="text"><a href="tel:{{ env('C_MOBILE') }}">{{ env('C_MOBILE') }}</a></div>
                 </li>
                 <li>
                     <i class="icon lnr-icon-envelope1"></i>
                     <span class="title">Send Email</span>
                     <div class="text"><a href="mailto:{{ env('C_EMAIL') }}"><span
                                 class="__cf_email__">{{ env('C_EMAIL') }}</span></a>
                     </div>
                 </li>
                 <li>
                     <i class="icon lnr-icon-map-marker"></i>
                     <span class="title">Address</span>
                     <div class="text">{{ env('C_ADDRESS') }}/div>
                 </li>
             </ul>

             <ul class="social-links">
             


          @if (!empty(env('X')) && env('X') !== '#')
                         <li>
                             <a href="{{ env('X') }}" target="_blank">
                                 <i class="fa fa-x"></i>
                             </a>
                         </li>
                     @endif

                     @if (!empty(env('INSTA')) && env('INSTA') !== '#')
                         <li>
                             <a href="{{ env('INSTA') }}" target="_blank">
                                 <i class="fab fa-instagram"></i>
                             </a>
                         </li>
                     @endif

                     @if (!empty(env('FB')) && env('FB') !== '#')
                         <li>
                             <a href="{{ env('FB') }}" target="_blank">
                                 <i class="fab fa-facebook-f"></i>
                             </a>
                         </li>
                     @endif

                     @if (!empty(env('LINKEDIN')) && env('LINKEDIN') !== '#')
                         <li>
                             <a href="{{ env('LINKEDIN') }}" target="_blank">
                                 <i class="fab fa-linkedin-in"></i>
                             </a>
                         </li>
                     @endif




             </ul>
         </nav>
     </div><!-- End Mobile Menu -->

   
 </header> --}}








 <!--header area start-->
 <div class="off_canvars_overlay">

 </div>


 <header>
     <div class="main_header header_two header_transparent sticky-header">
         <div class="container-fluid">
             <div class="row align-items-center">
                 <div class="col-12">
                     <div class="header2_container">
                         <!--offcanvas menu area start-->
                         <div class="offcanvas_menu offcanvas_two">
                             <div class="canvas_open">
                                 <a href="javascript:void(0)"><i class="ion-navicon-round"></i></a>
                             </div>
                             <div class="offcanvas_menu_wrapper">
                                 <div class="canvas_close">
                                     <a href="javascript:void(0)"><i class="ion-android-close"></i></a>
                                 </div>

                                 <div id="menu" class="text-left ">
                                     <ul class="offcanvas_main_menu">
                                         <li class="menu-item-has-children active">
                                             <a href="#">Home</a>
                                             <ul class="sub-menu">
                                                 <li><a href="index.html">Home 1</a></li>
                                                 <li><a href="index-2.html">Home 2</a></li>
                                                 <li><a href="index-3.html">Home 3</a></li>
                                             </ul>
                                         </li>
                                         <li class="menu-item-has-children">
                                             <a href="#">Shop</a>
                                             <ul class="sub-menu">
                                                 <li class="menu-item-has-children">
                                                     <a href="#">Shop Layouts</a>
                                                     <ul class="sub-menu">
                                                         <li><a href="shop.html">shop</a></li>
                                                         <li><a href="shop-fullwidth.html">Full Width</a></li>
                                                         <li><a href="shop-fullwidth-list.html">Full Width list</a></li>
                                                         <li><a href="shop-right-sidebar.html">Right Sidebar </a></li>
                                                         <li><a href="shop-right-sidebar-list.html"> Right Sidebar
                                                                 list</a></li>
                                                         <li><a href="shop-list.html">List View</a></li>
                                                     </ul>
                                                 </li>
                                                 <li class="menu-item-has-children">
                                                     <a href="#">other Pages</a>
                                                     <ul class="sub-menu">
                                                         <li><a href="cart.html">cart</a></li>
                                                         <li><a href="wishlist.html">Wishlist</a></li>
                                                         <li><a href="checkout.html">Checkout</a></li>
                                                         <li><a href="my-account.html">my account</a></li>
                                                         <li><a href="404.html">Error 404</a></li>
                                                     </ul>
                                                 </li>
                                                 <li class="menu-item-has-children">
                                                     <a href="#">Product Types</a>
                                                     <ul class="sub-menu">
                                                         <li><a href="product-details.html">product details</a></li>
                                                         <li><a href="product-sidebar.html">product sidebar</a></li>
                                                         <li><a href="product-grouped.html">product grouped</a></li>
                                                         <li><a href="variable-product.html">product variable</a></li>
                                                     </ul>
                                                 </li>
                                             </ul>
                                         </li>
                                         <li class="menu-item-has-children">
                                             <a href="#">blog</a>
                                             <ul class="sub-menu">
                                                 <li><a href="blog.html">blog</a></li>
                                                 <li><a href="blog-details.html">blog details</a></li>
                                                 <li><a href="blog-fullwidth.html">blog fullwidth</a></li>
                                                 <li><a href="blog-sidebar.html">blog sidebar</a></li>
                                             </ul>

                                         </li>
                                         <li class="menu-item-has-children">
                                             <a href="#">pages </a>
                                             <ul class="sub-menu">
                                                 <li><a href="about.html">About Us</a></li>
                                                 <li><a href="services.html">services</a></li>
                                                 <li><a href="faq.html">Frequently Questions</a></li>
                                                 <li><a href="contact.html">contact</a></li>
                                                 <li><a href="login.html">login</a></li>
                                                 <li><a href="404.html">Error 404</a></li>
                                             </ul>
                                         </li>
                                         <li class="menu-item-has-children">
                                             <a href="my-account.html">my account</a>
                                         </li>
                                         <li class="menu-item-has-children">
                                             <a href="about.html">about Us</a>
                                         </li>
                                         <li class="menu-item-has-children">
                                             <a href="contact.html"> Contact Us</a>
                                         </li>
                                     </ul>
                                 </div>
                                 <div class="offcanvas_footer">
                                     <span><a href="#"><i class="fa fa-envelope-o"></i>
                                             info@yourdomain.com</a></span>
                                 </div>
                             </div>
                         </div>
                         <!--offcanvas menu area end-->
                         <div class="header2_left">
                             <div class="logo logo2">
                                 <a href="index.html"><img src="assets/img/logo/logo2.png" alt=""></a>
                             </div>
                             <div class="logo logo2_sticky">
                                 <a href="index.html"><img src="assets/img/logo/logo.png" alt=""></a>
                             </div>
                             <!--main menu start-->
                             <div class="main_menu menu_two color_three menu_position">
                                 <nav>
                                     <ul>
                                         <li><a class="active" href="index.html">home<i
                                                     class="fa fa-angle-down"></i></a>
                                             <ul class="sub_menu">
                                                 <li><a href="index.html">Home shop 1</a></li>
                                                 <li><a href="index-2.html">Home shop 2</a></li>
                                                 <li><a href="index-3.html">Home shop 3</a></li>
                                             </ul>
                                         </li>
                                         <li class="mega_items"><a href="shop.html">shop<i
                                                     class="fa fa-angle-down"></i></a>
                                             <div class="mega_menu">
                                                 <ul class="mega_menu_inner">
                                                     <li><a href="#">Shop Layouts</a>
                                                         <ul>
                                                             <li><a href="shop-fullwidth.html">Full Width</a></li>
                                                             <li><a href="shop-fullwidth-list.html">Full Width list</a>
                                                             </li>
                                                             <li><a href="shop-right-sidebar.html">Right Sidebar </a>
                                                             </li>
                                                             <li><a href="shop-right-sidebar-list.html"> Right Sidebar
                                                                     list</a></li>
                                                             <li><a href="shop-list.html">List View</a></li>
                                                         </ul>
                                                     </li>
                                                     <li><a href="#">other Pages</a>
                                                         <ul>
                                                             <li><a href="cart.html">cart</a></li>
                                                             <li><a href="wishlist.html">Wishlist</a></li>
                                                             <li><a href="checkout.html">Checkout</a></li>
                                                             <li><a href="my-account.html">my account</a></li>
                                                             <li><a href="404.html">Error 404</a></li>
                                                         </ul>
                                                     </li>
                                                     <li><a href="#">Product Types</a>
                                                         <ul>
                                                             <li><a href="product-details.html">product details</a>
                                                             </li>
                                                             <li><a href="product-sidebar.html">product sidebar</a>
                                                             </li>
                                                             <li><a href="product-grouped.html">product grouped</a>
                                                             </li>
                                                             <li><a href="variable-product.html">product variable</a>
                                                             </li>

                                                         </ul>
                                                     </li>
                                                 </ul>
                                             </div>
                                         </li>
                                         <li><a href="blog.html">blog<i class="fa fa-angle-down"></i></a>
                                             <ul class="sub_menu pages">
                                                 <li><a href="blog-details.html">blog details</a></li>
                                                 <li><a href="blog-fullwidth.html">blog fullwidth</a></li>
                                                 <li><a href="blog-sidebar.html">blog sidebar</a></li>
                                             </ul>
                                         </li>
                                         <li><a href="contact.html"> Contact Us</a></li>
                                         <li><a href="about.html"> About us</a></li>
                                         <li><a href="#">pages <i class="fa fa-angle-down"></i></a>
                                             <ul class="sub_menu pages">
                                                 <li><a href="about.html">About Us</a></li>
                                                 <li><a href="services.html">services</a></li>
                                                 <li><a href="faq.html">Frequently Questions</a></li>
                                                 <li><a href="contact.html">contact</a></li>
                                                 <li><a href="login.html">login</a></li>
                                                 <li><a href="404.html">Error 404</a></li>
                                             </ul>
                                         </li>
                                     </ul>
                                 </nav>
                             </div>
                             <!--main menu end-->
                         </div>
                         <div class="header_account_area">
                             <div class="header_account_list search_list">
                                 <a href="javascript:void(0)"><span class="pe-7s-search"></span></a>
                                 <div class="dropdown_search">
                                     <form action="#">
                                         <input placeholder="Search entire store here ..." type="text">
                                         <button type="submit"><span class="pe-7s-search"></span></button>
                                     </form>
                                 </div>
                             </div>
                             <div class="header_account_list  mini_cart_wrapper">
                                 <a href="javascript:void(0)"><span class="pe-7s-shopbag"></span>
                                     <span class="item_count">2</span>
                                 </a>

                             </div>
                             <div class="language_currency header_account_list ">
                                 <a href="#"> <span class="pe-7s-user"></span></a>
                                 <ul class="dropdown_currency">
                                     <li><a href="my-account.html">My account</a></li>
                                     <li><a href="#">Order History</a></li>
                                     <li><a href="wishlist.html">Wishlist</a></li>
                                     <li><a href="cart.html">Shipping</a></li>
                                 </ul>
                             </div>
                         </div>

                     </div>
                 </div>
             </div>
         </div>
     </div>
     <!--mini cart-->
     <div class="mini_cart">
         <div class="cart_gallery">
             <div class="cart_close">
                 <div class="cart_text">
                     <h3>cart</h3>
                 </div>
                 <div class="mini_cart_close">
                     <a href="javascript:void(0)"><i class="ion-android-close"></i></a>
                 </div>
             </div>
             <div class="cart_item">
                 <div class="cart_img">
                     <a href="#"><img src="assets/img/s-product/product.jpg" alt=""></a>
                 </div>
                 <div class="cart_info">
                     <a href="#">Juicy Couture Tricot</a>
                     <p>1 x <span> $30.00 </span></p>
                 </div>
                 <div class="cart_remove">
                     <a href="#"><i class="ion-ios-close-outline"></i></a>
                 </div>
             </div>
             <div class="cart_item">
                 <div class="cart_img">
                     <a href="#"><img src="assets/img/s-product/product2.jpg" alt=""></a>
                 </div>
                 <div class="cart_info">
                     <a href="#">Juicy Couture Juicy</a>
                     <p>1 x <span> $29.00 </span></p>
                 </div>
                 <div class="cart_remove">
                     <a href="#"><i class="ion-ios-close-outline"></i></a>
                 </div>
             </div>
         </div>
         <div class="mini_cart_table">
             <div class="cart_table_border">
                 <div class="cart_total">
                     <span>Sub total:</span>
                     <span class="price">$125.00</span>
                 </div>
                 <div class="cart_total mt-10">
                     <span>total:</span>
                     <span class="price">$125.00</span>
                 </div>
             </div>
         </div>
         <div class="mini_cart_footer">
             <div class="cart_button">
                 <a href="cart.html"><i class="fa fa-shopping-cart"></i> View cart</a>
             </div>
             <div class="cart_button">
                 <a href="checkout.html"><i class="fa fa-sign-in"></i> Checkout</a>
             </div>

         </div>
     </div>
     <!--mini cart end-->
 </header>
