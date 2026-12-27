
<!DOCTYPE html>
<html lang="id">

<head>
    <title>Products | SCENTIVA</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">
    <link rel="stylesheet" href="css/vendor.css">
    <link rel="stylesheet" href="style.css">

    <!-- Google Fonts mengikuti template -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@200;300;400;500;600;700&family=Jost:wght@200;300;400;500&display=swap" rel="stylesheet">

    <style>
        /* Scentiva Color Palette */
        :root {
            --scentiva-ivory: #F3EEE7;
            --scentiva-beige: #E5D6C5;
            --scentiva-taupe: #A58A70;
            --scentiva-brown: #6B5140;
            --scentiva-dark: #3D352E;
        }

        body {
            background-color: var(--scentiva-ivory);
            color: var(--scentiva-dark);
        }

        /* Navbar disamakan dengan index.php */
        .site-header {
            background-color: var(--scentiva-ivory) !important;
            box-shadow: 0 2px 12px rgba(61, 53, 46, 0.06);
        }

        .site-header .navbar-brand {
            color: var(--scentiva-dark) !important;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .site-header .nav-link {
            color: var(--scentiva-dark) !important;
            font-size: 16px;
            transition: 0.3s;
        }

        .site-header .nav-link:hover,
        .site-header .nav-link.active {
            color: var(--scentiva-taupe) !important;
        }

        /* Products Banner */
        .products-banner {
            padding: 155px 0 75px;
            background-color: var(--scentiva-beige);
            text-align: center;
        }

        .products-banner .subtitle {
            color: var(--scentiva-brown);
            font-size: 15px;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .products-banner h1 {
            color: var(--scentiva-dark);
            font-size: 48px;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .products-banner .description {
            color: var(--scentiva-brown);
            font-size: 17px;
        }

        /* Catalog */
        .catalog-section {
            padding: 80px 0;
        }

        .catalog-heading h2 {
            color: var(--scentiva-dark);
        }

        .catalog-heading p {
            color: var(--scentiva-brown);
        }

        .catalog-card {
            text-align: center;
            margin-bottom: 50px;
        }

        /* Product Image */
        .catalog-card .image-holder {
            width: 100%;
            aspect-ratio: 606 / 697;
            overflow: hidden;
            background-color: #EAE2D8;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .catalog-card img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.5s ease;
        }

        .catalog-card .image-holder:hover img {
            transform: scale(1.04);
        }

        /* Product Details */
        .catalog-card h3 {
            margin-top: 22px;
            margin-bottom: 8px;
            color: var(--scentiva-dark);
            font-size: 23px;
            text-transform: uppercase;
        }

        .catalog-card .category {
            color: var(--scentiva-taupe);
            font-size: 16px;
            margin-bottom: 16px;
        }

        .catalog-card .price-list {
            color: var(--scentiva-dark);
            font-size: 16px;
        }

        .catalog-card .price-list p {
            margin-bottom: 5px;
        }

        /* Order Button */
        .catalog-card .order-link {
            display: inline-block;
            margin-top: 18px;
            padding: 12px 30px;
            background-color: var(--scentiva-dark);
            color: #FFFFFF;
            text-decoration: none;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .catalog-card .order-link:hover {
            background-color: var(--scentiva-taupe);
            color: #FFFFFF;
        }

        /* Footer */
        .footer-bottom {
            background-color: var(--scentiva-beige);
            color: var(--scentiva-dark);
        }

        .footer-bottom p {
            margin: 0;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .site-header .navbar-nav {
                gap: 20px !important;
            }
        }

        @media (max-width: 576px) {
            .products-banner h1 {
                font-size: 34px;
            }

            .products-banner {
                padding: 130px 0 55px;
            }

            .catalog-section {
                padding: 55px 0;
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
                                <a class="nav-link p-0" href="index.php">Home</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link p-0 active" href="products.php">Products</a>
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

    <!-- Products Banner -->
    <section class="products-banner">
        <div class="container">

            <p class="subtitle mb-3">SCENTIVA SIGNATURE COLLECTION</p>

            <h1>Koleksi Parfum Kami</h1>

            <p class="description mt-3">
                Temukan berbagai aroma yang mencerminkan kepribadianmu
                dan menjadikan setiap momen lebih berkesan.
            </p>

        </div>
    </section>

    <!-- Product Catalog -->
    <section class="catalog-section">
        <div class="container-lg">

            <div class="catalog-heading text-center mb-5">
                <h2 class="display-4 text-uppercase">
                    Temukan Aroma Khas Dirimu
                </h2>

                <p class="fs-5 mt-3">
                    Enam pilihan aroma unik untuk setiap kepribadian.
                </p>
            </div>

            <div class="row">

                <!-- Floral Bloom -->
                <div class="col-lg-4 col-md-6">
                    <div class="catalog-card">

                        <div class="image-holder">
                            <img src="images/product-item1.jpg" alt="Floral Bloom">
                        </div>

                        <h3>Floral Bloom</h3>
                        <p class="category">Floral Fragrance</p>

                        <div class="price-list">
                            <p>30 ml — Rp75.000</p>
                            <p>50 ml — Rp110.000</p>
                            <p>100 ml — Rp180.000</p>
                        </div>

                        <a href="order.php" class="order-link">Pesan Sekarang</a>

                    </div>
                </div>

                <!-- Fruity Bliss -->
                <div class="col-lg-4 col-md-6">
                    <div class="catalog-card">

                        <div class="image-holder">
                            <img src="images/product-item2.jpg" alt="Fruity Bliss">
                        </div>

                        <h3>Fruity Bliss</h3>
                        <p class="category">Fruity Fragrance</p>

                        <div class="price-list">
                            <p>30 ml — Rp75.000</p>
                            <p>50 ml — Rp110.000</p>
                            <p>100 ml — Rp180.000</p>
                        </div>

                        <a href="order.php" class="order-link">Pesan Sekarang</a>

                    </div>
                </div>

                <!-- Woody Essence -->
                <div class="col-lg-4 col-md-6">
                    <div class="catalog-card">

                        <div class="image-holder">
                            <img src="images/product-item3.jpg" alt="Woody Essence">
                        </div>

                        <h3>Woody Essence</h3>
                        <p class="category">Woody Fragrance</p>

                        <div class="price-list">
                            <p>30 ml — Rp85.000</p>
                            <p>50 ml — Rp125.000</p>
                            <p>100 ml — Rp195.000</p>
                        </div>

                        <a href="order.php" class="order-link">Pesan Sekarang</a>

                    </div>
                </div>

                <!-- Ocean Breeze -->
                <div class="col-lg-4 col-md-6">
                    <div class="catalog-card">

                        <div class="image-holder">
                            <img src="images/product-item4.jpg" alt="Ocean Breeze">
                        </div>

                        <h3>Ocean Breeze</h3>
                        <p class="category">Fresh Fragrance</p>

                        <div class="price-list">
                            <p>30 ml — Rp75.000</p>
                            <p>50 ml — Rp110.000</p>
                            <p>100 ml — Rp180.000</p>
                        </div>

                        <a href="order.php" class="order-link">Pesan Sekarang</a>

                    </div>
                </div>

                <!-- Vanilla Delight -->
                <div class="col-lg-4 col-md-6">
                    <div class="catalog-card">

                        <div class="image-holder">
                            <img src="images/product-item5.jpg" alt="Vanilla Delight">
                        </div>

                        <h3>Vanilla Delight</h3>
                        <p class="category">Sweet Fragrance</p>

                        <div class="price-list">
                            <p>30 ml — Rp80.000</p>
                            <p>50 ml — Rp120.000</p>
                            <p>100 ml — Rp190.000</p>
                        </div>

                        <a href="order.php" class="order-link">Pesan Sekarang</a>

                    </div>
                </div>

                <!-- Amber Mystique -->
                <div class="col-lg-4 col-md-6">
                    <div class="catalog-card">

                        <div class="image-holder">
                            <img src="images/product-item6.jpg" alt="Amber Mystique">
                        </div>

                        <h3>Amber Mystique</h3>
                        <p class="category">Oriental Fragrance</p>

                        <div class="price-list">
                            <p>30 ml — Rp85.000</p>
                            <p>50 ml — Rp125.000</p>
                            <p>100 ml — Rp195.000</p>
                        </div>

                        <a href="order.php" class="order-link">Pesan Sekarang</a>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <div class="footer-bottom text-center py-4">
        <p>© 2026 SCENTIVA — Discover Your Signature Scent.</p>
    </div>

    <!-- Scripts -->
    <script src="js/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script src="js/plugins.js"></script>
    <script src="js/script.js"></script>

</body>
</html>
