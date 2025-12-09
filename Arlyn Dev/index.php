<?php
// Enable detailed error reporting for debugging (remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database config
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db   = 'activity_db';

// Connect
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle delete action first
    if (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['id'])) {
        $delete_id = intval($_POST['id']);
        $delStmt = $conn->prepare("DELETE FROM activity_log WHERE id = ?");
        if ($delStmt) {
            $delStmt->bind_param("i", $delete_id);
            $delStmt->execute();
            $delStmt->close();
        }
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $officer_name = trim($_POST['officer_name'] ?? '');
    $activity_name = trim($_POST['activity_name'] ?? '');
    $activity_description = trim($_POST['activity_description'] ?? '');

    if ($officer_name && $activity_name && $activity_description) {
        $stmt = $conn->prepare("INSERT INTO activity_log (officer_name, activity_name, activity_description) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $officer_name, $activity_name, $activity_description);
        $stmt->execute();
        $stmt->close();
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        $error = "All fields are required.";
    }
}

// Fetch all activities
$result = $conn->query("SELECT * FROM activity_log ORDER BY date_submitted DESC");
$activities = $result->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Activity Log</title>
<link rel="stylesheet" href="/Arlyn%20Dev/index.css?v=9">
</head>
<body>
    <div class="container">
        <h1>Byte's Activity Log</h1>

        <?php if(!empty($error)) echo "<p class='error'>$error</p>"; ?>

        <form id="activityForm" method="post" action="">
    <input type="text" name="officer_name" placeholder="Officer Name" required>
    <input type="text" name="activity_name" placeholder="Activity Name" required>
    <textarea name="activity_description" placeholder="Activity Description" required></textarea>
    <button type="submit">Add Activity</button>
</form>

<table id="activityTable">
    <thead>
        <tr>
            <th>Officer Name</th>
            <th>Activity Name</th>
            <th>Activity Description</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
            <?php foreach($activities as $activity): ?>
            <tr>
                <td><?= htmlspecialchars($activity['officer_name']) ?></td>
                <td><?= htmlspecialchars($activity['activity_name']) ?></td>
                <td><?= htmlspecialchars($activity['activity_description']) ?></td>
                <td><?= $activity['date_submitted'] ?></td>
                <td class="actions">
                    <form method="post" onsubmit="return confirm('Delete this activity?');" style="display:inline">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($activity['id']) ?>">
                        <button type="submit" class="delete-btn">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
    </tbody>
</table>
    </div>

<script src="/Arlyn%20Dev/indexscript.js?v=6"></script>
</body>
</html>
