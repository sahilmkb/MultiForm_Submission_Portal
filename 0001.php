<?php
session_start();

// Require login
if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

// JSON storage
$dataFile = __DIR__ . "/submissions/form_0001.json";
if (!file_exists(dirname($dataFile))) mkdir(dirname($dataFile), 0777, true);
$records = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];

$formData = null;

// ---------- Handle submission ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $userUrn   = $_SESSION['user']['urn'];
  $userEmail = $_SESSION['user']['email'];
  $userName  = $_SESSION['user']['fullname'];

  $formData = [
    'user_urn'   => $userUrn,
    'user_email' => $userEmail,
    'user_name'  => $userName,
    'Parent/Guardian'   => $_POST['Parent/Guardian'] ?? '',
    'phone'      => $_POST['phone'] ?? '',
    'emergency'  => $_POST['emergency'] ?? '',
    'dob'        => $_POST['dob'] ?? '',
    'department' => $_POST['department'] ?? '',
    'semester'   => $_POST['semester'] ?? '',
    'section'    => $_POST['section'] ?? '',
    'bio'        => $_POST['bio'] ?? '',
    'submitted_at' => date('c')
  ];

  $records[] = $formData;
  file_put_contents($dataFile, json_encode($records, JSON_PRETTY_PRINT));

  header("Location: 0001.php?submitted=true");
  exit;
}

// ---------- View only this user's submission ----------
if (isset($_GET['view']) && $_GET['view'] === 'true' && !empty($records)) {
  $currentUrn = $_SESSION['user']['urn'];
  $userSubmissions = array_filter($records, function ($entry) use ($currentUrn) {
    return isset($entry['user_urn']) && $entry['user_urn'] === $currentUrn;
  });
  $formData = !empty($userSubmissions) ? end($userSubmissions) : null;
}

// Flag for readonly mode
$isReadonly = isset($formData) && !empty($formData);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>0001 • Student Form</title>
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
    .readonly label { cursor:not-allowed; }
  </style>
</head>

<body>
  <div class="header">
    <a href="index.php">← Back to UNiDIGI Form Portal</a>
  </div>

  <div class="wrap card">
    <header><h1>0001 — STUDENT DETAILS FORM</h1></header>

    <form class="form <?= $isReadonly ? 'readonly' : '' ?>" method="POST">

      <!-- Auto-filled user data -->
      <div>
        <label for="urn">URN</label>
        <input id="urn" name="urn" value="<?= htmlspecialchars($_SESSION['user']['urn']) ?>" readonly required>
      </div>

      <div>
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="<?= htmlspecialchars($_SESSION['user']['email']) ?>" readonly required>
      </div>

      <div>
        <label for="fname">Full Name</label>
        <input id="fname" name="full_name" value="<?= htmlspecialchars($_SESSION['user']['fullname']) ?>" readonly required>
      </div>

      <div>
        <label for="Parent/Guardian">Parent/Guardian Name</label>
        <input id="Parent/Guardian" name="Parent/Guardian" required
               value="<?= htmlspecialchars($formData['Parent/Guardian'] ?? '') ?>"
               <?= $isReadonly ? 'disabled' : '' ?>>
      </div>

      <div>
        <label for="phone">Phone</label>
        <input id="phone" name="phone" type="tel" required
               value="<?= htmlspecialchars($formData['phone'] ?? '') ?>"
               <?= $isReadonly ? 'disabled' : '' ?>>
      </div>

      <div>
        <label for="emergency">Emergency Contact</label>
        <input id="emergency" name="emergency" type="tel" required
               value="<?= htmlspecialchars($formData['emergency'] ?? '') ?>"
               <?= $isReadonly ? 'disabled' : '' ?>>
      </div>

      <div>
        <label for="dob">Date of Birth</label>
        <input id="dob" name="dob" type="date" required
               value="<?= htmlspecialchars($formData['dob'] ?? '') ?>"
               <?= $isReadonly ? 'disabled' : '' ?>>
      </div>

      <div>
        <label for="dept">Department</label>
        <select id="dept" name="department" required <?= $isReadonly ? 'disabled' : '' ?>>
          <option value="">Select…</option>
          <?php foreach(['CSE','ECE','ME','CE','IT'] as $d): ?>
            <option <?= (isset($formData['department']) && $formData['department']===$d)?'selected':'' ?>><?= $d ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div>
        <label for="sem">Semester</label>
        <select id="sem" name="semester" required <?= $isReadonly ? 'disabled' : '' ?>>
          <option value="">Select…</option>
          <?php for($i=1;$i<=8;$i++): ?>
            <option <?= (isset($formData['semester']) && $formData['semester']==$i)?'selected':'' ?>><?= $i ?></option>
          <?php endfor; ?>
        </select>
      </div>

      <div>
        <label for="section">Section</label>
        <input id="section" name="section"
               value="<?= htmlspecialchars($formData['section'] ?? '') ?>"
               <?= $isReadonly ? 'disabled' : '' ?>>
      </div>

      <div class="full">
        <label for="bio">Student Bio</label>
        <textarea id="bio" name="bio" <?= $isReadonly ? 'disabled' : '' ?>><?= htmlspecialchars($formData['bio'] ?? '') ?></textarea>
      </div>

      <?php if(!$isReadonly): ?>
        <div class="full actions">
          <button type="submit">Submit</button>
          <button type="reset" class="secondary">Reset</button>
          <span class="note">Code: 0001</span>
        </div>
      <?php else: ?>
        <div class="full actions">
          <button type="button" onclick="window.location='index.php'">← Back to Home</button>
        </div>
      <?php endif; ?>
    </form>

    <?php if (isset($_GET['view']) && !$formData): ?>
      <p style="color:red;text-align:center;margin-top:20px;">
        You haven't submitted this form yet.
      </p>
    <?php endif; ?>
  </div>

  <?php include 'popup.php'; ?>
</body>
</html>
