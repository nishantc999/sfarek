<!-- Product card partial - include with parameters -->
<?php /* Usage: @include('partials.product_card', ['img'=>'1','title'=>'Title','route_name'=>'route_name','short'=>'Short desc']) */ ?>
<div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-duration="1000">
  <div class="service4-slider-box">
    <div class="img1">
      <img src="{{ asset('assets/img/all-images/product/' . $img . '.jpg') }}" alt="{{ $title }}">
    </div>
    <div class="content-area">
      <div class="icons">
        <img src="{{ asset('assets/img/icons/s3-icons1.svg') }}" alt="">
      </div>
      <div class="space24"></div>
      <a href="{{ route($route_name) }}" class="title">{{ $title }}</a>
      <div class="space12"></div>
      <p>{{ $short }}</p>
      <div class="space24"></div>
      <a href="{{ route($route_name) }}" class="readmore">Learn More <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </div>
</div>