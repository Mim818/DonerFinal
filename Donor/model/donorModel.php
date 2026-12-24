<?php
require_once "db.php";

// run one prepared query and give back the statement
function runQuery($conn, $sql, $types, $values)
{
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, $types, ...$values);
    mysqli_stmt_execute($stmt);
    return $stmt;
}

// SELECT: return all rows as an array
function getRows($sql, $types, $values)
{
    $conn = connectDB();
    $stmt = runQuery($conn, $sql, $types, $values);
    $result = mysqli_stmt_get_result($stmt);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $rows;
}

// INSERT / UPDATE: return how many rows changed
function changeRows($sql, $types, $values)
{
    $conn = connectDB();
    $stmt = runQuery($conn, $sql, $types, $values);
    $count = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $count;
}

function getDonor($id)
{
    $rows = getRows("SELECT * FROM users WHERE user_id = ? AND role = 'donor' AND status = 'active'", "i", [$id]);
    return $rows[0] ?? null;
}

function updateAvailability($id, $available)
{
    changeRows("UPDATE users SET is_available = ? WHERE user_id = ?", "ii", [$available, $id]);
}

function getOpenRequests($donor)
{
    changeRows("UPDATE blood_requests SET status = 'expired' WHERE status = ? AND needed_by < NOW()", "s", ["open"]);
    return getRows("SELECT * FROM blood_requests WHERE status = 'open' AND blood_group = ?
        AND (target_donor_id = ? OR (target_donor_id IS NULL AND area = ?))
        AND request_id NOT IN (SELECT request_id FROM declined_requests WHERE donor_id = ?)
        ORDER BY FIELD(urgency, 'high', 'medium', 'low'), needed_by",
        "sisi", [$donor["blood_group"], $donor["user_id"], $donor["area"], $donor["user_id"]]);
}

function getAcceptedRequests($id)
{
    return getRows("SELECT r.*, u.name, u.phone FROM blood_requests r JOIN users u ON u.user_id = r.recipient_id
        WHERE r.accepted_by = ? AND r.status = 'accepted'", "i", [$id]);
}

function countAnswered($id)
{
    return count(getRows("SELECT request_id FROM blood_requests WHERE accepted_by = ?", "i", [$id]));
}

function acceptRequest($donor, $request)
{
    // status = 'open' stops two donors from accepting the same request
    $count = changeRows("UPDATE blood_requests SET status = 'accepted', accepted_by = ? WHERE request_id = ? AND status = 'open'",
        "ii", [$donor["user_id"], $request["request_id"]]);
    if ($count !== 1) {
        return false;
    }
    addNotification($request["recipient_id"], $donor["name"] . " accepted your blood request");
    return true;
}

function declineRequest($requestId, $donorId)
{
    changeRows("INSERT IGNORE INTO declined_requests (request_id, donor_id) VALUES (?, ?)", "ii", [$requestId, $donorId]);
}

function getDonations($id)
{
    return getRows("SELECT d.*, s.name AS verifier FROM donations d LEFT JOIN users s ON s.user_id = d.verified_by
        WHERE d.donor_id = ? ORDER BY d.donation_date DESC", "i", [$id]);
}

function donationExists($id, $date)
{
    return count(getRows("SELECT donation_id FROM donations WHERE donor_id = ? AND donation_date = ? AND status <> 'rejected'",
        "is", [$id, $date])) > 0;
}

function addDonation($donor, $date, $hospital)
{
    $count = changeRows("INSERT INTO donations (donor_id, donation_date, hospital_name) VALUES (?, ?, ?)",
        "iss", [$donor["user_id"], $date, $hospital]);
    foreach (getRows("SELECT user_id FROM users WHERE role = ? AND status = 'active'", "s", ["staff"]) as $staff) {
        addNotification($staff["user_id"], "New donation from " . $donor["name"] . " is waiting for verification");
    }
    return $count === 1;
}

function addNotification($userId, $message)
{
    changeRows("INSERT INTO notifications (user_id, message) VALUES (?, ?)", "is", [$userId, $message]);
}

function getNotifications($id)
{
    return getRows("SELECT * FROM notifications WHERE user_id = ? ORDER BY notification_id DESC LIMIT 6", "i", [$id]);
}

function markNotificationsRead($id)
{
    changeRows("UPDATE notifications SET is_read = 1 WHERE user_id = ?", "i", [$id]);
}

// donor can donate 3 months after the last donation
function getNextDate($donor)
{
    $last = $donor["last_donated"];
    foreach (getDonations($donor["user_id"]) as $d) {
        if ($d["status"] === "verified" && $d["donation_date"] > $last) {
            $last = $d["donation_date"];
        }
    }
    $next = $last ? date("Y-m-d", strtotime($last . " +3 months")) : date("Y-m-d");
    return ["last" => $last, "next" => $next, "eligible" => $next <= date("Y-m-d")];
}

function hospitalList()
{
    return ["City Care Hospital", "Green Life Clinic", "Popular Diagnostic", "Square Hospital",
            "Mirpur General Hospital", "Community Blood Camp, Mirpur"];
}
?>
