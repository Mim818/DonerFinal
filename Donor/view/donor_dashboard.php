<?php
require_once "header.php";
$donations = getDonations($donor["user_id"]);
$status = getNextDate($donor);
?>
<div class="page-head">
    <div>
        <h1>Hello, <?php echo htmlspecialchars($donor["name"]); ?></h1>
        <p>You are helping save lives in <?php echo htmlspecialchars($donor["area"]); ?>.</p>
    </div>
    <div class="switch-row" style="gap:12px;">
        <b>Available to donate</b>
        <label class="switch"><input type="checkbox" id="availToggle" <?php if ($donor["is_available"]) echo "checked"; ?>><span class="slider"></span></label>
    </div>
</div>
<div class="kpi-grid">
    <div class="card kpi"><span>Blood group</span><b><?php echo htmlspecialchars($donor["blood_group"]); ?></b></div>
    <div class="card kpi"><span>Total donations</span><b><?php echo count($donations); ?></b><small>Last: <?php echo $status["last"] ?: "None"; ?></small></div>
    <div class="card kpi"><span>Eligibility</span><b><?php echo $status["eligible"] ? "Eligible now" : "Not yet"; ?></b><small><?php echo $status["next"]; ?></small></div>
    <div class="card kpi"><span>Requests answered</span><b><?php echo countAnswered($donor["user_id"]); ?></b></div>
</div>
<div class="card" style="margin-bottom:20px;">
    <h3>Matching blood requests</h3>
    <?php foreach (array_slice($requests, 0, 3) as $r) include "request_row.php"; ?>
    <?php if (empty($requests)) echo "<p class='muted'>No open requests right now.</p>"; ?>
</div>
<div class="card">
    <h3>Donation history</h3>
    <?php foreach (array_slice($donations, 0, 3) as $d): ?>
        <div class="timeline-item"><b><?php echo $d["donation_date"]; ?></b><span><?php echo htmlspecialchars($d["hospital_name"]); ?> (<?php echo $d["status"]; ?>)</span></div>
    <?php endforeach; ?>
</div>
<?php require_once "footer.php"; ?>
