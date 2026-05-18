<?php
session_start();

$message = "";
$emailValue = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $emailValue = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if (!filter_var($emailValue, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } elseif ($password === "") {
        $message = "Please enter your password.";
    } else {
        // Demo login only
        $_SESSION["user_email"] = $emailValue;
        $message = "Login successful!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burus Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="page">

    <header class="header">
        <div class="logo">
            <div class="logo-icon">◆</div>
            <span>BURUS</span>
        </div>

        <nav class="nav" id="nav">
            <a href="#">Home</a>
            <span class="separator"></span>
            <a href="#">Resources</a>
            <span class="separator"></span>
            <a href="#">Contact Us</a>
        </nav>

        <div class="header-buttons">
            <a href="#" class="login-top">LOG IN</a>
            <a href="#" class="signup-top">SIGN UP</a>
        </div>

        <button class="menu-btn" id="menuBtn">
            ☰
        </button>
    </header>

    <main class="main-content">
        <section class="login-box">
            <h1>Log in to your design account</h1>

            <button class="social-btn facebook">
                <span>f</span> Continue with Facebook
            </button>

            <button class="social-btn google">
                <span>G</span> Continue with Google
            </button>

            <button class="social-btn apple">
                <span>●</span> Continue with Apple
            </button>

            <div class="divider">
                <span></span>
                <p>OR</p>
                <span></span>
            </div>

            <?php if ($message !== ""): ?>
                <p class="message"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>

            <form method="POST" action="" id="loginForm">
                <label>Email address</label>
                <input 
                    type="email" 
                    name="email" 
                    id="email"
                    value="<?php echo htmlspecialchars($emailValue); ?>"
                >

                <div class="password-row">
                    <label>Your password</label>
                    <button type="button" id="togglePassword">
                        ◒ <span>Hide</span>
                    </button>
                </div>

                <input type="password" name="password" id="password">

                <a href="#" class="forgot">Forgot password?</a>

                <label class="remember">
                    <input type="checkbox" checked>
                    Keep me signed in until I sign out
                </label>

                <button type="submit" class="login-main">
                    Log in
                </button>
            </form>

            <div class="register-section">
                <h2>Don’t have an account?</h2>
                <a href="#" class="register-btn">Register Here</a>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-slant"></div>

        <div class="footer-content">

            <div class="footer-brand">
                <div class="footer-logo">
                    <div class="logo-icon">◆</div>
                    <span>BURUS</span>
                </div>

                <p>Get our best content</p>

                <form class="subscribe-form" id="subscribeForm">
                    <input type="email" placeholder="Your email">
                    <button type="submit">✉</button>
                </form>

                <div class="cards">
                    <span>VISA</span>
                    <span>MC</span>
                    <span>G</span>
                    <span>GPay</span>
                    <span>Pay</span>
                    <span>JCB</span>
                </div>
            </div>

            <div class="footer-links">
                <div>
                    <h3>Services</h3>
                    <a href="#">Boost Your Email</a>
                    <a href="#">Protect Your Reputation</a>
                    <a href="#">Domain Checker</a>
                    <a href="#">Email Checker</a>
                    <a href="#">Bulk Email Verifier</a>
                    <a href="#">Real Time Email Verification Api</a>
                </div>

                <div>
                    <h3>Resources</h3>
                    <a href="#">Products</a>
                    <a href="#">Resources</a>
                    <a href="#">Pricing</a>
                    <a href="#">Contact Us</a>
                </div>

                <div>
                    <h3>Legal</h3>
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Services</a>
                    <a href="#">Anti-Spam</a>
                    <a href="#">GDPR</a>
                </div>

                <div>
                    <h3>Social</h3>
                    <a href="#">Facebook</a>
                    <a href="#">Twitter</a>
                    <a href="#">Youtube</a>
                    <a href="#">Github</a>
                </div>
            </div>
        </div>

        <p class="copyright">
            © 2026 Burus All rights reserved.
        </p>
    </footer>

</div>

<script src="assets/js/script.js"></script>
</body>
</html>