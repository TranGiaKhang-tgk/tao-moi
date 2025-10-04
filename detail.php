<?php
// Dữ liệu 9 homestay
$rooms = [
    1 => ["name" => "Homestay Biển Xanh", "images" => "images/1.png", "price" => "800.000 VNĐ/đêm", "desc" => "Phòng hướng biển, không gian thoáng mát.", "detail" => "Đầy đủ tiện nghi: điều hòa, wifi, giường đôi lớn. View biển cực đẹp."],
    2 => ["name" => "Homestay Núi Rừng", "images" => "images/2.png", "price" => "700.000 VNĐ/đêm", "desc" => "Khung cảnh núi non hùng vĩ.", "detail" => "Không gian yên tĩnh, phù hợp nghỉ dưỡng, có khu nướng BBQ."],
    3 => ["name" => "Homestay Sân Vườn", "images" => "images/3.png", "price" => "600.000 VNĐ/đêm", "desc" => "Có vườn cây xanh mát, BBQ ngoài trời.", "detail" => "Vườn rộng, có chỗ cho trẻ em chơi, đầy đủ bếp và dụng cụ nấu ăn."],
    4 => ["name" => "Homestay Hồ Bơi", "images" => "images/4.png", "price" => "900.000 VNĐ/đêm", "desc" => "Có hồ bơi riêng, hiện đại.", "detail" => "Phòng rộng, có ban công nhìn ra hồ bơi, tivi, minibar."],
    5 => ["name" => "Homestay Gần Chợ", "images" => "images/5.png", "price" => "500.000 VNĐ/đêm", "desc" => "Thuận tiện đi lại, gần trung tâm.", "detail" => "Đi bộ 5 phút ra chợ đêm, có xe máy cho thuê, tiện di chuyển."],
    6 => ["name" => "Homestay Gia Đình", "images" => "images/6.png", "price" => "1.200.000 VNĐ/đêm", "desc" => "Phù hợp nhóm bạn và gia đình.", "detail" => "3 phòng ngủ, 1 phòng khách, bếp riêng, dành cho những gia đình đi du lịch."],
    7 => ["name" => "Homestay View Đồi", "images" => "images/7.png", "price" => "650.000 VNĐ/đêm", "desc" => "Ngắm hoàng hôn và bình minh tuyệt đẹp.", "detail" => "Ban công hướng đồi, nội thất gỗ sang trọng, có dịch vụ ăn sáng."],
    8 => ["name" => "Homestay View Hồ Bơi", "images" => "images/8.png", "price" => "850.000 VNĐ/đêm", "desc" => "Cùng gia đình sum vầy nướng bbq ngoài trời.", "detail" => "Xung quanh là những dãy núi cao trót vót, có hồ bơi, tiện ích đầy đủ."],
    9 => ["name" => "Homestay Kiểu Châu Âu", "images" => "images/9.png", "price" => "1.500.000 VNĐ/đêm", "desc" => "Cảm nhận và hòa mình vào với môi trường thiên nhiên.", "detail" => "Homestay nằm sừng sững giữa đồi, hoạt động như 1 ngôi nhà thông minh giữa núi rừng."]
];

// Lấy id phòng từ URL
$id = $_GET['id'] ?? 0;
if (!isset($rooms[$id])) {
    echo "Không tìm thấy phòng!";
    exit;
} 
$room = $rooms[$id];
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title><?php echo $room['name']; ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <h2>Chi tiết Homestay</h2>
    </header>
    <div class="detail-container">
        <img src="<?php echo $room['images']; ?>" alt="<?php echo $room['name']; ?>">
        <h1><?php echo $room['name']; ?></h1>
        <p class="price"><?php echo $room['price']; ?></p>
        <p><strong>Mô tả ngắn:</strong> <?php echo $room['desc']; ?></p>
        <p><strong>Chi tiết:</strong> <?php echo $room['detail']; ?></p>

        <a href="index.php" class="btn">⬅ Quay lại danh sách</a>
        <a href="payment.php?id=<?php echo $id; ?>" class="btn pay">Thanh toán</a>
    </div>
</body>

</html>
