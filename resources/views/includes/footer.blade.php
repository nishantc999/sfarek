 {{-- <footer class="main-footer">
     <!-- <div class="bg-image"  style="background-image: url(./images/pattern/shape-1.png)"></div> -->

     <!--Widgets Section-->
     <div class="widgets-section">
         <div class="auto-container">
             <div class="row">
                 <!--Footer Column-->
                 <div class="footer-column col-lg-3 col-sm-6">
                     <div class="footer-widget about-widget">
                         <h5 class="about-title">About us</h5>
                         <div class="text">SM Switches delivers reliable electrical products designed for safety,
                             durability, and everyday residential and commercial applications.</div>
                         <ul class="social-icon-two">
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
                                         <i class="fab fa-facebook"></i>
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
                 </div>

                 <!--Footer Column-->
                 <div class="footer-column col-lg-3 col-sm-6">
                     <div class="footer-widget">
                         <h5 class="widget-title">Quick Links</h5>
                         <ul class="user-links">
                             <li><a href="{{ route('home') }}">Home</a></li>
                             <li><a href="{{ route('about') }}">About Us</a></li>
                             <li><a href="{{ route('products') }}">Products</a></li>
                             <li><a href="{{ route('contact') }}">Contact Us</a></li>
                             <li><a href="{{ asset('images/SM-Switches-Catalogue.pdf') }}" target="blank">Catalogue</a></li>
                         </ul>
                     </div>
                 </div>
                 <div class="footer-column col-lg-3 col-sm-6">
                     <div class="footer-widget">
                         <h5 class="widget-title">Featured Products</h5>
                         <ul class="user-links">
                             <li><a href="{{ route('modular_switches') }}">Modular Switches</a></li>
                             <li><a href="{{ route('sockets') }}">Modular Sockets</a></li>
                             <li><a href="{{ route('mcb_boxes') }}">MCB Boxes</a></li>
                             <li><a href="{{ route('foot_lights') }}">Foot Lights</a></li>
                             <li><a href="{{ route('led_lights') }}">LED Lights</a></li>
                         </ul>
                     </div>
                 </div>

                 <!--Footer Column-->
                 <div class="footer-column col-lg-3 col-sm-6">
                     <div class="footer-widget contact-widget">
                         <h5 class="widget-title">Contact</h5>
                         <div class="widget-content">
                             <div class="text">{{ env('C_ADDRESS') }}</div>
                             <ul class="contact-info">
                                 <li><i class="fa fa-envelope"></i> <a href="mailto:{{ env('C_EMAIL') }}"><span
                                             class="__cf_email__">{{ env('C_EMAIL') }}</span></a><br /></li>
                                 <li><i class="fa fa-phone-square"></i> <a
                                         href="tel:{{ env('C_MOBILE') }}">{{ env('C_MOBILE') }}</a><br /></li>
                             </ul>
                         </div>
                     </div>
                 </div>

            
             </div>
         </div>
     </div>

     <!--Footer Bottom-->
     <div class="footer-bottom">
         <div class="auto-container">
             <div class="inner-container">
                 <div class="copyright-text">© {{ date('Y') }} SM Switches. All Rights Reserved. Developed by <a
                         href="https://indiamarketingsolution.com/" target="blank">India Marketing Solution</a>
                 </div>
             </div>
         </div>
     </div>
 </footer> --}}



 <!--footer area start-->
 <footer class="footer_widgets">
     <div class="container">
         <div class="footer_top">
             <div class="row">
                 <div class="col-12">
                     <div class="newsletter_area">
                         <div class="section_title">
                             <h2>Keep Connected</h2>
                         </div>
                         <div class="newsletter_desc">
                             <p>Get updates by subscribe our weekly newsletter</p>
                         </div>
                         <div class="subscribe_form">
                             <form id="mc-form" class="mc-form footer-newsletter">
                                 <input id="mc-email" type="email" autocomplete="off"
                                     placeholder="Your email address" />
                                 <button id="mc-submit">Subscribe</button>
                             </form>
                             <!-- mailchimp-alerts Start -->
                             <div class="mailchimp-alerts text-centre">
                                 <div class="mailchimp-submitting"></div><!-- mailchimp-submitting end -->
                                 <div class="mailchimp-success"></div><!-- mailchimp-success end -->
                                 <div class="mailchimp-error"></div><!-- mailchimp-error end -->
                             </div><!-- mailchimp-alerts end -->
                         </div>
                     </div>
                 </div>
             </div>
         </div>
         <div class="footer_middle">
             <div class="row">
                 <div class="col-12">
                     <div class="footer_social">
                         <ul>
                             <li><a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                             <li><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                             <li><a href="#"><i class="fa fa-youtube-play" aria-hidden="true"></i></a></li>
                             <li><a href="#"><i class="fa fa-google" aria-hidden="true"></i></a></li>
                             <li><a href="#"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
                         </ul>
                     </div>
                 </div>
             </div>
         </div>
         <div class="footer_bottom">
             <div class="row align-items-center">
                 <div class="col-lg-6 col-md-7">
                     <div class="footer_bottom_left">
                         <div class="footer_logo">
                             <a href="index.html"><img src="assets/img/logo/logo2.png" alt=""></a>
                         </div>
                         <div class="copyright_area">
                             <p>Copyright © 2021 <a href="index.html">Braga</a>. <a href="https://hasthemes.com/"
                                     target="_blank">All rights reserved.</a></p>
                         </div>
                     </div>
                 </div>
                 <div class="col-lg-6 col-md-5">
                     <div class="footer_paypal text-right">
                         <a href="#"><img src="assets/img/icon/payment.png" alt=""></a>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </footer>
 <!--footer area end-->

 <!-- modal area start-->
 <div class="modal fade" id="modal_box" tabindex="-1" role="dialog" aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered" role="document">
         <div class="modal-content">
             <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                 <span aria-hidden="true"><i class="ion-android-close"></i></span>
             </button>
             <div class="modal_body">
                 <div class="container">
                     <div class="row">
                         <div class="col-lg-5 col-md-5 col-sm-12">
                             <div class="modal_tab">
                                 <div class="tab-content product-details-large">
                                     <div class="tab-pane fade show active" id="tab1" role="tabpanel">
                                         <div class="modal_tab_img">
                                             <a href="#"><img src="assets/img/product/productbig1.jpg"
                                                     alt=""></a>
                                         </div>
                                     </div>
                                     <div class="tab-pane fade" id="tab2" role="tabpanel">
                                         <div class="modal_tab_img">
                                             <a href="#"><img src="assets/img/product/productbig2.jpg"
                                                     alt=""></a>
                                         </div>
                                     </div>
                                     <div class="tab-pane fade" id="tab3" role="tabpanel">
                                         <div class="modal_tab_img">
                                             <a href="#"><img src="assets/img/product/productbig3.jpg"
                                                     alt=""></a>
                                         </div>
                                     </div>
                                     <div class="tab-pane fade" id="tab4" role="tabpanel">
                                         <div class="modal_tab_img">
                                             <a href="#"><img src="assets/img/product/productbig4.jpg"
                                                     alt=""></a>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="modal_tab_button">
                                     <ul class="nav product_navactive owl-carousel" role="tablist">
                                         <li>
                                             <a class="nav-link active" data-bs-toggle="tab" href="#tab1"
                                                 role="tab" aria-controls="tab1" aria-selected="false"><img
                                                     src="assets/img/product/product3.jpg" alt=""></a>
                                         </li>
                                         <li>
                                             <a class="nav-link" data-bs-toggle="tab" href="#tab2" role="tab"
                                                 aria-controls="tab2" aria-selected="false"><img
                                                     src="assets/img/product/product8.jpg" alt=""></a>
                                         </li>
                                         <li>
                                             <a class="nav-link button_three" data-bs-toggle="tab" href="#tab3"
                                                 role="tab" aria-controls="tab3" aria-selected="false"><img
                                                     src="assets/img/product/product1.jpg" alt=""></a>
                                         </li>
                                         <li>
                                             <a class="nav-link" data-bs-toggle="tab" href="#tab4" role="tab"
                                                 aria-controls="tab4" aria-selected="false"><img
                                                     src="assets/img/product/product6.jpg" alt=""></a>
                                         </li>

                                     </ul>
                                 </div>
                             </div>
                         </div>
                         <div class="col-lg-7 col-md-7 col-sm-12">
                             <div class="modal_right">
                                 <div class="modal_title mb-10">
                                     <h2>Donec Ac Tempus</h2>
                                 </div>
                                 <div class="modal_price mb-10">
                                     <span class="new_price">$64.99</span>
                                     <span class="old_price">$78.99</span>
                                 </div>
                                 <div class="modal_description mb-15">
                                     <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Mollitia iste laborum
                                         ad impedit pariatur esse optio tempora sint ullam autem deleniti nam in quos
                                         qui nemo ipsum numquam, reiciendis maiores quidem aperiam, rerum vel recusandae
                                     </p>
                                 </div>
                                 <div class="variants_selects">
                                     <div class="variants_size">
                                         <h2>size</h2>
                                         <select class="select_option">
                                             <option selected value="1">s</option>
                                             <option value="1">m</option>
                                             <option value="1">l</option>
                                             <option value="1">xl</option>
                                             <option value="1">xxl</option>
                                         </select>
                                     </div>
                                     <div class="variants_color">
                                         <h2>color</h2>
                                         <select class="select_option">
                                             <option selected value="1">purple</option>
                                             <option value="1">violet</option>
                                             <option value="1">black</option>
                                             <option value="1">pink</option>
                                             <option value="1">orange</option>
                                         </select>
                                     </div>
                                     <div class="modal_add_to_cart">
                                         <form action="#">
                                             <input min="1" max="100" step="2" value="1"
                                                 type="number">
                                             <button type="submit">add to cart</button>
                                         </form>
                                     </div>
                                 </div>
                                 <div class="modal_social">
                                     <h2>Share this product</h2>
                                     <ul>
                                         <li class="facebook"><a href="#"><i class="fa fa-facebook"></i></a>
                                         </li>
                                         <li class="twitter"><a href="#"><i class="fa fa-twitter"></i></a></li>
                                         <li class="pinterest"><a href="#"><i class="fa fa-pinterest"></i></a>
                                         </li>
                                         <li class="google-plus"><a href="#"><i
                                                     class="fa fa-google-plus"></i></a></li>
                                         <li class="linkedin"><a href="#"><i class="fa fa-linkedin"></i></a>
                                         </li>
                                     </ul>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </div>
 <!-- modal area end-->
