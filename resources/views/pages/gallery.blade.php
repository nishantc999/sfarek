@extends('layouts.app')

@section('content')
    <style>
        .gallery img {
            width: 100%;
            /* height: 250px; */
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
        style="background-image: url({{ asset('assets/img/all-images/bg/bg.jpg') }}); background-position: center; background-repeat: no-repeat; background-size: cover;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-8 col-lg-8">
                    <div class="heading1">
                        <h1>Gallery</h1>
                        <div class="space16"></div>
                        <a href="{{ route('home') }}">Home <i class="fa-solid fa-angle-right"></i> <span>Gallery</span></a>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-4">
                    <div class="inner-images-area">
                        <img src="{{ asset('assets/img/elements/elements1.png') }}" alt="" class="elements1">
                        <div class="img1">
                            <img src="{{ asset('assets/img/all-images/gallery-header.png') }}" alt="">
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
                                src="assets/img/elements/elements5.png" alt=""> <span>Double EE Electro Controls in Frames</span>
                            <img src="assets/img/elements/elements6.png" alt="">
                        </h5>
                        <div class="space16"></div>
                        <h2 class="vl-section-title" data-aos="zoom-in-up" data-aos-duration="1000">Our Gallery</h2>
                    </div>
                </div>
            </div>
            <div class="space44 d-lg-block d-none"></div>
            <div class="space14 d-lg-none d-block"></div>
            <div class="row gallery g-3">
                <!-- 1 -->
<div class="col-12 col-md-4">
    <img src="{{ asset('assets/img/all-images/product/1.jpg') }}" alt="SINGLE SPINDLE SMPS MACHINE" loading="lazy" data-index="1" data-title="SINGLE SPINDLE SMPS MACHINE">
    <div class="gallery-title">SINGLE SPINDLE SMPS MACHINE</div>
</div>

<!-- 2 -->
<div class="col-12 col-md-4">
    <img src="{{ asset('assets/img/all-images/product/2.jpg') }}" alt="DOUBLE SPINDLE WINDING MACHINE" loading="lazy" data-index="2" data-title="DOUBLE SPINDLE WINDING MACHINE">
    <div class="gallery-title">DOUBLE SPINDLE WINDING MACHINE</div>
</div>

<!-- 3 -->
<div class="col-12 col-md-4">
    <img src="{{ asset('assets/img/all-images/product/3.jpg') }}" alt="SMPS COIL WINDING MACHINE" loading="lazy" data-index="3" data-title="SMPS COIL WINDING MACHINE">
    <div class="gallery-title">SMPS COIL WINDING MACHINE</div>
</div>

<!-- 4 -->
<div class="col-12 col-md-4">
    <img src="{{ asset('assets/img/all-images/product/4.jpg') }}" alt="LINEAR COIL WINDING MACHINE" loading="lazy" data-index="4" data-title="LINEAR COIL WINDING MACHINE">
    <div class="gallery-title">LINEAR COIL WINDING MACHINE</div>
</div>

<!-- 5 -->
<div class="col-12 col-md-4">
    <img src="{{ asset('assets/img/all-images/product/5.jpg') }}" alt="COIL & CORE TAPING MACHINE" loading="lazy" data-index="5" data-title="COIL & CORE TAPING MACHINE">
    <div class="gallery-title">COIL & CORE TAPING MACHINE</div>
</div>

<!-- 6 -->
<div class="col-12 col-md-4">
    <img src="{{ asset('assets/img/all-images/product/6.jpg') }}" alt="ANGULAR SOLDERING MACHINE" loading="lazy" data-index="6" data-title="ANGULAR SOLDERING MACHINE">
    <div class="gallery-title">ANGULAR SOLDERING MACHINE</div>
</div>

<!-- 7 -->
<div class="col-12 col-md-4">
    <img src="{{ asset('assets/img/all-images/product/7.jpg') }}" alt="SOLDER POT (EE-201B)" loading="lazy" data-index="7" data-title="SOLDER POT (EE-201B)">
    <div class="gallery-title">SOLDER POT (EE-201B)</div>
</div>

<!-- 8 -->
<div class="col-12 col-md-4">
    <img src="{{ asset('assets/img/all-images/product/8.jpg') }}" alt="SLEEVE CUTTING MACHINE" loading="lazy" data-index="8" data-title="SLEEVE CUTTING MACHINE">
    <div class="gallery-title">SLEEVE CUTTING MACHINE</div>
</div>

<!-- 9 -->
<div class="col-12 col-md-4">
    <img src="{{ asset('assets/img/all-images/product/9.jpg') }}" alt="TRANSFORMER SLEEVE INSERTING MACHINE" loading="lazy" data-index="9" data-title="TRANSFORMER SLEEVE INSERTING MACHINE">
    <div class="gallery-title">TRANSFORMER SLEEVE INSERTING MACHINE</div>
</div>

<!-- 10 -->
<div class="col-12 col-md-4">
    <img src="{{ asset('assets/img/all-images/product/10.jpg') }}" alt="WIRE TENSIONER SUITABLE" loading="lazy" data-index="10" data-title="WIRE TENSIONER SUITABLE">
    <div class="gallery-title">WIRE TENSIONER SUITABLE</div>
</div>

<!-- 11 -->
<div class="col-12 col-md-4">
    <img src="{{ asset('assets/img/all-images/product/11.jpg') }}" alt="WIRE TENSIONER MAGNETIC" loading="lazy" data-index="11" data-title="WIRE TENSIONER MAGNETIC">
    <div class="gallery-title">WIRE TENSIONER MAGNETIC</div>
</div>

<!-- 12 -->
<div class="col-12 col-md-4">
    <img src="{{ asset('assets/img/all-images/product/12.jpg') }}" alt="WINDING MACHINE CONTROLLER (INDIAN)" loading="lazy" data-index="12" data-title="WINDING MACHINE CONTROLLER (INDIAN)">
    <div class="gallery-title">WINDING MACHINE CONTROLLER (INDIAN)</div>
</div>

<!-- 13 -->
<div class="col-12 col-md-4">
    <img src="{{ asset('assets/img/all-images/product/13.jpg') }}" alt="WINDING MACHINE CONTROLLER EE-1958" loading="lazy" data-index="13" data-title="WINDING MACHINE CONTROLLER EE-1958">
    <div class="gallery-title">WINDING MACHINE CONTROLLER EE-1958</div>
</div>

<!-- 14 -->
<div class="col-12 col-md-4">
    <img src="{{ asset('assets/img/all-images/product/14.jpg') }}" alt="INDUCTANCE LCR METER EE-AM1100" loading="lazy" data-index="14" data-title="INDUCTANCE LCR METER EE-AM1100">
    <div class="gallery-title">INDUCTANCE LCR METER EE-AM1100</div>
</div>

<!-- 15 -->
<div class="col-12 col-md-4">
    <img src="{{ asset('assets/img/all-images/product/15.jpg') }}" alt="INDUCTANCE LCR METER EE-AM1200" loading="lazy" data-index="15" data-title="INDUCTANCE LCR METER EE-AM1200">
    <div class="gallery-title">INDUCTANCE LCR METER EE-AM1200</div>
</div>

<!-- 16 -->
<div class="col-12 col-md-4">
    <img src="{{ asset('assets/img/all-images/product/16.jpg') }}" alt="SAFETY / HIPOT TESTER TH9310" loading="lazy" data-index="16" data-title="SAFETY / HIPOT TESTER TH9310">
    <div class="gallery-title">SAFETY / HIPOT TESTER TH9310</div>
</div>

<!-- 17 -->
<div class="col-12 col-md-4">
    <img src="{{ asset('assets/img/all-images/product/17.jpg') }}" alt="DC BIAS CURRENT SOURCE EE-1722" loading="lazy" data-index="17" data-title="DC BIAS CURRENT SOURCE EE-1722">
    <div class="gallery-title">DC BIAS CURRENT SOURCE EE-1722</div>
</div>

<!-- 18 -->
<div class="col-12 col-md-4">
    <img src="{{ asset('assets/img/all-images/product/18.jpg') }}" alt="TRANSFORMER TESTER TH-3261" loading="lazy" data-index="18" data-title="TRANSFORMER TESTER TH-3261">
    <div class="gallery-title">TRANSFORMER TESTER TH-3261</div>
</div>

<!-- 19 -->
<div class="col-12 col-md-4">
    <img src="{{ asset('assets/img/all-images/product/19.jpg') }}" alt="TRANSFORMER TESTER EE-2992" loading="lazy" data-index="19" data-title="TRANSFORMER TESTER EE-2992">
    <div class="gallery-title">TRANSFORMER TESTER EE-2992</div>
</div>

<!-- 20 -->
<div class="col-12 col-md-4">
    <img src="{{ asset('assets/img/all-images/product/20.jpg') }}" alt="FULLY AUTOMATIC WINDING MACHINE" loading="lazy" data-index="20" data-title="FULLY AUTOMATIC WINDING MACHINE">
    <div class="gallery-title">FULLY AUTOMATIC WINDING MACHINE</div>
</div>

<!-- 21 -->
<div class="col-12 col-md-4">
    <img src="{{ asset('assets/img/all-images/product/21.jpg') }}" alt="SMPS MULTIFUNCTION TWO-ARM AUTOMATIC WINDING MACHINE" loading="lazy" data-index="21" data-title="SMPS MULTIFUNCTION TWO-ARM AUTOMATIC WINDING MACHINE">
    <div class="gallery-title">SMPS MULTIFUNCTION TWO-ARM AUTOMATIC WINDING MACHINE</div>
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
                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3"
                        data-bs-dismiss="modal"></button>
                    <img id="modalImage" src="" alt="Large Image">
                    <div id="modalTitle" class="modal-title-text"></div>
                    <button class="btn btn-light position-absolute top-50 start-0 translate-middle-y"
                        id="prevBtn">❮</button>
                    <button class="btn btn-light position-absolute top-50 end-0 translate-middle-y"
                        id="nextBtn">❯</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
