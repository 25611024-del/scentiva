<?php

$spreadsheetAPI = "https://script.google.com/macros/s/AKfycbyaFS4tTWGz24KYNRB_1oxniZEolAnEbRk9J78FEYILEqte7kR1yJF197bOje-LoYLZpw/exec";

// PROSES PENGIRIMAN PESANAN
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    header("Content-Type: application/json; charset=utf-8");

    $data = file_get_contents("php://input");
    $curl = curl_init($spreadsheetAPI);

    curl_setopt_array($curl, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $data,
        CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 5,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT => 30
    ]);

    $response = curl_exec($curl);
    $error = curl_error($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    if ($response === false) {
        http_response_code(500);
        echo json_encode([
            "status" => "error",
            "message" => "Gagal menghubungi Google Spreadsheet: " . $error
        ]);
        exit;
    }

    $result = json_decode($response, true);

    if (
        $httpCode >= 200 &&
        $httpCode < 300 &&
        is_array($result) &&
        isset($result["status"]) &&
        $result["status"] === "success"
    ) {
        echo json_encode($result);
    } else {
        http_response_code(500);
        echo json_encode([
            "status" => "error",
            "message" => (is_array($result) && isset($result["message"]))
                ? $result["message"]
                : "Pesanan gagal disimpan."
        ]);
    }

    exit;
}

// DAFTAR PARFUM DAN HARGA
$perfumes = [
    "Floral Bloom" => ["30 ml" => 75000, "50 ml" => 110000, "100 ml" => 180000],
    "Fruity Bliss" => ["30 ml" => 75000, "50 ml" => 110000, "100 ml" => 180000],
    "Woody Essence" => ["30 ml" => 85000, "50 ml" => 125000, "100 ml" => 195000],
    "Ocean Breeze" => ["30 ml" => 75000, "50 ml" => 110000, "100 ml" => 180000],
    "Vanilla Delight" => ["30 ml" => 80000, "50 ml" => 120000, "100 ml" => 190000],
    "Amber Mystique" => ["30 ml" => 85000, "50 ml" => 125000, "100 ml" => 195000]
];

