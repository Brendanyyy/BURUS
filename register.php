<?php
session_start();

$message = "";
$success = false;

function old($key) {
    return htmlspecialchars($_POST[$key] ?? "");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $profileName = trim($_POST["profile_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $contact = trim($_POST["contact"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $city = trim($_POST["city"] ?? "");
    $province = trim($_POST["province"] ?? "");
    $country = trim($_POST["country"] ?? "");
    $zip = trim($_POST["zip"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $confirmPassword = trim($_POST["confirm_password"] ?? "");
    $accountType = trim($_POST["account_type"] ?? "");

    if ($profileName === "" || $email === "" || $password === "" || $confirmPassword === "") {
        $message = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";
    } elseif ($password !== $confirmPassword) {
        $message = "Passwords do not match.";
    } elseif ($accountType === "") {
        $message = "Please select an account type.";
    } else {
        $success = true;
        $message = "Account created successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Burus Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="assets/css/register.css">
</head>
<body>

<div class="page">

    <header class="header">
        <div class="logo">
            <div class="bird">◆</div>
            <span>BURUS</span>
        </div>

        <nav class="nav" id="nav">
            <a href="#">Home</a>
            <span></span>
            <a href="#">Resources</a>
            <span></span>
            <a href="#">Contact Us</a>
        </nav>

        <div class="top-buttons">
            <a href="index.php" class="login-btn">LOG IN</a>
            <a href="register.php" class="signup-btn">SIGN UP</a>
        </div>

        <button class="menu-btn" id="menuBtn">☰</button>
    </header>

    <main class="register-wrapper">

        <section class="register-header">
            <h1>Create Account</h1>
            <p>Register to start submitting and tracking complaints</p>
        </section>

        <?php if ($message !== ""): ?>
            <div class="<?php echo $success ? 'alert success' : 'alert error'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="register-form" id="registerForm">

            <div class="form-grid">

                <div class="form-group">
                    <label>Profile name</label>
                    <input type="text" name="profile_name" placeholder="Enter your full name" value="<?php echo old('profile_name'); ?>">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Enter your email address" value="<?php echo old('email'); ?>">
                </div>

                <div class="form-group">
                    <label>Contact Number</label>
                    <input type="text" name="contact" placeholder="### ### ####" value="<?php echo old('contact'); ?>">
                </div>

                <div class="form-group">
                    <label>Full Address</label>
                    <input type="text" name="address" placeholder="Enter full address" value="<?php echo old('address'); ?>">
                </div>

                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city" placeholder="Enter city" value="<?php echo old('city'); ?>">
                </div>

                <div class="form-group">
                    <label>Province</label>
                    <input type="text" name="province" placeholder="Enter province" value="<?php echo old('province'); ?>">
                </div>

                <div class="form-group">
                    <label>Country</label>
                    <input type="text" name="country" placeholder="Enter country" value="<?php echo old('country'); ?>">
                </div>

                <div class="form-group">
                    <label>ZIP / postcode</label>
                    <input type="text" name="zip" placeholder="ZIP / postcode" value="<?php echo old('zip'); ?>">
                </div>

                <div class="form-group">
                    <div class="password-top">
                        <label>Password</label>
                        <button type="button" id="togglePassword">◒ Hide</button>
                    </div>
                    <input type="password" name="password" id="password" placeholder="Enter your password">
                    <small>Use 8 or more characters with a mix of letters, numbers & symbols</small>
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" id="confirmPassword" placeholder="Re-enter your password">
                </div>

                <div class="form-group gender-group">
                    <label>What’s your gender? <span>(optional)</span></label>

                    <div class="radio-row">
                        <label><input type="radio" name="gender" value="Female"> Female</label>
                        <label><input type="radio" name="gender" value="Male"> Male</label>
                        <label><input type="radio" name="gender" value="Non-binary"> Non-binary</label>
                    </div>
                </div>

                <div class="form-group birth-group">
                    <label>What’s your date of birth?</label>

                    <div class="birth-row">
                        <div>
                            <span>Month</span>
                            <select name="month" id="month"></select>
                        </div>

                        <div>
                            <span>Date</span>
                            <select name="day" id="day"></select>
                        </div>

                        <div>
                            <span>Year</span>
                            <select name="year" id="year"></select>
                        </div>
                    </div>
                </div>

            </div>

            <div class="account-section">
                <h2>You’re creating an account as?</h2>

                <div class="account-cards">

                    <label class="account-card active">
                        <input type="radio" name="account_type" value="Resident" checked>
                        <div class="card-icon">▧</div>
                        <h3>RESIDENT</h3>
                        <p>I want to submit and<br>track complaints</p>
                    </label>

                    <label class="account-card">
                        <input type="radio" name="account_type" value="Barangay Official">
                        <div class="card-icon">✚</div>
                        <h3>BARANGAY OFFICIAL</h3>
                        <p>I will manage and<br>process complaints</p>
                    </label>

                    <label class="account-card">
                        <input type="radio" name="account_type" value="Barangay Official 2">
                        <div class="card-icon">☻</div>
                        <h3>BARANGAY OFFICIAL</h3>
                        <p>I will manage and<br>process complaints</p>
                    </label>

                </div>
            </div>

            <div class="bottom-form">

                <label class="consent">
                    <input type="checkbox" checked>
                    Share my registration data with our content providers for marketing purposes.
                </label>

                <p class="terms">
                    By creating an account, you agree to the
                    <a href="#">Terms of use</a> and
                    <a href="#">Privacy Policy</a>.
                </p>

                <label class="captcha">
    <span>
        <input type="checkbox" id="captchaCheck">
        I’m not a robot
    </span>

    <div class="captcha-logo">
        <div>↻</div>
        <small>reCAPTCHA</small>
    </div>
</label>

<p class="login-text">
    Already have an account?
    <a href="index.php">Log in</a>
</p>

<button type="submit" class="register-btn">Register</button>

            </div>

        </form>

    </main>

    <footer class="footer">
        <div class="footer-slant"></div>

        <div class="footer-content">

            <div class="footer-brand">
                <div class="footer-logo">
                    <div class="bird">◆</div>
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

        <p class="copyright">© 2026 Burus All rights reserved.</p>
    </footer>

</div>

<script src="assets/js/register.js"></script>
</body>
</html>