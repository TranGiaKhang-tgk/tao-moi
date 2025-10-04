<?php
$room_id = $_POST['room_id'] ?? '';
$amount = $_POST['amount'] ?? '';
$fullname = $_POST['fullname'] ?? '';
$email = $_POST['email'] ?? '';
$method = $_POST['method'] ?? '';

if (!$room_id || !$amount || !$fullname || !$email) {
    echo "Thiếu thông tin, vui lòng quay lại <a href='index.php'>Trang chủ</a>";
    exit;
}

$method_text = "";
switch ($method) {
    case "momo":
        $method_text = "Momo";
        break;
    case "vnpay":
        $method_text = "VNPay";
        break;
    case "bank":
        $method_text = "Chuyển khoản ngân hàng";
        break;
    default:
        $method_text = "Không xác định";
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Thanh toán thành công</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="success-container">
        <h1>Thanh toán thành công!</h1>

        <table class="info-table">
            <tr>
                <th>Thông tin</th>
                <th>Chi tiết</th>
            </tr>
            <tr>
                <td>Họ và tên</td>
                <td><?php echo htmlspecialchars($fullname); ?></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><?php echo htmlspecialchars($email); ?></td>
            </tr>
            <tr>
                <td>Số tiền</td>
                <td><?php echo $amount; ?></td>
            </tr>
            <tr>
                <td>Phương thức</td>
                <td><?php echo $method_text; ?></td>
            </tr>
        </table>

        <br>
        <a href="index.php" class="btn">Quay lại Trang chủ</a>
    </div>
</body>

</html>