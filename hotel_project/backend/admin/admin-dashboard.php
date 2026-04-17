<?php
require_once '../config.php';

if (!isAdmin()) {
    header("Location: ../../x.html");
    exit();
}

$stmt = $pdo->query("
    SELECT b.*, u.first_name, u.last_name, u.email, r.room_name 
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN rooms r ON b.room_id = r.id
    ORDER BY b.created_at DESC
");
$bookings = $stmt->fetchAll();

$users = $pdo->query("SELECT id, first_name, last_name, email, role FROM users")->fetchAll();

$rooms = $pdo->query("SELECT * FROM rooms")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - AURUM</title>
    <style>
        body { font-family: Arial, sans-serif; background: #1A1410; color: #FAF6EF; margin: 0; padding: 20px; }
        .container { max-width: 1400px; margin: 0 auto; }
        h1 { color: #C9A84C; }
        h2 { color: #E8C97A; margin-top: 40px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 40px; background: rgba(255,255,255,0.05); }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid rgba(201,168,76,0.2); }
        th { color: #C9A84C; }
        .logout-btn { background: #C9A84C; color: #1A1410; padding: 10px 20px; text-decoration: none; display: inline-block; margin-bottom: 20px; border-radius: 5px; }
        .logout-btn:hover { background: #E8C97A; }
    </style>
</head>
<body>
<div class="container">
    <h1>🏨 AURUM Admin Dashboard</h1>
    <a href="../logout.php" class="logout-btn">🚪 Logout</a>
    
    <h2>📋 All Bookings</h2>
    <table>
        <tr><th>Ref</th><th>Guest</th><th>Room</th><th>Check In</th><th>Check Out</th><th>Total</th><th>Status</th></tr>
        <?php foreach ($bookings as $b): ?>
        <tr>
            <td><?= htmlspecialchars($b['booking_ref']) ?></td>
            <td><?= htmlspecialchars($b['first_name'] . ' ' . $b['last_name']) ?></td>
            <td><?= htmlspecialchars($b['room_name']) ?></td>
            <td><?= htmlspecialchars($b['check_in']) ?></td>
            <td><?= htmlspecialchars($b['check_out']) ?></td>
            <td>$<?= number_format($b['total_price']) ?></td>
            <td><?= htmlspecialchars($b['status']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    
    <h2>👥 Users</h2>
    <table>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['first_name'] . ' ' . $u['last_name']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= $u['role'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    
    <h2>🛏️ Rooms</h2>
    <table>
        <tr><th>ID</th><th>Name</th><th>Type</th><th>Price/Night</th></tr>
        <?php foreach ($rooms as $r): ?>
        <tr>
            <td><?= $r['id'] ?></td>
            <td><?= htmlspecialchars($r['room_name']) ?></td>
            <td><?= $r['room_type'] ?></td>
            <td>$<?= number_format($r['price_per_night']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>