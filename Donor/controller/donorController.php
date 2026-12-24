<?php
session_start();
require_once "../model/donorModel.php";

// Logout
if (($_GET["action"] ?? "") === "logout") {
    $_SESSION = [];
    session_destroy();
    header("Location: ../view/login.php");
    exit();
}

// send the answer of an AJAX request
function sendJson($ok, $message)
{
    header("Content-Type: application/json");
    echo json_encode(["ok" => $ok, "message" => $message]);
    exit();
}

$donor = null;
if (isset($_SESSION["user_id"]) && ($_SESSION["role"] ?? "") === "donor") {
    $donor = getDonor($_SESSION["user_id"]);
}
if (!$donor) {
    header("Location: ../view/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    // ---------- AVAILABILITY (AJAX) ----------
    if ($action === "availability") {
        $available = ($_POST["available"] ?? "") === "1" ? 1 : 0;
        updateAvailability($donor["user_id"], $available);
        sendJson(true, $available ? "You are now available" : "You are now not available");
    }

    // ---------- ACCEPT or DECLINE (AJAX) ----------
    if ($action === "accept" || $action === "decline") {
        $id = (int)($_POST["id"] ?? 0);
        $request = null;
        foreach (getOpenRequests($donor) as $r) {
            if ((int)$r["request_id"] === $id) {
                $request = $r;
            }
        }
        if (!$request) {
            sendJson(false, "This request is no longer available");
        }
        if ($action === "decline") {
            declineRequest($id, $donor["user_id"]);
            sendJson(true, "Request declined");
        }
        if (!$donor["is_available"]) {
            sendJson(false, "Turn on availability first");
        }
        if (!getNextDate($donor)["eligible"]) {
            sendJson(false, "You are not eligible to donate yet");
        }
        if (!acceptRequest($donor, $request)) {
            sendJson(false, "Another donor already accepted it");
        }
        sendJson(true, "Request accepted");
    }

    if ($action === "read") {
        markNotificationsRead($donor["user_id"]);
        sendJson(true, "");
    }

    // ---------- ADD DONATION (form) ----------
    if ($action === "add") {
        $date = trim($_POST["donation_date"] ?? "");
        $hospital = trim($_POST["hospital"] ?? "");
        $errors = [];

        if ($date === "") {
            $errors[] = "Donation date cannot be empty.";
        } elseif (!preg_match("/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/", $date, $p) || !checkdate($p[2], $p[3], $p[1])) {
            $errors[] = "Enter a valid date.";
        } elseif ($date > date("Y-m-d")) {
            $errors[] = "Date cannot be in the future.";
        } elseif (donationExists($donor["user_id"], $date)) {
            $errors[] = "A donation on this date already exists.";
        }
        if (!in_array($hospital, hospitalList())) {
            $errors[] = "Please select a hospital or camp.";
        }

        if (!empty($errors)) {
            $_SESSION["errors"] = $errors;
        } elseif (addDonation($donor, $date, $hospital)) {
            $_SESSION["success"] = "Donation added successfully!";
            setcookie("last_hospital", $hospital, time() + (7 * 24 * 60 * 60), "/"); // cookie
        } else {
            $_SESSION["errors"] = ["Could not save the donation."];
        }
    }
}
header("Location: ../view/donation_history.php");
exit();
?>
