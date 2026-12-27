<!DOCTYPE html>
<html lang="id">

<head>
    <title>Scentiva - Temukan Aroma Khas Dirimu</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/vendor.css">
    <link rel="stylesheet" href="style.css">

    <!-- Google Fonts mengikuti template -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@200;300;400;500;600;700&family=Jost:wght@200;300;400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --ivory: #F3EEE7;
            --beige: #E5D6C5;
            --taupe: #A58A70;
            --brown: #6B5140;
            --dark: #3D352E;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background-color: var(--ivory);
            color: var(--dark);
        }

        a {
            color: var(--brown);
            text-decoration: none;
        }

        a:hover {
            color: var(--taupe);
        }

        /* Navbar mengikuti template */
        .site-header {
            background-color: var(--ivory) !important;
            box-shadow: 0 2px 12px rgba(61, 53, 46, 0.06);
        }

        .site-header .navbar-brand {
            color: var(--dark) !important;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .site-header .nav-link {
            color: var(--dark) !important;
            font-size: 16px;
            transition: 0.3s;
        }

        .site-header .nav-link:hover,
        .site-header .nav-link.active {
            color: var(--taupe) !important;
        }

        /* Hero Section */
        .hero {
            padding: 155px 0 90px;
            background-color: var(--beige);
        }

        .hero h1 {
            font-size: clamp(42px, 6vw, 72px);
            line-height: 1.15;
            letter-spacing: 2px;
            color: var(--dark);
        }

        .hero p {
            font-size: 18px;
            line-height: 1.8;
            color: #625449;
        }

        .hero-image {
            width: 100%;
            max-height: 510px;
            object-fit: contain;
        }

        .btn-scentiva {
            background-color: var(--dark);
            color: white;
            border: 1px solid var(--dark);
            padding: 13px 30px;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .btn-scentiva:hover {
            background-color: var(--brown);
            color: white;
            border-color: var(--brown);
        }

        .section-label {
            color: var(--taupe);
            letter-spacing: 3px;
            font-size: 13px;
            font-weight: 600;
        }

        /* About Section */
        .about-section {
            padding: 100px 0;
        }

        .about-section h2,
        .overview-section h2,
        .explore-section h2 {
            font-size: clamp(32px, 4vw, 48px);
            line-height: 1.3;
            color: var(--dark);
        }

        .about-section p,
        .overview-section p,
        .explore-section p {
            color: #76685D;
            font-size: 17px;
            line-height: 1.9;
        }

        /* Overview Section */
        .overview-section {
            padding: 90px 0;
            background-color: #EAE2D8;
        }

        .feature-item {
            padding: 20px 12px;
        }

        .feature-item h5 {
            font-size: 19px;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .feature-item p {
            font-size: 15px;
            line-height: 1.7;
        }

        .feature-number {
            color: var(--taupe);
            font-size: 14px;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .overview-image {
            width: 100%;
            max-height: 480px;
            object-fit: contain;
        }

        /* Explore Section */
        .explore-section {
            padding: 100px 0;
            background-color: var(--ivory);
        }

        /* Footer */
        footer {
            background-color: var(--dark);
            color: var(--ivory);
            padding: 28px 0;
            text-align: center;
        }

        footer p {
            margin: 0;
            font-size: 14px;
            letter-spacing: 1px;
        }

        @media (max-width: 991px) {
            .hero {
                padding-top: 120px;
                text-align: center;
            }

            .hero-image {
                margin-top: 35px;
            }

            .site-header .navbar-nav {
                gap: 20px !important;
            }
        }
    </style>
</head>

<body class="bg-body">

    <!-- Navbar -->
    <header id="header" class="site-header text-black bg-primary fixed-top">
        <nav id="header-nav" class="navbar navbar-expand-lg">
            <div class="container-fluid">

                <a class="navbar-brand" href="index.php">
                    <span class="fs-3 fw-bold">SCENTIVA</span>
                </a>

                <button class="navbar-toggler d-flex d-lg-none order-3 p-2 border-0 shadow-none"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#bdNavbar"
                    aria-controls="bdNavbar">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="offcanvas offcanvas-end" tabindex="-1" id="bdNavbar">

                    <div class="offcanvas-header px-4 pb-0">
                        <a class="navbar-brand" href="index.php">
                            <span class="fs-3 fw-bold">SCENTIVA</span>
                        </a>

                        <button type="button" class="btn-close"
                            data-bs-dismiss="offcanvas"
                            aria-label="Close"></button>
                    </div>

                    <div class="offcanvas-body">
                        <ul class="navbar-nav justify-content-end flex-grow-1 gap-5 pe-3">

                            <li class="nav-item">
                                <a class="nav-link p-0 active" href="index.php">Home</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link p-0" href="products.php">Products</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link p-0" href="recommendation.php">Recommendation</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link p-0" href="order.php">Order</a>
                            </li>

                        </ul>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-lg-6">
                    <p class="section-label text-uppercase">
                        Temukan Aroma Khas Dirimu
                    </p>

                    <h1 class="text-uppercase mt-3 mb-4">
                        Temukan Aroma yang Mencerminkan Dirimu
                    </h1>

                    <p class="mb-4">
                        Sebuah wewangian bukan sekadar aroma.
                        Wewangian merupakan cerminan kepribadian,
                        kenangan, dan kisah unik dalam hidupmu.
                        Temukan aroma yang benar-benar menggambarkan
                        dirimu bersama Scentiva.
                    </p>

                </div>

                <div class="col-lg-6 text-center">
                    <img src="images/banner-image1.jpg"
                        alt="Koleksi Parfum Scentiva"
                        class="hero-image">
                </div>

            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <div class="row justify-content-center text-center">

                <div class="col-lg-9">
                    <p class="section-label text-uppercase">
                        Tentang Scentiva
                    </p>

                    <h2 class="text-uppercase mt-3 mb-4">
                        Setiap Aroma Memiliki Cerita
                    </h2>

                    <p>
                        Scentiva merupakan tempat pilihan parfum yang
                        diciptakan untuk siapa saja yang ingin
                        mengekspresikan diri melalui wewangian.
                        Kami percaya bahwa setiap individu memiliki
                        karakter yang unik, dan parfum yang tepat dapat
                        menjadi bagian dari identitas diri.
                    </p>

                    <p>
                        Mulai dari aroma segar dan bunga hingga
                        keharuman hangat dan manis, Scentiva menawarkan
                        beragam pilihan parfum untuk menemani setiap
                        suasana hati, momen, dan kesempatan.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- Why Choose Scentiva -->
    <section class="overview-section">
        <div class="container">

            <div class="text-center mb-5">
                <p class="section-label text-uppercase">
                    Pengalaman Scentiva
                </p>

                <h2 class="text-uppercase mt-3">
                    Mengapa Memilih Scentiva?
                </h2>
            </div>

            <div class="row align-items-center g-4">

                <div class="col-lg-4">

                    <div class="feature-item text-center">
                        <div class="feature-number">01</div>
                        <h5>Aroma yang Unik</h5>
                        <p>
                            Temukan berbagai karakter aroma yang
                            mencerminkan gaya dan kepribadianmu.
                        </p>
                    </div>

                    <div class="feature-item text-center">
                        <div class="feature-number">02</div>
                        <h5>Koleksi yang Elegan</h5>
                        <p>
                            Jelajahi pilihan aroma yang dipilih dengan
                            cermat untuk berbagai suasana dan kesempatan.
                        </p>
                    </div>

                    <div class="feature-item text-center">
                        <div class="feature-number">03</div>
                        <h5>Beragam Ukuran</h5>
                        <p>
                            Pilih ukuran 30 ml, 50 ml, dan 100 ml
                            sesuai dengan kebutuhanmu.
                        </p>
                    </div>

                </div>

                <div class="col-lg-4 text-center">
                    <img src="images/single-image1.png"
                        alt="Parfum Scentiva"
                        class="overview-image">
                </div>

                <div class="col-lg-4">

                    <div class="feature-item text-center">
                        <div class="feature-number">04</div>
                        <h5>Rekomendasi Personal</h5>
                        <p>
                            Temukan aroma yang sesuai dengan seleramu
                            melalui fitur rekomendasi kami.
                        </p>
                    </div>

                    <div class="feature-item text-center">
                        <div class="feature-number">05</div>
                        <h5>Pemesanan Mudah</h5>
                        <p>
                            Nikmati pengalaman pemesanan parfum
                            yang sederhana dan praktis.
                        </p>
                    </div>

                    <div class="feature-item text-center">
                        <div class="feature-number">06</div>
                        <h5>Untuk Setiap Momen</h5>
                        <p>
                            Temukan aroma yang tepat untuk aktivitas
                            sehari-hari maupun acara istimewa.
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- Explore Collection -->
    <section class="explore-section">
        <div class="container">
            <div class="row justify-content-center">

                <div class="col-lg-9 text-center">
                    <p class="section-label text-uppercase">
                        Temukan Aroma yang Tepat Untukmu
                    </p>

                    <h2 class="text-uppercase mt-3 mb-4">
                        Aroma untuk Setiap Cerita
                    </h2>

                    <p class="mb-4">
                        Setiap orang memiliki cerita yang unik, dan
                        setiap cerita layak memiliki aroma istimewa.
                        Jelajahi koleksi kami dan temukan aroma yang
                        benar-benar menggambarkan dirimu.
                    </p>

                    <a href="products.php" class="btn btn-scentiva">
                        Jelajahi Koleksi Kami
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>© 2026 SCENTIVA — Discover Your Signature Scent.</p>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
