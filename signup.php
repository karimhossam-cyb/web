<?php
// ============================================================
//  signup.php — INSERT page
//  Inserts new member data into the database
// ============================================================
require 'db.php';

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ---------- Collect & sanitize ----------
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email']     ?? '');
    $phone     = trim($_POST['phone']     ?? '');
    $password  = $_POST['password']       ?? '';
    $gender    = $_POST['gender']         ?? '';
    $plan      = $_POST['plan']           ?? 'basic';
    $message   = trim($_POST['message']   ?? '');

    // ---------- Validate ----------
    if (strlen($full_name) < 2)
        $errors[] = "Full name must be at least 2 characters.";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors[] = "Please enter a valid email address.";

    if ($phone !== '' && !preg_match('/^\+?[\d\s\-()\\.]{7,15}$/', $phone))
        $errors[] = "Please enter a valid phone number.";

    if (strlen($password) < 6)
        $errors[] = "Password must be at least 6 characters.";

    if (!in_array($gender, ['male', 'female']))
        $errors[] = "Please select a gender.";

    if (!in_array($plan, ['basic', 'standard', 'premium']))
        $errors[] = "Please select a valid plan.";

    // Check if email already exists
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM members WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch())
            $errors[] = "This email is already registered. Please log in.";
    }

    // ---------- Insert ----------
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO members (full_name, email, phone, password, gender, plan, message)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $full_name,
            $email,
            $phone ?: null,
            $hashed,
            $gender,
            $plan,
            $message ?: null
        ]);

        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sign Up - Karamantas Gym</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- SIDE MENU -->
<div id="sideMenu">
  <button id="menuCloseBtn" aria-label="Close menu">&times;</button>
  <a href="index.html">🏠 Home</a>
  <a href="programs.html">💪 Programs</a>
  <a href="trainers.html">👤 Trainers</a>
  <a href="pricing.html">💰 Pricing</a>
  <a href="signup.php">📋 Sign Up</a>
  <a href="login.php">🔑 Login</a>
</div>

<header>
  <h1>Karamantas Gym</h1>
  <nav>
    <a href="index.html">Home</a>
    <a href="programs.html">Programs</a>
    <a href="trainers.html">Trainers</a>
    <a href="pricing.html">Pricing</a>
    <a href="signup.php" class="active">Sign Up</a>
    <a href="login.php">Login</a>
  </nav>
  <div class="header-controls">
    <button id="themeToggle">☀️ Light Mode</button>
    <button id="menuOpenBtn" aria-label="Open menu" aria-expanded="false">☰</button>
  </div>
</header>

<section>
  <div class="form-wrap">
    <h2>Create Account</h2>

    <?php if ($success): ?>
      <div id="successBanner" style="display:block;">
        ✅ Welcome to Karamantas Gym! Your account has been created. 
        <a href="login.php" style="color:#2ecc71;font-weight:700;">Login here →</a>
      </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
      <div style="background:#4a1a1a;border:1px solid #e74c3c;color:#e74c3c;
                  padding:14px 20px;border-radius:8px;margin-bottom:20px;">
        <?php foreach ($errors as $err): ?>
          <p style="margin:4px 0;">⚠ <?= htmlspecialchars($err) ?></p>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="signup.php" novalidate>

      <!-- Full Name -->
      <div class="form-group">
        <label for="full_name">Full Name</label>
        <input type="text" id="full_name" name="full_name"
               placeholder="e.g. Ahmed Mohamed"
               value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
      </div>

      <!-- Email -->
      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email"
               placeholder="you@example.com"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>

      <!-- Phone -->
      <div class="form-group">
        <label for="phone">Phone Number
          <span style="color:var(--text-mute);font-size:0.8rem;">(optional)</span>
        </label>
        <input type="tel" id="phone" name="phone"
               placeholder="+20 100 000 0000"
               value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
      </div>

      <!-- Password -->
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="fieldPassword" name="password"
               placeholder="Create a password (min. 6 characters)">
        <div class="strength-wrap">
          <div class="strength-track"><div id="strengthBar"></div></div>
          <span id="strengthLabel"></span>
        </div>
      </div>

      <!-- Gender -->
      <div class="form-group" id="genderGroup">
        <label>Gender</label>
        <div class="radio-group">
          <label>
            <input type="radio" name="gender" value="male"
              <?= (($_POST['gender'] ?? '') === 'male') ? 'checked' : '' ?>>
            Male
          </label>
          <label>
            <input type="radio" name="gender" value="female"
              <?= (($_POST['gender'] ?? '') === 'female') ? 'checked' : '' ?>>
            Female
          </label>
        </div>
      </div>

      <!-- Plan -->
      <div class="form-group">
        <label for="plan">Membership Plan</label>
        <select id="plan" name="plan">
          <option value="basic"    <?= (($_POST['plan'] ?? 'basic') === 'basic')    ? 'selected' : '' ?>>Basic — $20/month</option>
          <option value="standard" <?= (($_POST['plan'] ?? '') === 'standard') ? 'selected' : '' ?>>Standard — $40/month</option>
          <option value="premium"  <?= (($_POST['plan'] ?? '') === 'premium')  ? 'selected' : '' ?>>Premium — $60/month</option>
        </select>
      </div>

      <!-- Message -->
      <div class="form-group">
        <label for="message">Message
          <span style="color:var(--text-mute);font-size:0.8rem;">(optional)</span>
        </label>
        <textarea id="fieldMessage" name="message"
                  placeholder="Any questions or special requests?"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
        <span id="charCount">0 / 500</span>
      </div>

      <button type="submit">Join Karamantas Gym</button>
    </form>

    <p style="text-align:center;margin-top:18px;color:var(--text-mute);">
      Already have an account?
      <a href="login.php" style="color:var(--accent);text-decoration:none;font-weight:600;">Login →</a>
    </p>
  </div>
</section>

<footer>
  <p>© Karamantas Gym — All Rights Reserved</p>
</footer>

<script src="script.js"></script>
</body>
</html>
