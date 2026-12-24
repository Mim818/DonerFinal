<?php
require_once "header.php";
$donations = getDonations($donor["user_id"]);
$status = getNextDate($donor);
$lastHospital = $_COOKIE["last_hospital"] ?? "";
?>
<div class="page-head"><div><h1>Donation History</h1><p>Every donation you have made and its verification status.</p></div></div>
<?php
if (isset($_SESSION["errors"])) {
    foreach ($_SESSION["errors"] as $error) {
        echo "<p style='color:red;'>" . htmlspecialchars($error) . "</p>";
    }
    unset($_SESSION["errors"]);
}
if (isset($_SESSION["success"])) {
    echo "<p style='color:green;'>" . htmlspecialchars($_SESSION["success"]) . "</p>";
    unset($_SESSION["success"]);
}
?>
<div class="kpi-grid">
    <div class="card kpi"><span>Total donations</span><b><?php echo count($donations); ?></b></div>
    <div class="card kpi"><span>Last donation</span><b><?php echo $status["last"] ?: "None"; ?></b></div>
    <div class="card kpi"><span>Next eligible date</span><b><?php echo $status["eligible"] ? "Eligible now" : $status["next"]; ?></b></div>
</div>
<div class="two-col">
    <div class="card">
        <h3>Past donations</h3>
        <div class="table-wrap">
            <table class="data-table">
                <tr><th>Date</th><th>Hospital</th><th>Verified by</th><th>Status</th></tr>
                <?php foreach ($donations as $d): ?>
                    <tr>
                        <td><?php echo $d["donation_date"]; ?></td>
                        <td><?php echo htmlspecialchars($d["hospital_name"]); ?></td>
                        <td><?php echo htmlspecialchars($d["verifier"] ?? "-"); ?></td>
                        <td><?php echo $d["status"]; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
    <div class="card">
        <h3>Add a past donation</h3>
        <form id="donationForm" action="../controller/donorController.php" method="POST" novalidate>
            <input type="hidden" name="action" value="add">
            <div class="form-group">
                Donation date:
                <input type="date" name="donation_date" max="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="form-group">
                Hospital or camp:
                <select name="hospital">
                    <option value="">-- Select --</option>
                    <?php foreach (hospitalList() as $h): ?>
                        <option <?php if ($h === $lastHospital) echo "selected"; ?>><?php echo htmlspecialchars($h); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <p class="field-error" id="formError"></p>
            <button type="submit" class="btn full">Add donation</button>
        </form>
    </div>
</div>
<?php require_once "footer.php"; ?>
