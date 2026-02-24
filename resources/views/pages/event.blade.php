@extends('layouts.app')

@section('content')

  <style>
    .gallery img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      cursor: pointer;
      border-radius: 8px;
    }
    .gallery-title {
      text-align: center;
      font-size: 1.7rem;
      margin-top: 8px;
      font-weight: 700;
    }
    .modal-body {
      text-align: center;
      background: #000;
      color: #fff;
      position: relative;
    }
    .modal-body img {
      max-width: 100%;
      max-height: 70vh;
    }
    .modal-title-text {
      margin-top: 10px;
      font-size: 1.1rem;
    }
       .gallery .col-md-4 {
       box-shadow: 0 0px 10px rgba(0, 0, 0, 0.05);
    }
  </style>


  <div class="all-inner-header-area"
        style="background-image: url({{asset('assets/img/all-images/bg/bg.jpg')}}); background-position: center; background-repeat: no-repeat; background-size: cover;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-8 col-lg-8">
                    <div class="heading1">
                        <h1>Events</h1>
                        <div class="space16"></div>
                        <a href="{{route('home')}}">Home <i class="fa-solid fa-angle-right"></i> <span>Events</span></a>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-4">
                    <div class="inner-images-area">
                        <img src="{{asset('assets/img/elements/elements1.png')}}" alt="" class="elements1">
                        <div class="img1">
                            <img src="{{asset('assets/img/all-images/gallery-header.png')}}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--===== HERO AREA ENDS =======-->

    <!--===== FAQ AREA STARTS =======-->
    <div class="faq1-section-area faq-inner sp8">
        <div class="container">
             <div class="row">
                <div class="col-xl-6 m-auto">
                    <div class="heading1 text-center space-margin60">
                        <h5 class="vl-section-subtitle" data-aos="zoom-in-up" data-aos-duration="900"><img
                                src="assets/img/elements/elements5.png" alt=""> <span>Moments That Define Our Journey</span>
                            <img src="assets/img/elements/elements6.png" alt=""></h5>
                        <div class="space16"></div>
                        <h2 class="vl-section-title" data-aos="zoom-in-up" data-aos-duration="1000">Event Gallery</h2>
                    </div>
                </div>
            </div>
            <div class="space44 d-lg-block d-none"></div>
            <div class="space14 d-lg-none d-block"></div>
              <div class="row gallery g-3">
    <div class="col-12 col-md-4">
  <img src="{{asset('assets/img/all-images/housewire.png')}}" alt="Multistrand House Wire" data-index="8" loading="lazy" data-title="Multistrand House Wire">
  <div class="gallery-title">Multistrand House Wire</div>
</div>

<div class="col-12 col-md-4">
  <img src="{{asset('assets/img/all-images/multi-core-round.png')}}" alt="Multicore Flexible Round Cables" data-index="0" loading="lazy" data-title="Multicore Flexible Round Cables">
  <div class="gallery-title">Multicore Flexible Round Cables</div>
</div>

<div class="col-12 col-md-4">
  <img src="{{asset('assets/img/all-images/cable.png')}}" alt="Submersible Flat Cables" data-index="1" loading="lazy" data-title="Submersible Flat Cables">
  <div class="gallery-title">Submersible Flat Cables</div>
</div>

<div class="col-12 col-md-4">
  <img src="{{asset('assets/img/all-images/solar-cable.png')}}" alt="Solar Cables" data-index="2" loading="lazy" data-title="Solar Cables">
  <div class="gallery-title">Solar Cables</div>
</div>

<div class="col-12 col-md-4">
  <img src="{{asset('assets/img/all-images/twisted-flexible.png')}}" alt="Twisted Flexible Cables" data-index="3" loading="lazy" data-title="Twisted Flexible Cables">
  <div class="gallery-title">Twisted Flexible Cables</div>
</div>

<div class="col-12 col-md-4">
  <img src="{{asset('assets/img/all-images/speaker-cable.png')}}" alt="Speaker Cables" data-index="4" loading="lazy" data-title="Speaker Cables">
  <div class="gallery-title">Speaker Cables</div>
</div>

<div class="col-12 col-md-4">
  <img src="{{asset('assets/img/all-images/aluminium-twin-flat-cable.png')}}" alt="Aluminium Twin Flat Cables" data-index="5" loading="lazy" data-title="Aluminium Twin Flat Cables">
  <div class="gallery-title">Aluminium Twin Flat Cables</div>
</div>

<div class="col-12 col-md-4">
  <img src="{{asset('assets/img/all-images/vir_cable.png')}}" alt="VIR Copper Cables" data-index="6" loading="lazy" data-title="VIR Copper Cables">
  <div class="gallery-title">VIR Copper Cables</div>
</div>

<div class="col-12 col-md-4">
  <img src="{{asset('assets/img/all-images/aluminium-multicore-cable.png')}}" alt="Aluminium Multicore Round Cables" data-index="7" loading="lazy" data-title="Aluminium Multicore Round Cables">
  <div class="gallery-title">Aluminium Multicore Round Cables</div>
</div>


  </div>
        </div>
    </div>
    <!--===== FAQ AREA ENDS =======-->

    <!--===== FAQ AREA STARTS =======-->
   



<div class="container py-5">


</div>

<!-- Modal -->
<div class="modal fade" id="galleryModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content bg-dark">
      <div class="modal-body">
        <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
        <img id="modalImage" src="" alt="Large Image">
        <div id="modalTitle" class="modal-title-text"></div>
        <button class="btn btn-light position-absolute top-50 start-0 translate-middle-y" id="prevBtn">❮</button>
        <button class="btn btn-light position-absolute top-50 end-0 translate-middle-y" id="nextBtn">❯</button>
      </div>
    </div>
  </div>
</div>

{{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> --}}
<script>
document.addEventListener("DOMContentLoaded", function() {
  const images = document.querySelectorAll(".gallery img");
  const modalImage = document.getElementById("modalImage");
  const modalTitle = document.getElementById("modalTitle");
  const galleryModal = new bootstrap.Modal(document.getElementById("galleryModal"));
  let currentIndex = 0;

  function showImage(index) {
    currentIndex = index;
    modalImage.src = images[index].src.replace("/600/400", "/1200/800"); // large version
    modalTitle.textContent = images[index].dataset.title;
    galleryModal.show();
  }

  images.forEach((img, index) => {
    img.addEventListener("click", () => showImage(index));
  });

  document.getElementById("prevBtn").addEventListener("click", () => {
    currentIndex = (currentIndex - 1 + images.length) % images.length;
    showImage(currentIndex);
  });

  document.getElementById("nextBtn").addEventListener("click", () => {
    currentIndex = (currentIndex + 1) % images.length;
    showImage(currentIndex);
  });
});
</script>


    <!--===== CTA AREA STARTS =======-->
    @include('pages.partial.subscribe')
@endsection
