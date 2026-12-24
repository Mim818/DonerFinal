<?php
session_start();
require_once "../model/donorModel.php";

$donor = null;
if (isset($_SESSION["user_id"]) && ($_SESSION["role"] ?? "") === "donor") {
    $donor = getDonor($_SESSION["user_id"]);
}
if (!$donor) {
    header("Location: login.php");
    exit();
}
$requests = getOpenRequests($donor);
$notifications = getNotifications($donor["user_id"]);
$unread = 0;
foreach ($notifications as $n) {
    if (!$n["is_read"]) {
        $unread++;
    }
}
$page = basename($_SERVER["PHP_SELF"]);
$menu = ["donor_dashboard.php" => "Dashboard", "donor_requests.php" => "Blood Requests",
         "donation_history.php" => "Donation History", "profile.php" => "My Profile"];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor | Blood Donor Finder</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="with-sidebar">
<aside class="sidebar">
    <a class="brand" href="donor_dashboard.php"><span class="brand-icon">&#129656;</span>Blood Donor Finder</a>
    <nav>
        <?php foreach ($menu as $file => $label): ?>
            <a class="side-link <?php if ($page === $file) echo 'active'; ?>" href="<?php echo $file; ?>"><?php echo $label; ?></a>
        <?php endforeach; ?>
    </nav>
    <div class="side-user">
        <div><b><?php echo htmlspecialchars($donor["name"]); ?></b><small>Donor</small></div>
        <a class="logout" href="../controller/donorController.php?action=logout">Logout</a>
    </div>
</aside>
<div class="page">
    <div style="display:flex; justify-content:flex-end;">
        <div class="bell-wrap">
            <button class="bell" id="bellBtn" type="button">&#128276;<?php if ($unread) echo "<i>$unread</i>"; ?></button>
            <div class="notif-panel" id="notifPanel">
                <h4>Notifications</h4>
                <?php foreach ($notifications as $n): ?>
                    <div class="notif-item"><b><?php echo htmlspecialchars($n["message"]); ?></b><small><?php echo $n["created_at"]; ?></small></div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
