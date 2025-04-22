<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>About - SMAN 2 Balige </title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="assets/img/favicon.png" rel="icon">
    <link href="{{ URL::asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="{{ URL::asset('https://fonts.googleapis.com') }}" rel="preconnect">
    <link href="{{ URL::asset('https://fonts.gstatic.com') }}" rel="preconnect" crossorigin>
    <link
        href="{{ URL::asset('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800&display=swap') }}"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ URL::asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="{{ URL::asset('assets/css/main.css') }}" rel="stylesheet">

    <style>
        /* Menambahkan aturan CSS agar gambar di dalam galeri tampil rapi */
        .testimonial-wrap {
            overflow: hidden;
            /* Menghindari gambar melebihi batas */
            height: 100%;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .testimonial-img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            object-fit: cover;
            max-height: 200px;
            /* Membatasi tinggi gambar */
        }

        .testimonial-item h3 {
            font-size: 18px;
            margin-top: 15px;
        }

        .testimonial-item p {
            font-size: 14px;
            color: #666;
        }

        @media (max-width: 991px) {
            .testimonial-wrap {
                padding: 10px;
            }
        }
    </style>

</head>

<body class="about-page">

    <header id="header" class="header d-flex align-items-center fixed-top">
        <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

            @include('layouts.navbar')

        </div>
    </header>
    <main class="main">

        <!-- Page Title -->
        <div class="page-title dark-background"
            style="background-image: url(assets/img/hero-carousel/hero-carousel-6.jpg);">
            <div class="container position-relative">
                <h1>Galery</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ url('/home') }}">Home</a></li>
                        <li class="current">Galery</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- Galery Section -->
        <section id="galery" class="galery section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row">
                    @foreach ($galeries as $galery)
                        <div class="col-lg-3">
                            <div class="testimonial-wrap">
                                <div class="testimonial-item">
                                    <img src="{{ asset('storage/' . $galery->image) }}" class="testimonial-img"
                                        alt="Image">
                                    <h3>{{ $galery->title }}</h3>
                                    <p>{{ $galery->description }}</p>
                                </div>
                            </div>
                        </div><!-- End col-lg-3 -->
                    @endforeach
                </div>
            </div>
        </section><!-- /Galery Section -->

    </main>

    @include('layouts.footer')

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="{{ URL::asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL::asset('assets/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ URL::asset('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ URL::asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ URL::asset('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ URL::asset('assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
    <script src="{{ URL::asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ URL::asset('assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>

    <!-- Main JS File -->
    <script src="{{ URL::asset('assets/js/main.js') }}"></script>

</body>

</html>
