<?php
$usernamePrefill = $_GET['username'] ?? '';
?>

<!-- forgot_password.html (MINIMAL CHANGE ONLY) -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <style>
        /* UNCHANGED STYLES */
        *{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
        body{min-height:100vh;display:flex;justify-content:center;align-items:center;
        background:url('train-station.png') no-repeat center center fixed;background-size:cover;padding:20px}
        .login-box{background:white;padding:40px;border-radius:10px;
        box-shadow:0 5px 20px rgba(0,0,0,0.3);width:100%;max-width:400px}
        h2{text-align:center;margin-bottom:30px;color:#333}
        .input-box{margin-bottom:20px}
        .input-box input{width:100%;padding:12px;border:1px solid #ddd;border-radius:5px;font-size:16px}
        .input-box input:focus{outline:none;border-color:#4a90e2}
        .login-btn{width:100%;padding:12px;background:#4a90e2;color:white;border:none;
        border-radius:5px;font-size:16px;cursor:pointer;margin-bottom:15px}
        .login-btn:hover{background:#3a7bc8}
        .timer{text-align:center;font-size:14px;color:#555;margin-bottom:10px}
        .resend{text-align:center;font-size:14px}
        .resend button{background:none;border:none;color:#4a90e2;cursor:pointer}
        .resend button:disabled{color:gray;cursor:not-allowed}
        .back{text-align:center;margin-top:15px;font-size:14px}
        .back a{color:#4a90e2;text-decoration:none}
    </style>
</head>
<body>

<div class="login-box">
    <h2>Forgot Password</h2>

    <!-- STEP 1: Username (CHANGED) -->
    <div class="input-box">
        <input type="text" id="username"
       value="<?= htmlspecialchars($usernamePrefill) ?>"
       placeholder="Username">

    </div>

    <button class="login-btn" onclick="sendOTP()">Send OTP</button>

    <!-- STEP 2: OTP (UNCHANGED) -->
    <div id="otpSection" style="display:none;">
        <div class="input-box">
            <input type="text" id="otp" placeholder="Enter OTP">
        </div>

        <div class="timer" id="timerText"></div>

        <button class="login-btn" onclick="verifyOTP()">Verify OTP</button>

        <div class="resend">
            <button id="resendBtn" onclick="resendOTP()" disabled>Resend OTP</button>
        </div>
    </div>

    <div class="back">
        <a href="login.php">Back to Login</a>
    </div>
</div>

<script>
let timer;
let timeLeft = 300;

function sendOTP() {
    const username = document.getElementById('username').value;

    if (username === '') {
        alert('Please enter Username');
        return;
    }

    fetch('forgot_password_action.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'username=' + encodeURIComponent(username)
    })
    .then(res => res.text())
    .then(data => {
console.log("RAW:", data);
console.log("TRIMMED:", data.trim());
        if (data.trim() === "OTP sent") {
            alert("OTP sent to your registered Gmail");
            document.getElementById('otpSection').style.display = "block";
            startTimer();
        } else {
            alert(data);
        }
    })
    .catch(err => {
        alert("Server error");
        console.error(err);
    });
}

function startTimer() {
    timeLeft = 300;
    document.getElementById('resendBtn').disabled = true;

    timer = setInterval(() => {
        let minutes = Math.floor(timeLeft / 60);
        let seconds = timeLeft % 60;

        document.getElementById('timerText').innerText =
            `OTP expires in ${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;

        if (timeLeft <= 0) {
            clearInterval(timer);
            document.getElementById('timerText').innerText = "OTP expired";
            document.getElementById('resendBtn').disabled = false;
        }
        timeLeft--;
    }, 1000);
}

function resendOTP() {
    clearInterval(timer);
    sendOTP();
}


function verifyOTP() {
    const username = document.getElementById('username').value;
    const otp = document.getElementById('otp').value;

    if (otp === '') {
        alert("Please enter OTP");
        return;
    }

    fetch('verify_otp.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'username=' + encodeURIComponent(username) +
              '&otp=' + encodeURIComponent(otp)
    })
    .then(res => res.text())
    .then(data => {
        if (data.trim() === "OTP verified") {
            alert("OTP verified successfully");
            window.location.href = "reset_password.php";
        } else {
            alert(data);
        }
    });
}
</script>


</body>
</html>
