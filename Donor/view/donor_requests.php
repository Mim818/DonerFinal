<?php
require_once "header.php";
$tab = $_GET["tab"] ?? "all";
$tabs = ["all" => "All", "direct" => "Direct to me", "area" => "Area-wide"];
$accepted = getAcceptedRequests($donor["user_id"]);
$count = ["all" => 0, "direct" => 0, "area" => 0];
foreach ($requests as $r) {
    $count["all"]++;
    $count[$r["target_donor_id"] ? "direct" : "area"]++;
}
?>
<div class="page-head"><div><h1>Blood Requests</h1><p>Most urgent first.</p></div></div>
<div class="tabs">
    <?php foreach ($tabs as $key => $label): ?>
        <a class="tab <?php if ($tab === $key) echo 'active'; ?>" href="donor_requests.php?tab=<?php echo $key; ?>"><?php echo $label . " (" . $count[$key] . ")"; ?></a>
    <?php endforeach; ?>
</div>
<div class="card" style="margin-bottom:20px;">
    <h3>Open requests</h3>
    <?php
    $shown = 0;
    foreach ($requests as $r) {
        if ($tab === "direct" && !$r["target_donor_id"]) continue;
        if ($tab === "area" && $r["target_donor_id"]) continue;
        include "request_row.php";
        $shown++;
    }
    if ($shown === 0) echo "<p class='muted'>No open requests here.</p>";
    ?>
</div>
<div class="card">
    <h3>Accepted by you</h3>
    <?php foreach ($accepted as $a): ?>
        <div class="list-row">
            <div class="blood-badge"><?php echo htmlspecialchars($a["blood_group"]); ?></div>
            <div class="grow"><b><?php echo htmlspecialchars($a["hospital_name"]); ?></b><small>Recipient: <?php echo htmlspecialchars($a["name"] . ", " . $a["phone"]); ?></small></div>
            <a class="btn small" href="tel:<?php echo htmlspecialchars($a["phone"]); ?>">Call recipient</a>
        </div>
    <?php endforeach; ?>
    <?php if (empty($accepted)) echo "<p class='muted'>You have not accepted any requests yet.</p>"; ?>
</div>
<?php require_once "footer.php"; ?>
