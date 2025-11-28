<?php
// report_lost.php
include 'db.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // collect form data (basic)
    $user_name = trim($_POST['user_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $item_name = trim($_POST['item_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $unique_marks = trim($_POST['unique_marks'] ?? '');
    $category_id = intval($_POST['category_id'] ?? 0);
    $location_id = intval($_POST['location_id'] ?? 0);
    $report_date = $_POST['report_date'] ?? date('Y-m-d');

    if (!$user_name || !$item_name || !$category_id || !$location_id) {
        $errors[] = "Please fill required fields (Name, Item name, Category, Location).";
    }

    if (empty($errors)) {
        // ensure user exists or insert
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ? OR (name = ? AND phone = ?)");
        $stmt->bind_param("sss", $email, $user_name, $phone);
        $stmt->execute();
        $stmt->bind_result($user_id);
        if ($stmt->fetch()) {
            $stmt->close();
        } else {
            $stmt->close();
            $stmt = $conn->prepare("INSERT INTO users (name, phone, email) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $user_name, $phone, $email);
            $stmt->execute();
            $user_id = $stmt->insert_id;
            $stmt->close();
        }

        // insert item
        $stmt = $conn->prepare("INSERT INTO items (item_name, description, unique_marks, status, category_id) VALUES (?, ?, ?, 'lost', ?)");
        $stmt->bind_param("sssi", $item_name, $description, $unique_marks, $category_id);
        $stmt->execute();
        $item_id = $stmt->insert_id;
        $stmt->close();

        // insert report
        $stmt = $conn->prepare("INSERT INTO reports (report_type, report_date, status, user_id, item_id, location_id) VALUES ('lost', ?, 'open', ?, ?, ?)");
        $stmt->bind_param("siii", $report_date, $user_id, $item_id, $location_id);
        $stmt->execute();
        $stmt->close();

        $success = "Lost item reported successfully.";
    }
}

// fetch categories and locations
$cats = $conn->query("SELECT category_id, category_name FROM categories ORDER BY category_name");
$loci = $conn->query("SELECT location_id, location_name FROM locations ORDER BY location_name");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Report Lost Item</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Report Lost Item</h1>
    <nav><a href="index.php">Home</a> | <a href="view_reports.php">View Reports</a></nav>

    <?php if ($errors): ?>
        <div class="error"><?=implode('<br>', $errors)?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="success"><?=$success?></div>
    <?php endif; ?>

    <form method="post" action="report_lost.php">
        <h3>Your Details</h3>
        <label>Name*<br><input type="text" name="user_name" required></label><br>
        <label>Phone<br><input type="text" name="phone"></label><br>
        <label>Email<br><input type="email" name="email"></label><br>

        <h3>Item Details</h3>
        <label>Item Name*<br><input type="text" name="item_name" required></label><br>
        <label>Category*<br>
            <select name="category_id" required>
                <option value="">-- Select Category --</option>
                <?php while ($c = $cats->fetch_assoc()): ?>
                    <option value="<?=$c['category_id']?>"><?=htmlspecialchars($c['category_name'])?></option>
                <?php endwhile; ?>
            </select>
        </label><br>
        <label>Description<br><textarea name="description"></textarea></label><br>
        <label>Unique Marks<br><input type="text" name="unique_marks"></label><br>
        <label>Location Found / Lost*<br>
            <select name="location_id" required>
                <option value="">-- Select Location --</option>
                <?php while ($l = $loci->fetch_assoc()): ?>
                    <option value="<?=$l['location_id']?>"><?=htmlspecialchars($l['location_name'])?></option>
                <?php endwhile; ?>
            </select>
        </label><br>
        <label>Report Date<br><input type="date" name="report_date" value="<?=date('Y-m-d')?>"></label><br><br>

        <button type="submit">Submit Lost Report</button>
    </form>
</div>
</body>
</html>
