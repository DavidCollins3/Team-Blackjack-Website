let resendTimeout;
let resendDisabled = false;
let resendTimer = 60;

document.addEventListener("DOMContentLoaded", function() {
    resendCode();
});

const email = localStorage.getItem('register_email');

if (email) {
    document.getElementById('email').textContent = `${email}`;
} else {
    window.location.href = "Login.html";
}

function validateCode() {
    const codeInput = document.getElementById('verification-code');
    const confirmButton = document.getElementById('confirm-button');
    const code = codeInput.value;

    if (/^\d{6}$/.test(code)) {
        confirmButton.disabled = false;
        codeInput.classList.remove('error');
    } else {
        confirmButton.disabled = true;
    }
}

function confirmCode() {
    const codeInput = document.getElementById('verification-code');
    const code = codeInput.value;
    const email = document.getElementById('email').textContent;

    fetch('email_confirmation.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ 
            action: "confirm_code",
            email: email,
            code: code 
        }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.status) {
            alert(data.message);
            window.location.href = "Login.html";
            localStorage.removeItem('register_email');
        } else {
            codeInput.classList.add('error');
            alert(data.message);
        }
    })
}

function resendCode() {
    if (resendDisabled) return;
    const email = document.getElementById('email').textContent;
    fetch('email_confirmation.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ 
            action: "resend_code",
            email: email,
        }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.status) {
            const resendLink = document.getElementById('resend-link');
            resendLink.innerHTML = `Verification code sent.`;
            startResendTimer();
        }
    })
}


function startResendTimer() {
    resendTimer = 60; 
    resendDisabled = true;
    resendTimeout = setInterval(updateTimer, 1000); // Call updateTimer every second, and update the countdown
}

function updateTimer() {
    const resendLink = document.getElementById('resend-link');
    resendLink.innerHTML = `Verification code sent. ${resendTimer}`;
    resendTimer--;

    if (resendTimer < 0) {
        clearInterval(resendTimeout);
        resendLink.innerHTML = `<u>Resend Code</u>`;
        resendDisabled = false;
    }
}

