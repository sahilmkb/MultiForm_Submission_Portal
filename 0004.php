<?php
session_start();

// Require login
if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

// File to store submissions
$dataFile = __DIR__ . "/submissions/form_0004.json";
if (!file_exists(dirname($dataFile))) mkdir(dirname($dataFile), 0777, true);
$records = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];

$formData = null;

// Handle submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userUrn   = $_SESSION['user']['urn'];
    $userEmail = $_SESSION['user']['email'];
    $userName  = $_SESSION['user']['fullname'];

    $formData = [
        'user_urn'   => $userUrn,
        'user_email' => $userEmail,
        'user_name'  => $userName,
        'from_date'  => $_POST['from_date'] ?? '',
        'to_date'    => $_POST['to_date'] ?? '',
        'reason'     => $_POST['reason'] ?? '',
        'submitted_at' => date('c')
    ];

    $records[] = $formData;
    file_put_contents($dataFile, json_encode($records, JSON_PRETTY_PRINT));

    header("Location: 0004.php?submitted=true");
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
  <title>0004 • Student Leave Form</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="forms.css">
  <style>
    .readonly input, .readonly textarea {
      background:#f4f4f4;
      border:1px solid #ccc;
      cursor:not-allowed;
    }
    .readonly label { cursor:not-allowed; }
  </style>
</head>

<body>

<div class="header">
  <a href="index.php">← Back</a>
</div>

<div class="wrap card">
<header><h1>0004 — STUDENT LEAVE FORM</h1></header>

<form class="form <?= $isReadonly ? 'readonly' : '' ?>" method="POST">

  <!-- Auto-filled user details -->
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
    <label>From Date</label>
    <input type="date" name="from_date" required
           value="<?= htmlspecialchars($formData['from_date'] ?? '') ?>"
           <?= $isReadonly ? 'disabled' : '' ?>>
  </div>

  <div>
    <label>To Date</label>
    <input type="date" name="to_date" required
           value="<?= htmlspecialchars($formData['to_date'] ?? '') ?>"
           <?= $isReadonly ? 'disabled' : '' ?>>
  </div>

  <div class="full">
    <label>Reason</label>
    <textarea name="reason" required <?= $isReadonly ? 'disabled' : '' ?>><?= htmlspecialchars($formData['reason'] ?? '') ?></textarea>
  </div>

  <div class="full">
    <div class="student-note">
      <strong>Note:</strong> You will receive a reply within <strong>2–3 working days</strong>.
    </div>
  </div>

  <?php if (!$isReadonly): ?>
    <div class="full actions">
      <button type="submit">Submit</button>
      <button type="reset" class="secondary">Reset</button>
      <span class="note">Code: 0004</span>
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
