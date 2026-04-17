<?php
require_once 'config.php';

// استقبال البيانات من الـ POST
$user_id = $_POST['user_id'] ?? 1; // مؤقتاً user_id = 1
$room_name = $_POST['room_name'] ?? '';
$check_in = $_POST['check_in'] ?? '';
$check_out = $_POST['check_out'] ?? '';
$guests = $_POST['guests'] ?? 1;
$total_price = $_POST['total_price'] ?? 0;
$special_requests = $_POST['special_requests'] ?? '';

// التحقق من البيانات
if (empty($room_name) || empty($check_in) || empty($check_out)) {
    echo json_encode(['error' => 'Missing required fields']);
    exit();
}

// جلب room_id من اسم الغرفة
$stmt = $pdo->prepare("SELECT id FROM rooms WHERE room_name = ?");
$stmt->execute([$room_name]);
$room = $stmt->fetch();

if (!$room) {
    echo json_encode(['error' => 'Room not found: ' . $room_name]);
    exit();
}

// إنشاء رقم حجز فريد
$booking_ref = 'AUR-' . strtoupper(uniqid());

// إدراج الحجز في قاعدة البيانات
$stmt = $pdo->prepare("INSERT INTO bookings (user_id, room_id, check_in, check_out, guests, total_price, special_requests, booking_ref, status) 
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'confirmed')");

$result = $stmt->execute([$user_id, $room['id'], $check_in, $check_out, $guests, $total_price, $special_requests, $booking_ref]);

if ($result) {
    echo json_encode(['success' => true, 'booking_ref' => $booking_ref]);
} else {
    echo json_encode(['error' => 'Failed to save booking']);
}
exit();
?>