<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Boy Login</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        #otpBox { display: none; }
    </style>
</head>

<body class="bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 h-screen flex items-center justify-center">

<div class="backdrop-blur-lg bg-white/20 shadow-xl rounded-2xl p-10 w-96 border border-white/30">

    <!-- Title -->
    <h2 class="text-3xl font-extrabold text-white text-center mb-6 tracking-wide">
        Delivery Boy Login (OTP)
    </h2>

    <!-- Laravel Login Form -->
    <form id="loginForm" action="#" method="POST">
        @csrf

        <!-- Phone Number -->
        <label class="text-white font-medium">Phone Number</label>
        <input type="text" id="phone" name="phone"
               class="w-full mt-1 mb-4 p-3 rounded-lg bg-white/40 text-white placeholder-white/70
                      border border-white/30 focus:ring-2 focus:ring-white outline-none"
               placeholder="Enter phone number (10 digits)" required />

        <button type="button"
                id="sendOtpBtn"
                class="w-full bg-white text-indigo-600 font-semibold py-3 rounded-lg hover:bg-gray-100 transition duration-200 shadow-lg">
            Send OTP
        </button>

        <!-- OTP Input -->
        <div id="otpBox" class="mt-6">
            <label class="text-white font-medium">Enter OTP</label>
            <input type="text" id="otp" name="otp"
                   class="w-full mt-1 p-3 rounded-lg bg-white/40 text-white placeholder-white/70
                          border border-white/30 focus:ring-2 focus:ring-white outline-none"
                   placeholder="Enter OTP">

            <button type="button"
                    id="verifyOtpBtn"
                    class="w-full mt-4 bg-green-500 text-white font-semibold py-3 rounded-lg hover:bg-green-600 transition duration-200 shadow-lg">
                Verify OTP
            </button>
        </div>

    </form>

    <!-- Footer -->
    <p class="text-center text-white/80 mt-4 text-sm">
        Don’t have an account?
        <a href="{{ route('delivery_boy.register') }}" class="underline font-semibold text-white">
            Register Here
        </a>
    </p>
</div>

<script>
    // SEND OTP USING AJAX
    $("#sendOtpBtn").click(function () {
        let phone = $("#phone").val();

        if (phone.length !== 10) {
            alert("Enter valid 10-digit phone number");
            return;
        }

        $.ajax({
            url: "{{ route('delivery_boy.send.otp') }}",
            type: "POST",
            data: {
                phone: phone,
                _token: "{{ csrf_token() }}"
            },
            success: function (res) {
                if (res.status === "sent") {
                    alert("OTP sent successfully!");
                    $("#otpBox").show();
                } else {
                    alert("Failed to send OTP");
                }
            }
        });
    });

    // VERIFY OTP USING AJAX
    $("#verifyOtpBtn").click(function () {
        let otp = $("#otp").val();

        $.ajax({
            url: "{{ route('delivery_boy.verify.otp') }}",
            type: "POST",
            data: {
                otp: otp,
                _token: "{{ csrf_token() }}"
            },
            success: function (res) {
                if (res.status === "verified") {
                    alert("OTP Verified!");

                    window.location.href = res.redirect;
                } else {
                    alert("Invalid OTP, try again");
                }
            }
        });
    });
</script>

</body>
</html>
