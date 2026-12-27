
<?php
$perfumes = [
    [
        "name" => "Floral Bloom",
        "category" => "Floral",
        "image" => "images/product-item1.jpg",
        "prices" => ["30 ml" => 75000, "50 ml" => 110000, "100 ml" => 180000],
        "description" => "Aroma bunga yang lembut dengan sentuhan elegan dan feminin."
    ],
    [
        "name" => "Fruity Bliss",
        "category" => "Fruity",
        "image" => "images/product-item2.jpg",
        "prices" => ["30 ml" => 75000, "50 ml" => 110000, "100 ml" => 180000],
        "description" => "Aroma buah yang menyegarkan, ceria, dan penuh energi."
    ],
    [
        "name" => "Woody Essence",
        "category" => "Woody",
        "image" => "images/product-item3.jpg",
        "prices" => ["30 ml" => 85000, "50 ml" => 125000, "100 ml" => 195000],
        "description" => "Aroma kayu yang hangat dengan karakter elegan dan berkelas."
    ],
    [
        "name" => "Ocean Breeze",
        "category" => "Fresh",
        "image" => "images/product-item4.jpg",
        "prices" => ["30 ml" => 75000, "50 ml" => 110000, "100 ml" => 180000],
        "description" => "Aroma segar dan bersih yang terinspirasi dari kesejukan angin laut."
    ],
    [
        "name" => "Vanilla Delight",
        "category" => "Sweet",
        "image" => "images/product-item5.jpg",
        "prices" => ["30 ml" => 80000, "50 ml" => 120000, "100 ml" => 190000],
        "description" => "Aroma vanila yang manis, lembut, dan memberikan kesan nyaman."
    ],
    [
        "name" => "Amber Mystique",
        "category" => "Oriental",
        "image" => "images/product-item6.jpg",
        "prices" => ["30 ml" => 85000, "50 ml" => 125000, "100 ml" => 195000],
        "description" => "Aroma oriental yang kaya dengan karakter mewah dan misterius."
    ]
];

$categories = ["Floral", "Fruity", "Woody", "Fresh", "Sweet", "Oriental"];
$sizes = ["30 ml", "50 ml", "100 ml"];

