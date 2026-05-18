const togglePassword = document.getElementById("togglePassword");
const passwordInput = document.getElementById("password");
const loginForm = document.getElementById("loginForm");
const socialButtons = document.querySelectorAll(".social-btn");
const subscribeForm = document.getElementById("subscribeForm");
const menuBtn = document.getElementById("menuBtn");
const nav = document.getElementById("nav");
const headerButtons = document.querySelector(".header-buttons");

togglePassword.addEventListener("click", function () {
    const isPassword = passwordInput.type === "password";

    passwordInput.type = isPassword ? "text" : "password";
    togglePassword.innerHTML = isPassword
        ? "◉ <span>Show</span>"
        : "◒ <span>Hide</span>";
});

loginForm.addEventListener("submit", function (event) {
    const email = document.getElementById("email").value.trim();
    const password = passwordInput.value.trim();

    if (email === "" || password === "") {
        event.preventDefault();
        alert("Please fill in both email and password.");
        return;
    }

    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

    if (!emailPattern.test(email)) {
        event.preventDefault();
        alert("Please enter a valid email address.");
    }
});

socialButtons.forEach(function (button) {
    button.addEventListener("click", function () {
        alert("Social login is only a demo. Connect OAuth here.");
    });
});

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

menuBtn.addEventListener("click", function () {
    nav.classList.toggle("active");
    headerButtons.classList.toggle("active");
});