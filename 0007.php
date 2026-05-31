<?php
session_start();

// Require login
if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

// JSON storage setup
$dataFile = __DIR__ . "/submissions/form_0007.json";
if (!file_exists(dirname($dataFile))) mkdir(dirname($dataFile), 0777, true);
$records = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];

$formData = null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Logged-in user info
    $userUrn   = $_SESSION['user']['urn'];
    $userEmail = $_SESSION['user']['email'];
    $userName  = $_SESSION['user']['fullname'];

    $formData = [
        'user_urn'   => $userUrn,
        'user_email' => $userEmail,
        'user_name'  => $userName,
        'cgpa'        => $_POST['cgpa'] ?? '',
        'role'        => $_POST['role'] ?? '',
        'start_date'  => $_POST['start_date'] ?? '',
        'end_date'    => $_POST['end_date'] ?? '',
        'projects'    => $_POST['projects'] ?? '',
        'submitted_at'=> date('c')
    ];

    $records[] = $formData;
    file_put_contents($dataFile, json_encode($records, JSON_PRETTY_PRINT));

    // Redirect to show popup
    header("Location: 0007.php?submitted=true");
    exit;
}

// View only this user's submission
if (isset($_GET['view']) && $_GET['view'] === 'true' && !empty($records)) {
    $currentUrn = $_SESSION['user']['urn'];
    $userSubmissions = array_filter($records, function ($entry) use ($currentUrn) {
        return isset($entry['user_urn']) && $entry['user_urn'] === $currentUrn;
    });

    $formData = !empty($userSubmissions) ? end($userSubmissions) : null;
}

// Read-only flag
$isReadonly = isset($formData) && !empty($formData);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>0007 • Internship / Placement Form</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="forms.css">
  <style>
    .readonly input,
    .readonly textarea,
    .readonly select {
      background:#f4f4f4;
      border:1px solid #ccc;
      cursor:not-allowed;
    }
    .readonly label {
      cursor:not-allowed;
    }
  </style>
</head>

<body>

<div class="header">
  <a href="index.php">← Back</a>
</div>

<div class="wrap card">
<header><h1>0007 — INTERNSHIP / PLACEMENT FORM</h1></header>

<form class="form <?= $isReadonly ? 'readonly' : '' ?>" method="POST">

  <!-- Auto-filled user info -->
  <div>
    <label>URN</label>
    <input name="urn" readonly required value="<?= htmlspecialchars($_SESSION['user']['urn']) ?>">
  </div>

  <div>
    <label>Email</label>
    <input name="email" readonly required value="<?= htmlspecialchars($_SESSION['user']['email']) ?>">
  </div>

  <div>
    <label>Full Name</label>
    <input name="name" readonly required value="<?= htmlspecialchars($_SESSION['user']['fullname']) ?>">
  </div>

  <div>
    <label>CGPA</label>
    <input name="cgpa" required value="<?= htmlspecialchars($formData['cgpa'] ?? '') ?>" <?= $isReadonly ? 'disabled' : '' ?>>
  </div>

  <div>
    <label>Role</label>
    <input name="role" required value="<?= htmlspecialchars($formData['role'] ?? '') ?>" <?= $isReadonly ? 'disabled' : '' ?>>
  </div>

  <div>
    <label>Start Date</label>
    <input type="date" name="start_date" required value="<?= htmlspecialchars($formData['start_date'] ?? '') ?>" <?= $isReadonly ? 'disabled' : '' ?>>
  </div>

  <div>
    <label>End Date</label>
    <input type="date" name="end_date" value="<?= htmlspecialchars($formData['end_date'] ?? '') ?>" <?= $isReadonly ? 'disabled' : '' ?>>
  </div>

  <div class="full">
    <label>Project Details</label>
    <textarea name="projects" <?= $isReadonly ? 'disabled' : '' ?>><?= htmlspecialchars($formData['projects'] ?? '') ?></textarea>
  </div>

  <?php if (!$isReadonly): ?>
    <div class="full actions">
      <button type="submit">Submit</button>
      <button type="reset" class="secondary">Reset</button>
      <span class="note">Code: 0007</span>
    </div>
  <?php else: ?>
    <div class="full actions">
      <button type="button" onclick="window.location='index.php'">← Back to Home</button>
    </div>
  <?php endif; ?>

</form>

<?php if (isset($_GET['view']) && !$formData): ?>
  <p style="color:red;text-align:center;margin-top:20px;">You haven't submitted this form yet.</p>
<?php endif; ?>

</div>

<?php include 'popup.php'; ?>
</body>
</html>
