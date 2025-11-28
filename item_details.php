<?php
// item_details.php
include 'db.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    die("Invalid report id.");
}

$sql = "SELECT r.*, i.item_name, i.description, i.unique_marks, i.status AS item_status,
               c.category_name, l.location_name, u.name AS reporter, u.phone, u.email
        FROM reports r
        JOIN items i ON r.item_id = i.item_id
        LEFT JOIN categories c ON i.category_id = c.category_id
        LEFT JOIN locations l ON r.location_id = l.location_id
        LEFT JOIN users u ON r.user_id = u.user_id
        WHERE r.report_id = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$rec = $res->fetch_assoc();
if (!$rec) die("Report not found.");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Report Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Report Details (ID: <?=$rec['report_id']?>)</h1>
    <nav><a href="index.php">Home</a> | <a href="view_reports.php">Back to Reports</a></nav>

    <div class="detail-box">
        <h3>Item</h3>
        <p><strong>Name:</strong> <?=htmlspecialchars($rec['item_name'])?></p>
        <p><strong>Category:</strong> <?=htmlspecialchars($rec['category_name'])?></p>
        <p><strong>Description:</strong> <?=nl2br(htmlspecialchars($rec['description']))?></p>
        <p><strong>Unique Marks:</strong> <?=htmlspecialchars($rec['unique_marks'])?></p>
        <p><strong>Item Status:</strong> <?=htmlspecialchars($rec['item_status'])?></p>

        <h3>Report</h3>
        <p><strong>Type:</strong> <?=ucfirst($rec['report_type'])?></p>
        <p><strong>Date:</strong> <?=$rec['report_date']?></p>
        <p><strong>Report Status:</strong> <?=$rec['status']?></p>

        <h3>Location & Reporter</h3>
        <p><strong>Location:</strong> <?=htmlspecialchars($rec['location_name'])?></p>
        <p><strong>Reporter:</strong> <?=htmlspecialchars($rec['reporter'])?></p>
        <p><strong>Phone:</strong> <?=htmlspecialchars($rec['phone'])?></p>
        <p><strong>Email:</strong> <?=htmlspecialchars($rec['email'])?></p>
    </div>
</div>
</body>
</html>
