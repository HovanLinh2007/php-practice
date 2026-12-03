<?php
session_start();
$defaultProducts = [
    [
        "name" => "Áo thun NO SMOKING NO CANCER BOXY TEE",
        "image" => "../hinhanh/ao-no.png",
        "price" => 400000,
        "buy" => "Mua ngay"
    ],
    [
        "name" => "Quần ngắn UNBURNABLE JORT SHORTS",
        "image" => "../hinhanh/quan-nu.png",
        "price" => 790000,
        "buy" => "Mua ngay"
    ],
    [
        "name" => "Quần dài UNTAMED WIDE LEG PANTS",
        "image" => "../hinhanh/quan-nu.png",
        "price" => 1300000,
        "buy" => "Mua ngay"
    ],
    [
        "name" => "Quần dài UNFILTERED WIDE LEG PANTS",
        "image" => "../hinhanh/quan-u.png",
        "price" => 890000,
        "buy" => "Mua ngay"
    ]
];

if (!isset($_SESSION["products"]) || !is_array($_SESSION["products"])) {
    $_SESSION["products"] = $defaultProducts;
}
$products = $_SESSION["products"];
function Formatprice($price)
{
    return number_format($price, 0, ",", ".") . " VNĐ";
}

// bảo vệ dữ liệu trước khi hiển thị ra trình duyệt
function e($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sản phẩm nổi bật</title>
    <link rel="stylesheet" href="trangchu.css">
</head>

<body>
    <main class="shop">
        <header class="shop-header">
            <p class="eyebrow">Bộ sưu tập mới</p>
            <h1>Sản phẩm nổi bật</h1>
        </header>

        <form action="xuly.php" method="POST" class="form-add">
            <div class="form-group">
                <label>Tên sản phẩm</label>
                <input type="text" name="name"
                    placeholder="Nhập tên sản phẩm" required>
            </div>

            <div class="form-group">
                <label>Giá sản phẩm</label>
                <input type="number" name="price"
                    placeholder="Nhập giá sản phẩm"
                    min="1" required>
            </div>

            <div class="form-group">
                <label>Link sản phẩm</label>
                <input type="url" name="link"
                    placeholder="https://example.com" required>
            </div>

            <button type="submit" name="add_product">
                Thêm sản phẩm
            </button>

        </form>
        <div class="hienthiSP">
            <?php
            if ($products === []) {
                echo '<p class="empty-state">Chưa có sản phẩm nào.</p>';
            } else {
                echo '<div class="product-list">';
                foreach ($products as $product) {
                    $name = e($product['name'] ?? '');
                    $image = e($product['image'] ?? '../hinhanh/default.png');
                    $price = e(Formatprice((float) ($product['price'] ?? 0)));
                    $buyLabel = e($product['buy'] ?? 'Mua ngay');
                    $link = e($product['link'] ?? '#');

                    echo '<div class="product-card">';

                    echo '<div class="product-image">';
                    echo '<span class="badge">Nổi bật</span>';
                    echo '<img src="' . $image . '" alt="' . $name . '" loading="lazy">';
                    echo '</div>';

                    echo '<div class="product-info">';
                    echo '<h3>' . $name . '</h3>';
                    echo '<p class="price">' . $price . '</p>';
                    echo '<a href="' . $link . '" class="buy-button" target="_blank" rel="noopener noreferrer">' . $buyLabel . '</a>';
                    echo '</div>';
                    
                    echo '</div>';
                }
                echo '</div>';
            }
            ?>
        </div>

    </main>
</body>

</html>