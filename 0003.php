<?php
session_start();

// Require login
if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

// File path for submissions
$dataFile = __DIR__ . "/submissions/form_0003.json";
if (!file_exists(dirname($dataFile))) mkdir(dirname($dataFile), 0777, true);
$records = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];

$formData = null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clubs = $_POST['clubs'] ?? [];
    if (!is_array($clubs)) $clubs = [$clubs];

    // Pull user info from session
    $userUrn   = $_SESSION['user']['urn'];
    $userEmail = $_SESSION['user']['email'];
    $userName  = $_SESSION['user']['fullname'];

    $formData = [
        'user_urn'   => $userUrn,
        'user_email' => $userEmail,
        'user_name'  => $userName,
        'department' => $_POST['department'] ?? '',
        'semester'   => $_POST['semester'] ?? '',
        'clubs'      => array_values($clubs),
        'rfj'        => $_POST['rfj'] ?? '',
        'submitted_at' => date('c')
    ];

    $records[] = $formData;
    file_put_contents($dataFile, json_encode($records, JSON_PRETTY_PRINT));

    // Redirect to trigger popup
    header("Location: 0003.php?submitted=true");
    exit;
}

// Show only the logged-in user's submission
if (isset($_GET['view']) && $_GET['view'] === 'true' && !empty($records)) {
    $currentUrn = $_SESSION['user']['urn'];
    $userSubmissions = array_filter($records, function ($entry) use ($currentUrn) {
        return isset($entry['user_urn']) && $entry['user_urn'] === $currentUrn;
    });

    $formData = !empty($userSubmissions) ? end($userSubmissions) : null;
}

// Helper functions
function checkedClub($value, $formData) {
    return (isset($formData['clubs']) && in_array($value, $formData['clubs'])) ? 'checked' : '';
}
function selectedSem($val, $formData) {
    return (isset($formData['semester']) && $formData['semester'] == $val) ? 'selected' : '';
}

// Flag to detect readonly mode
$isReadonly = isset($formData) && !empty($formData);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>0003 • Club Selection Form</title>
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
  <a href="index.php">← Back to UNiDIGI Form Portal</a>
</div>

<div class="wrap card">
<header><h1>0003 — CLUB SELECTION FORM</h1></header>

<form class="form <?= $isReadonly ? 'readonly' : '' ?>" method="POST" action="">

  <!-- Auto-filled User Info -->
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
    <label>Department</label>
    <input name="department" required value="<?= htmlspecialchars($formData['department'] ?? '') ?>" <?= $isReadonly ? 'disabled' : '' ?>>
  </div>

  <div>
    <label>Semester</label>
    <select name="semester" required <?= $isReadonly ? 'disabled' : '' ?>>
      <option value="">Select...</option>
      <?php for($i=1; $i<=8; $i++): ?>
        <option <?= selectedSem($i, $formData) ?>><?= $i ?></option>
      <?php endfor; ?>
    </select>
  </div>

  <div class="full section-title">Select Clubs</div>
  <div class="full course-grid">
    <div class="course-col">
      <label class="checkbox-line"><input type="checkbox" name="clubs[]" value="Coding Club" <?= checkedClub('Coding Club', $formData) ?> <?= $isReadonly ? 'disabled' : '' ?>> Coding Club</label>
      <label class="checkbox-line"><input type="checkbox" name="clubs[]" value="Robotics Club" <?= checkedClub('Robotics Club', $formData) ?> <?= $isReadonly ? 'disabled' : '' ?>> Robotics Club</label>
      <label class="checkbox-line"><input type="checkbox" name="clubs[]" value="Music Club" <?= checkedClub('Music Club', $formData) ?> <?= $isReadonly ? 'disabled' : '' ?>> Music Club</label>
      <label class="checkbox-line"><input type="checkbox" name="clubs[]" value="Photography Club" <?= checkedClub('Photography Club', $formData) ?> <?= $isReadonly ? 'disabled' : '' ?>> Photography Club</label>
    </div>

    <div class="course-col">
      <label class="checkbox-line"><input type="checkbox" name="clubs[]" value="Drama Club" <?= checkedClub('Drama Club', $formData) ?> <?= $isReadonly ? 'disabled' : '' ?>> Drama Club</label>
      <label class="checkbox-line"><input type="checkbox" name="clubs[]" value="Dance Club" <?= checkedClub('Dance Club', $formData) ?> <?= $isReadonly ? 'disabled' : '' ?>> Dance Club</label>
      <label class="checkbox-line"><input type="checkbox" name="clubs[]" value="Art Club" <?= checkedClub('Art Club', $formData) ?> <?= $isReadonly ? 'disabled' : '' ?>> Art Club</label>
    </div>
  </div>

  <div class="full">
    <label>Reason for joining</label>
    <textarea name="rfj" <?= $isReadonly ? 'disabled' : '' ?>><?= htmlspecialchars($formData['rfj'] ?? '') ?></textarea>
  </div>

  <?php if (!$isReadonly): ?>
    <div class="full actions">
      <button type="submit">Submit</button>
      <button type="reset" class="secondary">Reset</button>
      <span class="note">Code: 0003</span>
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

<!-- Include shared popup -->
<?php include 'popup.php'; ?>

</body>
</html>
