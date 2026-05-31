<?php
session_start();

$dataFile = __DIR__ . '/users/users.json';
$error = '';
$success = '';

// Create file if not exists
if (!file_exists($dataFile)) {
    file_put_contents($dataFile, json_encode([], JSON_PRETTY_PRINT));
}

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Load existing users
    $users = json_decode(file_get_contents($dataFile), true);

    // Get form inputs safely
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $urn = trim($_POST['urn'] ?? '');
    $password = $_POST['password'] ?? '';

    // Basic validation
    if (empty($fullname) || empty($email) || empty($urn) || empty($password)) {
        $error = 'All fields are required.';
    } else {
        // Check if email or URN already exists
        foreach ($users as $user) {
            if ($user['email'] === $email || $user['urn'] === $urn) {
                $error = 'Email or URN already registered!';
                break;
            }
        }

        // If no errors, register new user
        if (empty($error)) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $newUser = [
                'fullname' => $fullname,
                'email' => $email,
                'urn' => $urn,
                'password' => $hashedPassword
            ];
            $users[] = $newUser;
            file_put_contents($dataFile, json_encode($users, JSON_PRETTY_PRINT));

            $success = 'Registration successful! You can now log in.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Register</title>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style1.css">
  <style>
    .message {
      text-align: center;
      margin-top: 15px;
      font-weight: 600;
    }
    .error { color: red; }
    .success { color: green; }
  </style>
</head>
<body>

<div class="container">
  <div class="left-panel">
    <img src="assets/images/LOGO.png" alt="Logo" class="logo">
  </div>

  <div class="right-panel">
    <h1>Registration Form</h1>

    <!-- Feedback Messages -->
    <?php if (!empty($error)): ?>
      <div class="message error"><?= htmlspecialchars($error) ?></div>
    <?php elseif (!empty($success)): ?>
      <div class="message success"><?= htmlspecialchars($success) ?></div>
      <script>
        setTimeout(() => window.location.href = 'login.php', 1500);
      </script>
    <?php endif; ?>

    <!-- Registration Form -->
    <form id="registerForm" action="" method="POST">
      <div class="form-group">
        <label for="fullname">Full Name</label>
        <input type="text" id="fullname" name="fullname" placeholder="Enter your full name" required />
      </div>
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required />
      </div>
      <div class="form-group">
        <label for="urn">URN Number</label>
        <input type="text" id="urn" name="urn" placeholder="Enter your URN" required />
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Create a password" required minlength="8" />
      </div>
      <div class="button-wrapper">
        <button type="submit">Register</button>
        <div class="footer">
          Already have an account? <a href="login.php">Login here</a>
        </div>
      </div>
    </form>
  </div>
</div>

</body>
</html>
