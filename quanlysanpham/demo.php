<?php
session_start();
// Giả lập trường hợp ở đâu đó code gán nhầm thành chuỗi "abc"
$_SESSION["products"] = "abc";
echo "<h3>1. Nếu CHỈ dùng isset():</h3>";
// if (isset($_SESSION["products"])) {
//     // isset() trả về TRUE vì "abc" khác NULL
//     // Nhưng khi chạy foreach sẽ báo lỗi: Warning: foreach() argument must be of type array|object, string given
//     foreach ($_SESSION["products"] as $item) {
//         echo $item . "<br>";
//     }
// }

echo "<hr>";

echo "<h3>2. Khi kết hợp isset() VÀ is_array():</h3>";
if (isset($_SESSION["products"]) && is_array($_SESSION["products"])) {
    foreach ($_SESSION["products"] as $item) {
        echo $item . "<br>";
    }
} else {
    // is_array() trả về FALSE nên nhảy vào đây an toàn, không báo Warning
    echo "Dữ liệu không phải là mảng, hiện tại đang có kiểu: " . gettype($_SESSION["products"]);
}
?>