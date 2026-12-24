<div class="list-row">
    <div class="blood-badge"><?php echo htmlspecialchars($r["blood_group"]); ?></div>
    <div class="grow">
        <b><?php echo htmlspecialchars($r["hospital_name"] . " (" . $r["area"] . ")"); ?></b>
        <small><?php echo (int)$r["units"]; ?> unit(s), needed by <?php echo date("d M, h:i A", strtotime($r["needed_by"])); ?></small>
    </div>
    <span class="chip chip-<?php echo $r["urgency"]; ?>"><?php echo ucfirst($r["urgency"]); ?></span>
    <span class="chip chip-blue"><?php echo $r["target_donor_id"] ? "Direct to you" : "Area-wide"; ?></span>
    <button class="btn small request-btn" data-action="accept" data-id="<?php echo (int)$r["request_id"]; ?>">Accept</button>
    <button class="btn light small request-btn" data-action="decline" data-id="<?php echo (int)$r["request_id"]; ?>">Decline</button>
</div>