$priceData = json_encode(
    $perfumes,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order | SCENTIVA</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">

    <!-- Fragrant Template Stylesheet -->
    <link rel="stylesheet" href="css/vendor.css">
    <link rel="stylesheet" href="style.css">

    <!-- Google Fonts mengikuti Recommendation.php -->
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
            font-family: 'Jost', sans-serif;
        }

        h1, h2, h3, h4 {
            font-family: 'Josefin Sans', sans-serif;
        }

        /* NAVBAR mengikuti Recommendation.php */
        .site-header {
            background-color: var(--ivory) !important;
            box-shadow: 0 2px 12px rgba(61, 53, 46, 0.06);
        }

        .site-header .navbar-brand {
            color: var(--dark) !important;
            font-family: 'Josefin Sans', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .site-header .nav-link {
            color: var(--dark) !important;
            font-family: 'Jost', sans-serif;
            font-size: 16px;
            transition: 0.3s;
        }

        .site-header .nav-link:hover,
        .site-header .nav-link.active {
            color: var(--taupe) !important;
        }

        /* BANNER */
        .section-label {
            color: var(--taupe);
            letter-spacing: 3px;
            font-size: 13px;
            font-weight: 600;
        }

        .order-banner {
            background-color: var(--beige);
            padding: 155px 0 75px;
            text-align: center;
        }

        .order-banner h1 {
            font-size: clamp(38px, 5vw, 55px);
            color: var(--dark);
        }

        .order-banner p {
            color: var(--brown);
            margin-top: 12px;
        }

        .order-banner .section-label {
            color: var(--taupe);
            margin-top: 0;
        }

        /* ORDER SECTION */
        .order-section {
            padding: 75px 0 100px;
        }

        .order-card {
            background-color: #FFFFFF;
            padding: 45px;
            box-shadow: 0 8px 30px rgba(61, 53, 46, 0.07);
            border-radius: 5px;
        }

        .section-title {
            font-family: 'Josefin Sans', sans-serif;
            font-size: 25px;
            color: var(--dark);
            margin-bottom: 25px;
        }

        .form-label {
            color: var(--dark);
            font-family: 'Jost', sans-serif;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .form-control,
        .form-select {
            padding: 13px 15px;
            border: 1px solid #D8CABB;
            border-radius: 3px;
            background-color: #FCFAF7;
            color: var(--dark);
            font-family: 'Jost', sans-serif;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--taupe);
            box-shadow: 0 0 0 0.2rem rgba(165, 138, 112, 0.15);
        }

        /* ITEM PARFUM */
        .item-card {
            background-color: #FCFAF7;
            border: 1px solid #D8CABB;
            border-radius: 5px;
            padding: 22px;
            margin-bottom: 18px;
        }

        .item-heading {
            font-family: 'Josefin Sans', sans-serif;
            color: var(--dark);
            font-size: 19px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quantity-control button {
            width: 35px;
            height: 35px;
            border: none;
            background-color: var(--beige);
            color: var(--dark);
            border-radius: 5px;
            font-size: 18px;
        }

        .quantity-control input {
            width: 55px;
            text-align: center;
            padding: 7px;
            border: 1px solid #D8CABB;
            border-radius: 5px;
            font-family: 'Jost', sans-serif;
        }

        /* BUTTON */
        .btn-add {
            background-color: transparent;
            border: 1px solid var(--dark);
            color: var(--dark);
            padding: 13px 28px;
            border-radius: 3px;
            letter-spacing: 1px;
            transition: 0.3s;
            font-family: 'Jost', sans-serif;
        }

        .btn-add:hover {
            background-color: var(--brown);
            border-color: var(--brown);
            color: #FFFFFF;
        }

        .btn-remove {
            border: none;
            background: transparent;
            color: #A45B4D;
            font-size: 13px;
            text-decoration: underline;
            font-family: 'Jost', sans-serif;
        }

        /* TOTAL */
        .total-box {
            background-color: var(--ivory);
            padding: 22px;
            border-radius: 5px;
            margin-top: 25px;
        }

        .total-price {
            font-family: 'Josefin Sans', sans-serif;
            font-size: 27px;
            color: var(--brown);
            font-weight: 600;
        }

        .btn-order {
            background-color: var(--dark);
            color: #FFFFFF;
            border: 1px solid var(--dark);
            padding: 13px 28px;
            border-radius: 3px;
            width: 100%;
            letter-spacing: 1px;
            font-family: 'Jost', sans-serif;
            transition: 0.3s;
            margin-top: 25px;
        }

        .btn-order:hover {
            background-color: var(--brown);
            border-color: var(--brown);
            color: #FFFFFF;
        }

        .btn-order:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* SUCCESS MESSAGE */
        .success-message {
            display: none;
            background-color: var(--ivory);
            border: 1px solid var(--taupe);
            padding: 30px;
            border-radius: 5px;
            margin-top: 25px;
            text-align: center;
        }

        .success-message h4 {
            font-family: 'Josefin Sans', sans-serif;
            color: var(--dark);
        }

        .success-icon {
            font-size: 42px;
            color: #6B8062;
            margin-bottom: 12px;
        }

        /* FOOTER */
        .footer-bottom {
            background-color: var(--dark);
            color: var(--ivory);
        }

        .footer-bottom p {
            margin: 0;
        }

        /* RESPONSIVE */
        @media (max-width: 991px) {
            .site-header .nav-link {
                padding: 10px 0;
            }

            .order-card {
                padding: 30px 22px;
            }
        }

        @media (max-width: 576px) {
            .order-banner {
                padding: 130px 0 55px;
            }

            .order-banner h1 {
                font-size: 34px;
            }

            .order-section {
                padding: 55px 0 70px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR mengikuti Recommendation.php -->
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
                            aria-label="Tutup"></button>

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
                                <a class="nav-link p-0" href="recommendation.php">Recommendation</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link p-0 active" href="order.php">Order</a>
                            </li>

                        </ul>

                    </div>

                </div>

            </div>

        </nav>

    </header>

    <!-- BANNER -->
    <section class="order-banner">

        <div class="container">

            <p class="section-label text-uppercase">
                Pilihan Aroma Anda
            </p>

            <h1 class="text-uppercase mt-3 mb-3">
                Buat Pesanan
            </h1>

            <p>
                Pilih aroma favorit Anda dan buat koleksi parfum sendiri.
            </p>

        </div>

    </section>

    <!-- ORDER FORM -->
    <section class="order-section">

        <div class="container">

            <div class="row justify-content-center">

                <div class="col-lg-9">

                    <div class="order-card">

                        <form id="orderForm">

                            <!-- CUSTOMER INFORMATION -->
                            <h3 class="section-title">
                                Informasi Pelanggan
                            </h3>

                            <div class="row g-3">

                                <div class="col-md-6">

                                    <label class="form-label">
                                        Nama Lengkap
                                    </label>

                                    <input type="text"
                                        class="form-control"
                                        id="customerName"
                                        placeholder="Masukkan nama lengkap Anda"
                                        required>

                                </div>

                                <div class="col-md-6">

                                    <label class="form-label">
                                        Nomor WhatsApp
                                    </label>

                                    <input type="tel"
                                        class="form-control"
                                        id="customerPhone"
                                        placeholder="08xxxxxxxxxx"
                                        inputmode="numeric"
                                        pattern="[0-9]{10,15}"
                                        minlength="10"
                                        maxlength="15"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                        title="Masukkan nomor WhatsApp yang terdiri dari 10–15 digit saja"
                                        required>

                                    <small class="text-muted">
                                        Masukkan angka saja (10–15 digit).
                                    </small>

                                </div>

                                <div class="col-12">

                                    <label class="form-label">
                                        Alamat Pengiriman
                                    </label>

                                    <textarea
                                        class="form-control"
                                        id="customerAddress"
                                        rows="3"
                                        placeholder="Masukkan alamat pengiriman lengkap"
                                        required></textarea>

                                </div>

                            </div>

                            <hr class="my-4">

                            <!-- PRODUCT SELECTION -->
                            <h3 class="section-title">
                                Pilihan Parfum Anda
                            </h3>

                            <div id="productList"></div>

                            <button type="button"
                                class="btn-add"
                                id="addProduct">

                                + Tambah Parfum Lain

                            </button>

                            <hr class="my-4">

                            <!-- PAYMENT -->
                            <h3 class="section-title">
                                Informasi Pembayaran
                            </h3>

                            <div class="row">

                                <div class="col-md-6">

                                    <label class="form-label">
                                        Metode Pembayaran
                                    </label>

                                    <select class="form-select"
                                        id="paymentMethod"
                                        required>

                                        <option value="" selected disabled hidden>
                                            Pilih metode pembayaran
                                        </option>

                                        <option value="Bank Transfer">
                                            Transfer Bank
                                        </option>

                                        <option value="E-Wallet">
                                            Dompet Digital
                                        </option>

                                        <option value="COD">
                                            Bayar di Tempat (COD)
                                        </option>

                                    </select>

                                </div>

                            </div>

                            <!-- TOTAL -->
                            <div class="total-box">

                                <div class="d-flex justify-content-between align-items-center">

                                    <div>

                                        <h6 class="mb-1">
                                            Total Pembayaran
                                        </h6>

                                        <small class="text-muted">
                                            Total harga seluruh parfum yang dipilih
                                        </small>

                                    </div>

                                    <div class="total-price" id="totalPrice">
                                        Rp0
                                    </div>

                                </div>

                            </div>

                            <!-- SUBMIT -->
                            <button type="submit" class="btn-order">
                                Buat Pesanan
                            </button>

                        </form>

                        <!-- SUCCESS NOTIFICATION -->
                        <div class="success-message" id="successMessage">

                            <div class="success-icon">✓</div>

                            <h4>
                                Pesanan Anda Berhasil Dibuat!
                            </h4>

                            <p>
                                Terima kasih telah memilih SCENTIVA. Kami akan segera menghubungi Anda!
                            </p>

                            <button type="button"
                                class="btn-order"
                                id="okButton">

                                OKE

                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <div class="footer-bottom text-center py-4">
        <p>© 2026 SCENTIVA — Discover Your Signature Scent.</p>
    </div>

    <!-- JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

    <script>

        const perfumeData = <?php echo $priceData; ?>;

        const productList = document.getElementById("productList");

        const totalPriceElement = document.getElementById("totalPrice");

        let productCounter = 0;

        // FORMAT RUPIAH
        function formatRupiah(number) {

            return "Rp" + number.toLocaleString("id-ID");

        }

        // PILIHAN PARFUM
        function perfumeOptions() {

            let options = "";

            for (let perfume in perfumeData) {

                options += `
                    <option value="${perfume}">
                        ${perfume}
                    </option>
                `;

            }

            return options;

        }

        // TAMBAH ITEM PARFUM
        function addProduct() {

            productCounter++;

            const item = document.createElement("div");

            item.className = "item-card";

            item.innerHTML = `

                <div class="d-flex justify-content-between align-items-center mb-3">

                    <h5 class="item-heading mb-0">
                        Parfum ${productCounter}
                    </h5>

                    <button type="button"
                        class="btn-remove remove-product">

                        Hapus

                    </button>

                </div>

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label">
                            Nama Parfum
                        </label>

                        <select class="form-select perfume-select" required>

                            <option value="" selected disabled hidden>
                                Pilih parfum
                            </option>

                            ${perfumeOptions()}

                        </select>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Ukuran Parfum
                        </label>

                        <select class="form-select size-select" required>

                            <option value="" selected disabled hidden>
                                Pilih ukuran
                            </option>

                            <option value="30 ml">30 ml</option>
                            <option value="50 ml">50 ml</option>
                            <option value="100 ml">100 ml</option>

                        </select>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Jumlah
                        </label>

                        <div class="quantity-control">

                            <button type="button" class="minus-btn">
                                −
                            </button>

                            <input type="number"
                                class="quantity-input"
                                value="1"
                                min="1"
                                readonly>

                            <button type="button" class="plus-btn">
                                +
                            </button>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Subtotal
                        </label>

                        <input type="text"
                            class="form-control subtotal"
                            value="Rp0"
                            readonly>

                    </div>

                </div>

            `;

            productList.appendChild(item);

            // PILIHAN PARFUM DAN UKURAN
            item.querySelector(".perfume-select")
                .addEventListener("change", calculateTotal);

            item.querySelector(".size-select")
                .addEventListener("change", calculateTotal);

            // TAMBAH JUMLAH
            item.querySelector(".plus-btn")
                .addEventListener("click", function() {

                    const quantity = item.querySelector(".quantity-input");

                    quantity.value = parseInt(quantity.value) + 1;

                    calculateTotal();

                });

            // KURANGI JUMLAH
            item.querySelector(".minus-btn")
                .addEventListener("click", function() {

                    const quantity = item.querySelector(".quantity-input");

                    if (parseInt(quantity.value) > 1) {

                        quantity.value = parseInt(quantity.value) - 1;

                    }

                    calculateTotal();

                });

            // HAPUS ITEM
            item.querySelector(".remove-product")
                .addEventListener("click", function() {

                    if (productList.children.length > 1) {

                        item.remove();

                        updateItemNumbers();

                        calculateTotal();

                    } else {

                        alert("Minimal harus ada satu parfum dalam pesanan Anda.");

                    }

                });

            calculateTotal();

        }

        // PERBARUI NOMOR ITEM
        function updateItemNumbers() {

            const items = productList.querySelectorAll(".item-card");

            items.forEach(function(item, index) {

                item.querySelector(".item-heading").textContent =
                    "Parfum " + (index + 1);

            });

        }

        // HITUNG SUBTOTAL DAN TOTAL
        function calculateTotal() {

            let grandTotal = 0;

            const items = productList.querySelectorAll(".item-card");

            items.forEach(function(item) {

                const perfume = item.querySelector(".perfume-select").value;

                const size = item.querySelector(".size-select").value;

                const quantity = parseInt(
                    item.querySelector(".quantity-input").value
                ) || 1;

                let subtotal = 0;

                if (perfume && size) {

                    subtotal = perfumeData[perfume][size] * quantity;

                }

                item.querySelector(".subtotal").value =
                    formatRupiah(subtotal);

                grandTotal += subtotal;

            });

            totalPriceElement.textContent =
                formatRupiah(grandTotal);

        }

        // ITEM PERTAMA
        addProduct();

        // TOMBOL TAMBAH PARFUM
        document.getElementById("addProduct")
            .addEventListener("click", addProduct);

        // PLACE ORDER
        document.getElementById("orderForm")
            .addEventListener("submit", async function(event) {

                event.preventDefault();

                const form = document.getElementById("orderForm");

                const items = productList.querySelectorAll(".item-card");

                const customerName = document.getElementById("customerName").value.trim();

                const whatsapp = document.getElementById("customerPhone").value.trim();

                const address = document.getElementById("customerAddress").value.trim();

                const paymentMethod = document.getElementById("paymentMethod").value;

                let validItems = true;

                let grandTotal = 0;

                let orderItems = [];

                // AMBIL DATA PARFUM
                items.forEach(function(item) {

                    const perfume = item.querySelector(".perfume-select").value;

                    const size = item.querySelector(".size-select").value;

                    const quantity = parseInt(
                        item.querySelector(".quantity-input").value
                    );

                    if (!perfume || !size || !Number.isInteger(quantity) || quantity < 1) {

                        validItems = false;

                        return;

                    }

                    const unitPrice = perfumeData[perfume][size];

                    const subtotal = unitPrice * quantity;

                    grandTotal += subtotal;

                    orderItems.push({
                        perfumeName: perfume,
                        size: size,
                        unitPrice: unitPrice,
                        quantity: quantity
                    });

                });

                // VALIDASI PESANAN
                if (
                    !validItems ||
                    items.length === 0 ||
                    grandTotal <= 0 ||
                    !customerName ||
                    !whatsapp ||
                    !address ||
                    !paymentMethod
                ) {

                    alert("Mohon lengkapi seluruh informasi pesanan.");

                    return;

                }

                // DATA YANG DIKIRIM KE SPREADSHEET
                const orderData = {
                    customerName: customerName,
                    whatsapp: whatsapp,
                    address: address,
                    paymentMethod: paymentMethod,
                    total: grandTotal,
                    items: orderItems
                };

                // NONAKTIFKAN TOMBOL SELAMA PROSES
                const submitButton = form.querySelector(".btn-order");

                submitButton.disabled = true;

                submitButton.textContent = "Memproses Pesanan...";

                try {

                    const response = await fetch("order.php", {

                        method: "POST",

                        headers: {
                            "Content-Type": "application/json"
                        },

                        body: JSON.stringify(orderData)

                    });

                    const result = await response.json();

                    if (!response.ok || result.status !== "success") {

                        throw new Error(
                            result.message || "Pesanan gagal disimpan."
                        );

                    }

                    // TAMPILKAN NOTIFIKASI BERHASIL
                    form.style.display = "none";

                    document.getElementById("successMessage").style.display = "block";

                    document.getElementById("successMessage")
                        .querySelector("p").textContent =
                        "Terima kasih telah memilih SCENTIVA. ID pesanan Anda adalah " +
                        result.orderId +
                        ". Kami akan segera menghubungi Anda!";

                    document.getElementById("successMessage").scrollIntoView({

                        behavior: "smooth",

                        block: "center"

                    });

                } catch (error) {

                    alert("Pesanan gagal: " + error.message);

                } finally {

                    submitButton.disabled = false;

                    submitButton.textContent = "Buat Pesanan";

                }

            });

        // TOMBOL OKE: KEMBALI KE FORM ORDER
        document.getElementById("okButton")
            .addEventListener("click", function() {

                // Sembunyikan notifikasi
                document.getElementById("successMessage").style.display = "none";

                // Tampilkan kembali formulir
                document.getElementById("orderForm").style.display = "block";

                // Kosongkan semua isian formulir
                document.getElementById("orderForm").reset();

                // Hapus item parfum sebelumnya
                productList.innerHTML = "";

                // Buat kembali satu item parfum
                productCounter = 0;

                addProduct();

                // Kembalikan total menjadi Rp0
                calculateTotal();

                // Kembali ke bagian formulir
                document.getElementById("orderForm").scrollIntoView({

                    behavior: "smooth",

                    block: "start"

                });

            });

    </script>

</body>
</html>
