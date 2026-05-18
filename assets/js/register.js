const menuBtn = document.getElementById("menuBtn");
const nav = document.getElementById("nav");
const topButtons = document.querySelector(".top-buttons");

menuBtn.addEventListener("click", function () {
    nav.classList.toggle("active");
    topButtons.classList.toggle("active");
});

const togglePassword = document.getElementById("togglePassword");
const password = document.getElementById("password");

togglePassword.addEventListener("click", function () {
    const isHidden = password.type === "password";

    password.type = isHidden ? "text" : "password";
    togglePassword.textContent = isHidden ? "◉ Show" : "◒ Hide";
});

const monthSelect = document.getElementById("month");
const daySelect = document.getElementById("day");
const yearSelect = document.getElementById("year");

const months = [
    "January", "February", "March", "April", "May", "June",
    "July", "August", "September", "October", "November", "December"
];

monthSelect.innerHTML = `<option value=""></option>`;
daySelect.innerHTML = `<option value=""></option>`;
yearSelect.innerHTML = `<option value=""></option>`;

months.forEach(function (month, index) {
    monthSelect.innerHTML += `<option value="${index + 1}">${month}</option>`;
});

for (let day = 1; day <= 31; day++) {
    daySelect.innerHTML += `<option value="${day}">${day}</option>`;
}

const currentYear = new Date().getFullYear();

for (let year = currentYear; year >= 1900; year--) {
    yearSelect.innerHTML += `<option value="${year}">${year}</option>`;
}

const accountCards = document.querySelectorAll(".account-card");

accountCards.forEach(function (card) {
    card.addEventListener("click", function () {
        accountCards.forEach(function (item) {
            item.classList.remove("active");
        });

        card.classList.add("active");
        card.querySelector("input").checked = true;
    });
});

const registerForm = document.getElementById("registerForm");

registerForm.addEventListener("submit", function (event) {
    const email = document.querySelector("input[name='email']").value.trim();
    const profileName = document.querySelector("input[name='profile_name']").value.trim();
    const passwordValue = document.getElementById("password").value.trim();
    const confirmPassword = document.getElementById("confirmPassword").value.trim();
    const captcha = document.getElementById("captchaCheck");

    if (profileName === "" || email === "" || passwordValue === "" || confirmPassword === "") {
        event.preventDefault();
        alert("Please fill in all required fields.");
        return;
    }

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(email)) {
        event.preventDefault();
        alert("Please enter a valid email address.");
        return;
    }

    if (passwordValue.length < 8) {
        event.preventDefault();
        alert("Password must be at least 8 characters.");
        return;
    }

    if (passwordValue !== confirmPassword) {
        event.preventDefault();
        alert("Passwords do not match.");
        return;
    }

    if (!captcha.checked) {
        event.preventDefault();
        alert("Please verify that you are not a robot.");
    }
});

const subscribeForm = document.getElementById("subscribeForm");

subscribeForm.addEventListener("submit", function (event) {
    event.preventDefault();

    const email = subscribeForm.querySelector("input").value.trim();

    if (email === "") {
        alert("Please enter your email.");
        return;
    }

    alert("Thank you for subscribing!");
    subscribeForm.reset();
});