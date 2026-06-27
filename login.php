<?php
// ============================================================
//  login.php — RETRIEVE page
//  Retrieves member data from the database to log in
// ============================================================
session_start();
require 'db.php';

$error   = '';
$member  = null;

// ---- If already logged in, show member dashboard ----
if (isset($_SESSION['member_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
    $stmt->execute([$_SESSION['member_id']]);
    $member = $stmt->fetch(PDO::FETCH_ASSOC);
}

// ---- Handle logout ----
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// ---- Handle login form submission ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$member) {
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password']      ?? '';

    if ($email === '' || $password === '') {
        $error = "Please enter both email and password.";
    } else {
        // Retrieve user by email
        $stmt = $pdo->prepare("SELECT * FROM members WHERE email = ?");
        $stmt->execute([$email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row && password_verify($password, $row['password'])) {
            // Correct credentials — store session
            $_SESSION['member_id'] = $row['id'];
            $member = $row;
        } else {
            $error = "Invalid email or password. Please try again.";
        }
    }
}

// Plan display helper
$planLabels = [
    'basic'    => 'Basic — $20/month',
    'standard' => 'Standard — $40/month',
    'premium'  => 'Premium — $60/month',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Karamantas Gym</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* ── Member Dashboard Card ── */
    .dashboard {
      max-width: 560px;
      margin: 0 auto;
      background: var(--card-bg);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 36px 32px;
      text-align: left;
    }
    .dashboard h2 {
      font-family: 'Oswald', sans-serif;
      font-size: 1.8rem;
      color: var(--accent);
      text-transform: uppercase;
      letter-spacing: 2px;
      margin-bottom: 24px;
      text-align: center;
    }
    .dash-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 0;
      border-bottom: 1px solid var(--border);
      font-size: 0.95rem;
    }
    .dash-row:last-of-type { border-bottom: none; }
    .dash-label {
      font-family: 'Oswald', sans-serif;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--text-mute);
      font-size: 0.85rem;
    }
    .dash-value { color: var(--text); font-weight: 500; }
    .plan-badge {
      background: var(--accent);
      color: #fff;
      padding: 4px 14px;
      border-radius: 20px;
      font-family: 'Oswald', sans-serif;
      font-size: 0.85rem;
      letter-spacing: 1px;
      text-transform: uppercase;
    }
    .logout-btn {
      display: block;
      width: 100%;
      margin-top: 28px;
      background: transparent;
      color: var(--accent);
      border: 2px solid var(--accent);
      padding: 12px;
      border-radius: 8px;
      cursor: pointer;
      font-family: 'Oswald', sans-serif;
      font-size: 1rem;
      letter-spacing: 2px;
      text-transform: uppercase;
      transition: background 0.2s, color 0.2s;
      text-align: center;
      text-decoration: none;
    }
    .logout-btn:hover { background: var(--accent); color: #fff; }
  </style>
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
    <a href="signup.php">Sign Up</a>
    <a href="login.php" class="active">Login</a>
  </nav>
  <div class="header-controls">
    <button id="themeToggle">☀️ Light Mode</button>
    <button id="menuOpenBtn" aria-label="Open menu" aria-expanded="false">☰</button>
  </div>
</header>

<section>

  <?php if ($member): ?>
  <!-- ══ LOGGED IN: Show Member Dashboard ══ -->
  <div class="dashboard">
    <h2>👋 Welcome Back!</h2>

    <div class="dash-row">
      <span class="dash-label">Full Name</span>
      <span class="dash-value"><?= htmlspecialchars($member['full_name']) ?></span>
    </div>
    <div class="dash-row">
      <span class="dash-label">Email</span>
      <span class="dash-value"><?= htmlspecialchars($member['email']) ?></span>
    </div>
    <div class="dash-row">
      <span class="dash-label">Phone</span>
      <span class="dash-value">
        <?= $member['phone'] ? htmlspecialchars($member['phone']) : '—' ?>
      </span>
    </div>
    <div class="dash-row">
      <span class="dash-label">Gender</span>
      <span class="dash-value"><?= ucfirst(htmlspecialchars($member['gender'])) ?></span>
    </div>
    <div class="dash-row">
      <span class="dash-label">Plan</span>
      <span class="plan-badge"><?= htmlspecialchars($member['plan']) ?></span>
    </div>
    <div class="dash-row">
      <span class="dash-label">Member Since</span>
      <span class="dash-value">
        <?= date('d M Y', strtotime($member['joined_at'])) ?>
      </span>
    </div>
    <?php if ($member['message']): ?>
    <div class="dash-row" style="flex-direction:column;align-items:flex-start;gap:6px;">
      <span class="dash-label">Your Message</span>
      <span class="dash-value" style="color:var(--text-mute);font-size:0.9rem;">
        <?= htmlspecialchars($member['message']) ?>
      </span>
    </div>
    <?php endif; ?>

    <a href="login.php?logout=1" class="logout-btn">🚪 Logout</a>
  </div>

  <?php else: ?>
  <!-- ══ NOT LOGGED IN: Show Login Form ══ -->
  <div class="form-wrap">
    <h2>Member Login</h2>

    <?php if ($error): ?>
      <div style="background:#4a1a1a;border:1px solid #e74c3c;color:#e74c3c;
                  padding:14px 20px;border-radius:8px;margin-bottom:20px;">
        ⚠ <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="login.php" novalidate>

      <!-- Email -->
      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email"
               placeholder="you@example.com"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>

      <!-- Password -->
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password"
               placeholder="Your password">
      </div>

      <button type="submit">Login</button>
    </form>

    <p style="text-align:center;margin-top:18px;color:var(--text-mute);">
      Don't have an account?
      <a href="signup.php" style="color:var(--accent);text-decoration:none;font-weight:600;">Sign Up →</a>
    </p>
  </div>
  <?php endif; ?>

</section>

<footer>
  <p>© Karamantas Gym — All Rights Reserved</p>
</footer>

<script src="script.js"></script>
</body>
</html>
