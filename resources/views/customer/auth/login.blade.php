<?php
session_start();

/* =========================
   AJAX BACKEND HANDLER
=========================*/
if (isset($_POST['action'])) {

    // SEND OTP
    if ($_POST['action'] === 'send_otp') {
        $mobile = $_POST['mobile'] ?? '';

        if (strlen($mobile) !== 10) {
            echo json_encode(['status' => 'error']);
            exit;
        }

        // Generate 6 digit OTP
        $otp = rand(100000, 999999);

        // Store in session (for demo)
        $_SESSION['otp'] = $otp;
        $_SESSION['mobile'] = $mobile;

        // 🔴 Here you can integrate SMS API
        // example: sendSMS($mobile, $otp);

        echo json_encode([
            'status' => 'sent',
            'otp' => $otp // remove this in production
        ]);
        exit;
    }

    // VERIFY OTP
    if ($_POST['action'] === 'verify_otp') {
        $userOtp = $_POST['otp'] ?? '';

        if ($userOtp == ($_SESSION['otp'] ?? '')) {
            unset($_SESSION['otp']);

            echo json_encode([
                'status' => 'verified',
                'redirect' => 'dashboard.php'
            ]);
        } else {
            echo json_encode(['status' => 'invalid']);
        }
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>FreshMart Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}
body {
    margin: 0;
    background: linear-gradient(135deg, #1ea64b, #2ecc71);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}
.app {
    width: 360px;
    height: 640px;
    background: #fff;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
}
.header {
    background: #22b455;
    color: #fff;
    padding: 40px 20px;
    text-align: center;
}
.card { padding: 20px; }
label { font-size: 14px; color: #444; }
input {
    width: 100%;
    padding: 12px;
    margin-top: 8px;
    border-radius: 8px;
    border: 1px solid #ddd;
}
button {
    width: 100%;
    margin-top: 20px;
    padding: 12px;
    border-radius: 10px;
    border: none;
    background: #b8e6a3;
    font-weight: bold;
    cursor: pointer;
}
button:disabled { opacity: .5; cursor: not-allowed; }
.otp { display: flex; gap: 8px; margin-top: 10px; }
.otp input { text-align: center; font-size: 18px; }
.link {
    display: block;
    margin-top: 12px;
    text-align: center;
    font-size: 13px;
    cursor: pointer;
}
.success {
    text-align: center;
    font-size: 18px;
    color: green;
    margin-top: 50px;
}
.step { display: none; }
.step.active { display: block; }
</style>
</head>

<body>

<div class="app">

    <div class="header">
        <h2>FreshMart</h2>
        <p>Fresh Groceries & Dry Fruits</p>
    </div>

    <!-- STEP 1 -->
    <div class="card step active" id="step1">
        <label>Mobile Number</label>
        <input type="text" id="mobile" maxlength="10" placeholder="Enter 10 digit mobile number">
        <button disabled id="sendOtpBtn">Send OTP →</button>
    </div>

    <!-- STEP 2 -->
    <div class="card step" id="step2">
        <label>Mobile Number</label>
        <input type="text" id="mobilePreview" disabled>
        <button id="confirmSendOtp">Send OTP →</button>
    </div>

    <!-- STEP 3 -->
    <div class="card step" id="step3">
        <label>Enter OTP</label>
        <div class="otp">
            <input maxlength="1">
            <input maxlength="1">
            <input maxlength="1">
            <input maxlength="1">
            <input maxlength="1">
            <input maxlength="1">
        </div>
        <button disabled id="verifyBtn">Verify & Continue</button>
        <span class="link" onclick="goToStep(1)">Change mobile number</span>
    </div>

    <!-- STEP 4 -->
    <div class="card step" id="step4">
        <div class="success">✅ OTP Verified Successfully</div>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
const sendOtpBtn = document.getElementById("sendOtpBtn");
const confirmSendOtp = document.getElementById("confirmSendOtp");
const mobileInput = document.getElementById("mobile");
const mobilePreview = document.getElementById("mobilePreview");
const otpInputs = document.querySelectorAll(".otp input");
const verifyBtn = document.getElementById("verifyBtn");

function goToStep(step) {
    document.querySelectorAll(".step").forEach(s => s.classList.remove("active"));
    document.getElementById("step" + step).classList.add("active");
}

// Enable button
mobileInput.addEventListener("input", () => {
    sendOtpBtn.disabled = mobileInput.value.length !== 10;
});

// STEP 1 → STEP 2
sendOtpBtn.onclick = () => {
    mobilePreview.value = mobileInput.value;
    goToStep(2);
};

// STEP 2 → SEND OTP (Laravel route)
confirmSendOtp.onclick = () => {
    $.ajax({
        url: "{{ route('customer.send.otp') }}",
        type: "POST",
        data: {
            phone: mobileInput.value,
            _token: "{{ csrf_token() }}"
        },
        success: function (res) {
            if (res.status === "sent") {
                alert("OTP Sent Successfully");
                goToStep(3);
                otpInputs[0].focus();
            } else {
                alert("Failed to send OTP");
            }
        }
    });
};

// OTP input handling
otpInputs.forEach((input, index) => {
    input.addEventListener("input", () => {
        if (input.value && index < otpInputs.length - 1) {
            otpInputs[index + 1].focus();
        }
        verifyBtn.disabled = [...otpInputs].some(i => !i.value);
    });
});

// VERIFY OTP (Laravel route)
verifyBtn.onclick = () => {
    let otp = [...otpInputs].map(i => i.value).join('');

    $.ajax({
        url: "{{ route('customer.verify.otp') }}",
        type: "POST",
        data: {
            otp: otp,
            _token: "{{ csrf_token() }}"
        },
        success: function (res) {
            if (res.status === "verified") {
                goToStep(4);
                setTimeout(() => {
                    window.location.href = res.redirect;
                }, 1200);
            } else {
                alert("Invalid OTP");
            }
        }
    });
};
</script>

</body>
</html>