$selectedCategory = "";
$selectedSize = "";
$selectedBudget = "";
$recommendedPerfume = null;
$submitted = false;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["recommend"])) {
    $submitted = true;

    $selectedCategory = $_POST["category"] ?? "";
    $selectedSize = $_POST["size"] ?? "";
    $selectedBudget = $_POST["budget"] ?? "";

    if (
        in_array($selectedCategory, $categories) &&
        in_array($selectedSize, $sizes) &&
        in_array($selectedBudget, ["100000", "125000", "150000", "200000"])
    ) {
        foreach ($perfumes as $perfume) {
            if ($perfume["category"] == $selectedCategory) {
                if ($perfume["prices"][$selectedSize] <= (int)$selectedBudget) {
                    $recommendedPerfume = $perfume;
                }
                break;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <title>Recommendation | SCENTIVA</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Fragrant Template Stylesheet -->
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

        body {
            background-color: var(--ivory) !important;
            color: var(--dark);
        }

        /* Navbar disamakan dengan halaman lainnya */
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

        /* Recommendation Banner */
        .recommendation-banner {
            background-color: var(--beige);
            padding: 155px 0 75px;
            text-align: center;
        }

        .recommendation-banner h1 {
            font-size: clamp(38px, 5vw, 55px);
            color: var(--dark);
        }

        .section-label {
            color: var(--taupe);
            letter-spacing: 3px;
            font-size: 13px;
            font-weight: 600;
        }

        .recommendation-area {
            padding: 75px 0 100px;
        }

        .recommendation-card {
            background-color: #FFFFFF;
            padding: 45px;
            box-shadow: 0 8px 30px rgba(61, 53, 46, 0.07);
            border-radius: 5px;
        }

        .recommendation-card h2 {
            font-size: 30px;
            color: var(--dark);
        }

        .form-label {
            color: var(--dark);
            font-weight: 500;
            margin-bottom: 10px;
        }

        .form-select {
            padding: 13px 15px;
            border: 1px solid #D8CABB;
            border-radius: 3px;
            background-color: #FCFAF7;
            color: var(--dark);
        }

        .form-select:focus {
            border-color: var(--taupe);
            box-shadow: 0 0 0 0.2rem rgba(165, 138, 112, 0.15);
        }

        /* Button */
        .btn-scentiva {
            background-color: var(--dark);
            color: #FFFFFF;
            border: 1px solid var(--dark);
            padding: 13px 28px;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .btn-scentiva:hover {
            background-color: var(--brown);
            border-color: var(--brown);
            color: #FFFFFF;
        }

        /* Recommendation Result */
        .result-section {
            margin-top: 60px;
        }

        .result-card {
            background-color: #FFFFFF;
            max-width: 760px;
            margin: auto;
            box-shadow: 0 8px 30px rgba(61, 53, 46, 0.07);
            border-radius: 5px;
            overflow: hidden;
        }

        .result-image {
            width: 100%;
            height: 330px;
            object-fit: contain;
            background-color: #EAE2D8;
            padding: 20px;
        }

        .result-content {
            padding: 35px;
        }

        .category-tag {
            display: inline-block;
            background-color: var(--beige);
            color: var(--brown);
            padding: 6px 14px;
            font-size: 12px;
            letter-spacing: 1px;
        }

        .result-price {
            color: var(--brown);
            font-size: 23px;
            font-weight: 600;
        }

        .no-result {
            background-color: #FFFFFF;
            padding: 35px;
            text-align: center;
            max-width: 760px;
            margin: auto;
            box-shadow: 0 8px 30px rgba(61, 53, 46, 0.07);
        }

        /* Footer */
        .footer-bottom {
            background-color: var(--dark);
            color: var(--ivory);
        }

        .footer-bottom p {
            margin: 0;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .navbar-nav {
                gap: 20px !important;
            }

            .recommendation-card {
                padding: 30px 22px;
            }
        }

        @media (max-width: 576px) {
            .recommendation-banner {
                padding: 130px 0 55px;
            }

            .recommendation-banner h1 {
                font-size: 34px;
            }

            .recommendation-area {
                padding: 55px 0 70px;
            }

            .result-content {
                padding: 25px;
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
                                <a class="nav-link p-0" href="products.php">Products</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link p-0 active" href="recommendation.php">Recommendation</a>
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

    <!-- Recommendation Banner -->
    <section class="recommendation-banner">
        <div class="container">

            <p class="section-label text-uppercase">
                FIND YOUR SIGNATURE SCENT
            </p>

            <h1 class="text-uppercase mt-3 mb-3">
                Rekomendasi Parfum
            </h1>

            <p class="mb-0">
                Temukan aroma yang sesuai dengan gaya dan kepribadianmu.
            </p>

        </div>
    </section>

    <!-- Recommendation Form -->
    <section class="recommendation-area">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <div class="recommendation-card">

                        <div class="text-center mb-5">
                            <p class="section-label text-uppercase">
                                PREFERENSI AROMA
                            </p>

                            <h2 class="text-uppercase mt-2">
                                Temukan Parfum yang Tepat
                            </h2>

                            <p class="text-muted mt-3">
                                Isi pilihan berikut untuk mendapatkan rekomendasi parfum yang sesuai dengan keinginan dan anggaranmu.
                            </p>
                        </div>

                        <form method="POST" action="recommendation.php">

                            <!-- Fragrance Category -->
                            <div class="mb-4">
                                <label for="category" class="form-label">
                                    Kategori Aroma
                                </label>

                                <select name="category" id="category" class="form-select" required>
                                    <option value="" selected disabled hidden>
                                        Pilih kategori aroma
                                    </option>

                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= htmlspecialchars($category) ?>"
                                            <?= $selectedCategory == $category ? "selected" : "" ?>>
                                            <?= htmlspecialchars($category) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Perfume Size -->
                            <div class="mb-4">
                                <label for="size" class="form-label">
                                    Ukuran Parfum
                                </label>

                                <select name="size" id="size" class="form-select" required>
                                    <option value="" selected disabled hidden>
                                        Pilih ukuran parfum
                                    </option>

                                    <?php foreach ($sizes as $size): ?>
                                        <option value="<?= htmlspecialchars($size) ?>"
                                            <?= $selectedSize == $size ? "selected" : "" ?>>
                                            <?= htmlspecialchars($size) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Budget -->
                            <div class="mb-4">
                                <label for="budget" class="form-label">
                                    Anggaran Kamu
                                </label>

                                <select name="budget" id="budget" class="form-select" required>
                                    <option value="" selected disabled hidden>
                                        Pilih anggaran
                                    </option>

                                    <option value="100000"
                                        <?= $selectedBudget == "100000" ? "selected" : "" ?>>
                                        Di bawah Rp100.000
                                    </option>

                                    <option value="125000"
                                        <?= $selectedBudget == "125000" ? "selected" : "" ?>>
                                        Di bawah Rp125.000
                                    </option>

                                    <option value="150000"
                                        <?= $selectedBudget == "150000" ? "selected" : "" ?>>
                                        Di bawah Rp150.000
                                    </option>

                                    <option value="200000"
                                        <?= $selectedBudget == "200000" ? "selected" : "" ?>>
                                        Di bawah Rp200.000
                                    </option>
                                </select>
                            </div>

                            <!-- Submit Button -->
                            <div class="text-center mt-5">
                                <button type="submit" name="recommend" class="btn btn-scentiva">
                                    Temukan Rekomendasi
                                </button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>

            <!-- Recommendation Result -->
            <?php if ($submitted): ?>

                <div class="result-section">

                    <div class="text-center mb-4">
                        <p class="section-label text-uppercase">
                            AROMA PILIHANMU
                        </p>

                        <h2 class="text-uppercase mt-2">
                            Hasil Rekomendasi
                        </h2>
                    </div>

                    <?php if ($recommendedPerfume): ?>

                        <div class="result-card">
                            <div class="row g-0 align-items-center">

                                <div class="col-md-5">
                                    <img
                                        src="<?= htmlspecialchars($recommendedPerfume["image"]) ?>"
                                        alt="<?= htmlspecialchars($recommendedPerfume["name"]) ?>"
                                        class="result-image">
                                </div>

                                <div class="col-md-7">
                                    <div class="result-content">

                                        <span class="category-tag">
                                            <?= htmlspecialchars($recommendedPerfume["category"]) ?>
                                        </span>

                                        <h3 class="text-uppercase mt-3 mb-3">
                                            <?= htmlspecialchars($recommendedPerfume["name"]) ?>
                                        </h3>

                                        <p class="text-muted">
                                            <?= htmlspecialchars($recommendedPerfume["description"]) ?>
                                        </p>

                                        <p class="mb-2">
                                            Ukuran:
                                            <strong>
                                                <?= htmlspecialchars($selectedSize) ?>
                                            </strong>
                                        </p>

                                        <p class="result-price mb-4">
                                            Rp<?= number_format(
                                                $recommendedPerfume["prices"][$selectedSize],
                                                0,
                                                ",",
                                                "."
                                            ) ?>
                                        </p>

                                        <a href="order.php" class="btn btn-scentiva">
                                            Pesan Sekarang
                                        </a>

                                    </div>
                                </div>

                            </div>
                        </div>

                    <?php else: ?>

                        <div class="no-result">

                            <h4 class="text-uppercase mb-3">
                                Parfum Tidak Ditemukan
                            </h4>

                            <p class="text-muted mb-0">
                                Maaf, ukuran parfum yang kamu pilih melebihi anggaran yang tersedia.
                                Silakan pilih ukuran yang lebih kecil atau sesuaikan anggaranmu.
                            </p>

                        </div>

                    <?php endif; ?>

                </div>

            <?php endif; ?>

        </div>
    </section>

    <!-- Footer -->
    <div class="footer-bottom text-center py-4">
        <p>© 2026 SCENTIVA — Discover Your Signature Scent.</p>
    </div>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
