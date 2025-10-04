<?php
// Thông tin 9 homestay
$rooms = [
    1 => ["name" => "Homestay Biển Xanh", "images" => "1.png", "price" => "800.000 VNĐ/đêm", "desc" => "Phòng hướng biển, không gian thoáng mát."],
    2 => ["name" => "Homestay Núi Rừng", "images" => "2.png", "price" => "700.000 VNĐ/đêm", "desc" => "Khung cảnh núi non hùng vĩ."],
    3 => ["name" => "Homestay Sân Vườn", "images" => "3.png", "price" => "600.000 VNĐ/đêm", "desc" => "Có vườn cây xanh mát, BBQ ngoài trời."],
    4 => ["name" => "Homestay Hồ Bơi", "images" => "4.png", "price" => "900.000 VNĐ/đêm", "desc" => "Có hồ bơi riêng, hiện đại."],
    5 => ["name" => "Homestay Gần Chợ", "images" => "5.png", "price" => "500.000 VNĐ/đêm", "desc" => "Thuận tiện đi lại, gần trung tâm."],
    6 => ["name" => "Homestay Gia Đình", "images" => "6.png", "price" => "1.200.000 VNĐ/đêm", "desc" => "Phù hợp nhóm bạn và gia đình."],
    7 => ["name" => "Homestay View Đồi", "images" => "7.png", "price" => "650.000 VNĐ/đêm", "desc" => "Ngắm hoàng hôn và bình minh tuyệt đẹp."],
    8 => ["name" => "Homestay View Hồ Bơi", "images" => "8.png", "price" => "850.000 VNĐ/đêm", "desc" => "Rộng rãi thoáng mát có chỗ nướng bbq ngoài trời."],
    9 => ["name" => "Homestay Kiểu Châu Âu", "images" => "9.png", "price" => "1.500.000 VNĐ/đêm", "desc" => "Cảm nhận và hòa mình vào thiên nhiên."]
];
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Danh sách Homestay</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <h1>🏡 Danh sách Homestay</h1>
    </header>

    <div class="container grid">
        <?php foreach ($rooms as $id => $room): ?>
        <div class="room">
            <a href="detail.php?id=<?php echo $id; ?>">
                <img src="images/<?php echo $room['images']; ?>" alt="<?php echo $room['name']; ?>">
            </a>
            <div class="info">
                <h3><?php echo $room['name']; ?></h3>
                <p class="price"><?php echo $room['price']; ?></p>
                <p><?php echo $room['desc']; ?></p>
                <a class="btn" href="detail.php?id=<?php echo $id; ?>">Xem chi tiết</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</body>

</html>