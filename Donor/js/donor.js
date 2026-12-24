// AJAX: send data to the controller
function sendAjax(data, done) {
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "../controller/donorController.php");
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onload = function () {
        done(JSON.parse(xhr.responseText));
    };
    xhr.send(data);
}

var toggle = document.getElementById("availToggle");
if (toggle) {
    toggle.onchange = function () {
        sendAjax("action=availability&available=" + (toggle.checked ? 1 : 0), function (res) {
            alert(res.message);
        });
    };
}

document.querySelectorAll(".request-btn").forEach(function (btn) {
    btn.onclick = function () {
        sendAjax("action=" + btn.dataset.action + "&id=" + btn.dataset.id, function (res) {
            alert(res.message);
            if (res.ok) location.reload();
        });
    };
});

document.getElementById("bellBtn").onclick = function () {
    document.getElementById("notifPanel").classList.toggle("show");
    sendAjax("action=read", function () {});
};

// form validation in the browser
var form = document.getElementById("donationForm");
if (form) {
    form.onsubmit = function () {
        var error = "";
        if (form.donation_date.value === "") error = "Please choose a donation date.";
        else if (form.donation_date.value > form.donation_date.max) error = "Date cannot be in the future.";
        else if (form.hospital.value === "") error = "Please select a hospital or camp.";
        document.getElementById("formError").textContent = error;
        return error === "";
    };
}
