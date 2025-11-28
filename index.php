<?php
// index.php
include 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Lost & Found | Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Lost & Found Item Management System</h1>
    <nav>
        <a href="index.php">Home</a> |
        <a href="report_lost.php">Report Lost Item</a> |
        <a href="report_found.php">Report Found Item</a> |
        <a href="view_reports.php">View Reports</a>
    </nav>

    <section class="dashboard">
        <h2>Recent Reports</h2>
        <table>
            <thead>
                <tr>
                    <th>Report ID</th>
                    <th>Type</th>
                    <th>Item</th>
                    <th>Location</th>
                    <th>Report Date</th>
                    <th>Status</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $sql = "SELECT r.report_id, r.report_type, i.item_name, l.location_name, r.report_date, r.status
                    FROM reports r
                    JOIN items i ON r.item_id = i.item_id
                    JOIN locations l ON r.location_id = l.location_id
                    ORDER BY r.created_at DESC
                    LIMIT 8";
            $res = $conn->query($sql);
            while ($row = $res->fetch_assoc()) {
                echo "<tr>";
                echo "<td>{$row['report_id']}</td>";
                echo "<td>" . ucfirst($row['report_type']) . "</td>";
                echo "<td>" . htmlspecialchars($row['item_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['location_name']) . "</td>";
                echo "<td>{$row['report_date']}</td>";
                echo "<td>{$row['status']}</td>";
                echo "<td><a href='item_details.php?id={$row['report_id']}'>View</a></td>";
                echo "</tr>";
            }
            ?>
            </tbody>
        </table>
    </section>

    <footer>
        <p>&copy; <?=date('Y')?> Lost & Found System</p>
    </footer>
</div>
</body>
</html>
