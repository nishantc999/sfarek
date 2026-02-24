 {{-- <div class="cta1-section-area sp4" id="subscribe-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <div class="cta-header heading2">
                        <h2 class="tg-element-title">Want to Stay Updated on the Latest in Safe & Reliable Cables?</h2>
                        <p>Subscribe to get the latest updates on our premium cables, special offers, and expert tips for safe and reliable electrical solutions. </p>
                     


                 <div id="subscribe-message"></div>
                <form id="subscribeForm">
                   
                        @csrf
                        <input type="email" name="email" id="subscribeEmail" placeholder="Email Address" value="{{ old('email') }}">
                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                        <button type="submit" class="header-btn1">Subscribe Now <i class="fa-solid fa-arrow-right"></i></button>
                    </form>
                    </div>
                </div>
                <div class="col-lg-1"></div>
                <div class="col-lg-5">
                    <div class="cta-images">
                        <div class="img1">
                            <img src="{{asset('assets/img/all-images/subscribe.png')}}" alt="" loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}






    <div class="cta1-aection-area" id="subscribe-section">
  <div class="container">
    <div class="row">
      <div class="col-xl-12">
        <div class="cta-bg-area">
          <img src="{{ asset('assets/img/elements/elements4.png')}}" alt="" class="elements4">
          <div class="row align-items-center">
            <div class="col-xl-6">
              <div class="cta-heading">
                <h2 data-aos="zoom-in" data-aos-duration="800">Never Miss Any Update on Our Latest Innovations</h2>
                <div class="space16"></div>
                <p data-aos="zoom-in" data-aos-duration="900">Stay updated with the latest machine innovations, product launches, industry insights, and technical updates from Double EE Electro Controls.</p>
                <div class="space32"></div>
                <div class="form-area" data-aos="zoom-in" data-aos-duration="1100">


         <div id="subscribe-message"></div>
                          <form id="subscribeForm">
                 
                        @csrf
                        <input type="email" name="email" id="subscribeEmail" placeholder="Email Address" value="{{ old('email') }}">
                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                
                    {{-- <input type="text" placeholder="Your Email Address"> --}}
                    <button class="vl-btn1" type="submit">Subscribe <i class="fa-solid fa-arrow-right"></i></button>
                  </form>
                </div>
              </div>
            </div>
            <div class="col-xl-1"></div>
              <div class="col-xl-5" data-aos="zoom-in" data-aos-duration="1000">
              <div class="cta-images-area text-end">
                <img src="{{asset('assets/img/all-images/cta/cta-img1.png')}}" alt="">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>