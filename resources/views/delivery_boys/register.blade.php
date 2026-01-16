<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Boy Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-r from-indigo-500 to-purple-600 h-screen flex items-center justify-center">

    <div class="bg-white/20 backdrop-blur-md p-10 rounded-2xl shadow-xl w-96 border border-white/30">

        <h2 class="text-3xl text-center font-bold text-white mb-6">Delivery Boy Registration</h2>

        <form id="vendorForm" class="space-y-4">

            <input type="text" id="name" placeholder="Full Name"
                class="w-full p-3 bg-white/30 text-white rounded-lg border border-white/40" required>

            <input type="email" id="email" placeholder="Email"
                class="w-full p-3 bg-white/30 text-white rounded-lg border border-white/40" required>

            <input type="text" id="phone" placeholder="Phone Number (10 digits)"
                class="w-full p-3 bg-white/30 text-white rounded-lg border border-white/40" required>

            <button id="sendOtpBtn" type="button"
                class="w-full bg-white text-indigo-600 font-semibold py-3 rounded-lg shadow-lg">
                Send OTP
            </button>

        </form>

    </div>

    <!-- OTP Popup -->
    <div id="otpPopup" class="fixed inset-0 bg-black/60 flex items-center justify-center hidden">

        <div class="bg-white p-6 rounded-xl shadow-lg w-80">
            <h2 class="text-xl font-bold text-center mb-4">Enter OTP</h2>

            <input id="otpInput" class="w-full border p-2 rounded mb-3" placeholder="Enter OTP">

            <button id="verifyOtpBtn" class="w-full bg-green-600 text-white py-2 rounded">
                Verify OTP
            </button>
        </div>

    </div>

    <script>
        document.getElementById("sendOtpBtn").addEventListener("click", function () {

            let phone = document.getElementById("phone").value.trim();
            let name = document.getElementById("name").value.trim();
            let email = document.getElementById("email").value.trim();

            if (!/^\d{10}$/.test(phone)) {
                alert("Enter valid 10-digit phone number");
                return;
            }

            fetch("{{ route('delivery_boy.send.otp') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ phone: phone })
            })
                .then(res => res.json())
                .then(data => {
                    if (data.status === "sent") {
                        document.getElementById("otpPopup").classList.remove("hidden");
                    } else {
                        alert("Failed to send OTP");
                    }
                });
        });

        document.getElementById("verifyOtpBtn").addEventListener("click", function () {
    let otp = document.getElementById("otpInput").value;

    fetch("{{ route('customer.verify.otp') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            otp: otp,
            name: document.getElementById("name").value,
            email: document.getElementById("email").value,
            phone: document.getElementById("phone").value
        })
    })
        .then(res => res.json())
        .then(data => {
            if (data.status === "verified") {
                window.location.href = data.redirect; 
            } else {
                alert("Invalid OTP");
            }
        });
});

    </script>

</body>

</html>