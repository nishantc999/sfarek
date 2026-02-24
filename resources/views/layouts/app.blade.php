<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    {{-- <meta name="viewport" content="width=device-width, initial-scale=1"> --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @hasSection('meta')
        @yield('meta')
    @else
        <title>{{ config('app.name', 'Laravel') }}</title>
    @endif

    <!-- Fonts -->



    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" /> --}}
    <!--=====  JS SCRIPT LINK =======-->


    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.ico') }}">

    <!-- CSS
    ========================= -->
    <!--bootstrap min css-->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <!--owl carousel min css-->
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}">
    <!--slick min css-->
    <link rel="stylesheet" href="{{ asset('assets/css/slick.css') }}">
    <!--magnific popup min css-->
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
    <!--font awesome css-->
    <link rel="stylesheet" href="{{ asset('assets/css/font.awesome.css') }}">
    <!--ionicons css-->
    <link rel="stylesheet" href="{{ asset('assets/css/ionicons.min.css') }}">
    <!--7 stroke icons css-->
    <link rel="stylesheet" href="{{ asset('assets/css/pe-icon-7-stroke.css') }}">
    <!--animate css-->
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <!--jquery ui min css-->
    <link rel="stylesheet" href="{{ asset('assets/css/jquery-ui.min.css') }}">
    <!--plugins css-->
    <link rel="stylesheet" href="{{ asset('assets/css/plugins.css') }}">

    <!-- Main Style CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <!--modernizr min js here-->
    <script src="{{ asset('assets/js/vendor/modernizr-3.7.1.min.js') }}"></script>
    <!-- Responsive -->


</head>

<body>





    @include('includes.header')
    @yield('content')


    @include('includes.footer')



    <script src="{{ asset('assets/js/vendor/jquery-3.4.1.min.js') }}"></script>
    <!--popper min js-->
    <script src="{{ asset('assets/js/popper.js') }}"></script>
    <!--bootstrap min js-->
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <!--owl carousel min js-->
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
    <!--slick min js-->
    <script src="{{ asset('assets/js/slick.min.js') }}"></script>
    <!--magnific popup min js-->
    <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <!--jquery countdown min js-->
    <script src="{{ asset('assets/js/jquery.countdown.js') }}"></script>
    <!--jquery ui min js-->
    <script src="{{ asset('assets/js/jquery.ui.js') }}"></script>
    <!--jquery elevatezoom min js-->
    <script src="{{ asset('assets/js/jquery.elevatezoom.js') }}"></script>
    <!--isotope packaged min js-->
    <script src="{{ asset('assets/js/isotope.pkgd.min.js') }}"></script>
    <!-- Plugins JS -->
    <script src="{{ asset('assets/js/plugins.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('assets/js/main.js') }}"></script>


    <script>
        $(function() {
            $("#subscribeForm").on("submit", function(e) {
                e.preventDefault();

                let email = $("#subscribeEmail").val();
                let token = $("input[name=_token]").val();

                $.ajax({
                    url: "{{ route('subscribe.submit') }}",
                    type: "POST",
                    data: {
                        email: email,
                        _token: token
                    },
                    success: function(response) {
                        if (response.success) {
                            $("#subscribe-message").html(
                                '<div class="alert alert-success">' + response.message +
                                '</div>'
                            );
                            $("#subscribeForm")[0].reset(); // clear form
                        }
                    },
                    error: function(xhr) {
                        let errors = xhr.responseJSON.errors;
                        if (errors && errors.email) {
                            $("#subscribe-message").html(
                                '<div class="alert alert-danger">' + errors.email[0] +
                                '</div>'
                            );
                        }
                    }
                });
            });
        });
    </script>

    {{-- <script>
$(document).ready(function(){
    $('#submit-btn').click(function(e){
        e.preventDefault();

        // Clear previous errors
        $('.error-msg').text('');
        $('#contact-form-messages').html('');

        let name = $('#name').val().trim();
        let phone = $('#phone').val().trim();
        let subject = $('#subject').val().trim();
        let message = $('#message').val().trim();
        let email = $('#email').val().trim();

        let hasError = false;

        // Client-side validation
        if(name === '') { $('#error-name').text('Name is required'); hasError = true; }
        if(phone === '') { $('#error-phone').text('Phone is required'); hasError = true; }
        else {
            let phoneRegex = /^[0-9]{10}$/; // 10 digit number
            if(!phoneRegex.test(phone)) { $('#error-phone').text('Invalid phone number'); hasError = true; }
        }
        if(subject === '') { $('#error-subject').text('Subject is required'); hasError = true; }
        if(message === '') { $('#error-message').text('Message is required'); hasError = true; }
      // Email validation
        if(email === '') {
            $('#error-email').text('Email is required');
            hasError = true;
        } else {
            // basic email regex
            let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if(!emailRegex.test(email)) {
                $('#error-email').text('Invalid email address');
                hasError = true;
            }
        }
        if(hasError) return;

        // AJAX request
        $.ajax({
            url: '/contact/submit', // Laravel route
            method: 'POST',
            data: {
                name: name,
                phone: phone,
                subject: subject,
                message: message,
                email: email,
                _token: '{{ csrf_token() }}'
            },
            beforeSend: function() {
                $('#submit-btn').attr('disabled', true).text('Sending...');
            },
            success: function(res){
                $('#submit-btn').attr('disabled', false).text('Send Now');
               
                if(res.status === 'success'){
                    $('#contact-form')[0].reset();
                    $('#contact-form-messages').html('<div class="alert alert-success">'+res.message+'</div>');
                } else if(res.status === 'error'){
                    $('#contact-form-messages').html('<div class="alert alert-danger">'+res.message+'</div>');
                }
            },
            error: function(xhr){
                $('#submit-btn').attr('disabled', false).text('Send Now');
                if(xhr.status === 422){
                    let errors = xhr.responseJSON.errors;
                    if(errors.name) $('#error-name').text(errors.name[0]);
                    if(errors.phone) $('#error-phone').text(errors.phone[0]);
                    if(errors.subject) $('#error-subject').text(errors.subject[0]);
                    if(errors.message) $('#error-message').text(errors.message[0]);
                          if(errors.email) $('#error-email').text(errors.email[0]);  
                } else {
                    $('#contact-form-messages').html('<div class="alert alert-danger">Something went wrong. Please try again.</div>');
                }
            }
        });
    });
});
</script> --}}


    <script>
        $(document).ready(function() {

            const form = $("#contact-form"); // ← form id se form mil gaya

            form.on("submit", function(e) {
                e.preventDefault();

                // Clear old errors
                form.find(".invalid-feedback").remove();
                form.find(".is-invalid").removeClass("is-invalid");
                $("#form-success").remove();

                // Get fields by NAME (exact tumhare hisaab se)
                let name = form.find("[name='name']").val().trim();
                let email = form.find("[name='email']").val().trim();
                let phone = form.find("[name='phone']").val().trim();
                let subject = form.find("[name='subject']").val().trim();
                let message = form.find("[name='message']").val().trim();

                let hasError = false;

                // ---- FRONTEND VALIDATION ----
                if (name === "") {
                    showErr("name", "Name is required");
                    hasError = true;
                }

                if (email === "") {
                    showErr("email", "Email is required");
                    hasError = true;
                } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    showErr("email", "Invalid email address");
                    hasError = true;
                }

                if (phone === "") {
                    showErr("phone", "Phone is required");
                    hasError = true;
                } else if (!/^[0-9]{10}$/.test(phone)) {
                    showErr("phone", "Phone must be 10 digits");
                    hasError = true;
                }

                if (subject === "") {
                    showErr("subject", "Subject is required");
                    hasError = true;
                }

                if (message === "") {
                    showErr("message", "Message is required");
                    hasError = true;
                }

                if (hasError) return;

                // ---- AJAX SUBMIT ----
                $.ajax({
                    url: "/contact/submit",
                    type: "POST",
                    data: {
                        name: name,
                        email: email,
                        phone: phone,
                        subject: subject,
                        message: message,
                        _token: "{{ csrf_token() }}" // ← tumhara token EXACT isi tarah
                    },

                    beforeSend: function() {
                        form.find("button[type='submit']").prop("disabled", true).text(
                            "Sending...");
                    },

                    success: function(res) {

                        form.append(
                            `<div id="form-success" class="alert alert-success mt-3">${res.message}</div>`
                        );

                        form[0].reset();
                    },

                    error: function(xhr) {

                        form.append(
                            `<div id="form-success" class="alert alert-danger mt-3">Server error. Try again.</div>`
                        );
                    },

                    complete: function() {
                        form.find("button[type='submit']").prop("disabled", false).text(
                            "Send Message");
                    }
                });
            });


            // ----- error function (input ke niche bootstrap error) -----
            function showErr(fieldName, msg) {
                let field = form.find("[name='" + fieldName + "']");
                field.addClass("is-invalid");
                field.after(`<div class="invalid-feedback d-block">${msg}</div>`);
            }

        });
    </script>
</body>

</html>
