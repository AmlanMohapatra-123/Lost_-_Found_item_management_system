<?php
// view_reports.php
include 'db.php';

$typeFilter = $_GET['type'] ?? '';
$cond = "";
$params = [];
if ($typeFilter === 'lost' || $typeFilter === 'found') {
    $cond = "WHERE r.report_type = ?";
    $params[] = $typeFilter;
}

$sql = "SELECT r.report_id, r.report_type, r.report_date, r.status,
               i.item_name, i.unique_marks, c.category_name, l.location_name, u.name AS reporter
        FROM reports r
        JOIN items i ON r.item_id = i.item_id
        LEFT JOIN categories c ON i.category_id = c.category_id
        LEFT JOIN locations l ON r.location_id = l.location_id
        LEFT JOIN users u ON r.user_id = u.user_id
        $cond
        ORDER BY r.created_at DESC";

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param("s", $params[0]);
}
$stmt->execute();
$res = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>View Reports</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>All Reports</h1>
    <nav><a href="index.php">Home</a> | <a href="report_lost.php">Report Lost</a> | <a href="report_found.php">Report Found</a></nav>

    <div class="filters">
        <a href="view_reports.php">All</a> |
        <a href="view_reports.php?type=lost">Lost</a> |
        <a href="view_reports.php?type=found">Found</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th><th>Type</th><th>Item</th><th>Category</th><th>Marks</th>
                <th>Location</th><th>Reporter</th><th>Date</th><th>Status</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($r = $res->fetch_assoc()): ?>
            <tr>
                <td><?=$r['report_id']?></td>
                <td><?=ucfirst($r['report_type'])?></td>
                <td><?=htmlspecialchars($r['item_name'])?></td>
                <td><?=htmlspecialchars($r['category_name'])?></td>
                <td><?=htmlspecialchars($r['unique_marks'])?></td>
                <td><?=htmlspecialchars($r['location_name'])?></td>
                <td><?=htmlspecialchars($r['reporter'])?></td>
                <td><?=$r['report_date']?></td>
                <td><?=$r['status']?></td>
                <td><a href="item_details.php?id=<?=$r['report_id']?>">View</a></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</div>
</body>
</html>
