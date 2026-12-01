<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="baitap.css">
</head>

<body>
    <h1>Sản phẩm bán chạy</h1>

    <div class="product-list">
    <?php
    $products = [
        [
            "name" => "Áo thun NO SMOKING NO CANCER BOXY TEE",
            "img" => "../hinhanh/ao-no.png",
            "price" => 400000,
            "buy" => "Mua ngay"
        ],
        [
            "name" => "Quần ngắn UNBURNABLE JORT SHORTS",
            "img" => "../hinhanh/quan-nu.png",
            "price" => 790000,
            "buy" => "Mua ngay"
        ],
        [
            "name" => "Quần dài UNTAMED WIDE LEG PANTS",
            "img" => "../hinhanh/quan-nu.png",
            "price" => 1300000,
            "buy" => "Mua ngay"
        ],
        [
            "name" => "Quần dài UNFILTERED WIDE LEG PANTS",
            "img" => "../hinhanh/quan-u.png",
            "price" => 890000,
            "buy" => "Mua ngay"
        ]
    ];
    foreach ($products as $product) {
    echo "<div class='product-card'>";
    echo "<img src='" . $product["img"] . "'>";
    echo "<h3>" . $product["name"] . "</h3>";
    echo "<p>Giá: " . number_format($product["price"]) . " VNĐ</p>";
    echo "<button>" . $product["buy"] . "</button>";
    echo "</div>";
}
?>
    </div>
</body>

</html>