<?php
session_start();

// If already logged in, skip login page
if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$error = "";

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dataFile = __DIR__ . '/users/users.json';

    // Check if file exists
    if (!file_exists($dataFile)) {
        $error = "No registered users found. Please register first.";
    } else {
        $users = json_decode(file_get_contents($dataFile), true);

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $error = "Please fill in all fields.";
        } else {
            $foundUser = null;

            // Check credentials by email or URN
            foreach ($users as $user) {
                if ($user['email'] === $username || $user['urn'] === $username) {
                    $foundUser = $user;
                    break;
                }
            }

            // Verify password
            if ($foundUser && password_verify($password, $foundUser['password'])) {
                $_SESSION['user'] = [
                    'fullname' => $foundUser['fullname'],
                    'email' => $foundUser['email'],
                    'urn' => $foundUser['urn']
                ];
                header("Location: index.php");
                exit;
            } else {
                $error = "Invalid credentials. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login</title>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style2.css">
  <style>
    .error {
      color: red;
      font-weight: 600;
      text-align: center;
      margin-top: 10px;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="left-panel">
    <img src="assets/images/LOGO.png" alt="Logo" class="logo">
  </div>

  <div class="right-panel">
    <h1>Login</h1>

    <!-- Error Message -->
    <?php if (!empty($error)): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Login Form -->
    <form id="loginForm" action="" method="POST">
      <div class="form-group">
        <label for="username">URN or Email</label>
        <input type="text" name="username" id="username" placeholder="Enter your URN or email" required />
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" name="password" id="password" placeholder="Enter your password" required />
      </div>
      <div class="button-wrapper">
        <button type="submit">Login</button>
        <div class="footer">
          Don't have an account? <a href="register.php">Register here</a>
        </div>
      </div>
    </form>
  </div>
</div>

</body>
</html>
