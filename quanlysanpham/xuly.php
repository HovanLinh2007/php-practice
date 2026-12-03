
<?php
session_start();

// Kiểm tra người dùng có nhấn nút thêm sản phẩm không
if (isset($_POST["add_product"])) {

    // Lấy dữ liệu từ form
    $name = trim($_POST["name"]);
    $price = $_POST["price"];
    $link = trim($_POST["link"]);

    // Kiểm tra dữ liệu
    if (
        $name != "" &&
        is_numeric($price) &&
        $price > 0 &&
        filter_var($link, FILTER_VALIDATE_URL)
    ) {

        // Khởi tạo SESSION nếu chưa tồn tại
        if (!isset($_SESSION["products"]) || !is_array($_SESSION["products"])) {
            $_SESSION["products"] = [];
        }

        // Tạo mảng sản phẩm mới
        $new_product = [
            "name" => $name,
            "price" => (float)$price,
            "link" => $link,
            // "image" => "https://placehold.co/400x400?text=New+Product"
            "image" => $link
        ];

        // Thêm sản phẩm vào SESSION
        $_SESSION["products"][] = $new_product;

        // Quay lại trang chủ
        header("Location: trangchu.php");
        exit();

    } else {
        echo "Thông tin sản phẩm không hợp lệ!";
    }

} else {
    header("Location: trangchu.php");
    exit();
}
?>
