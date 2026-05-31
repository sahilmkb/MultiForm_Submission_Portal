<?php
session_start();

// Require login
if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

// JSON file for this form
$dataFile = __DIR__ . "/submissions/form_0002.json";
if (!file_exists(dirname($dataFile))) mkdir(dirname($dataFile), 0777, true);
$records = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];

$formData = null;

// ---------- Handle submission ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courses = $_POST['courses'] ?? [];
    if (!is_array($courses)) $courses = [$courses];

    // pull user info from session
    $userUrn   = $_SESSION['user']['urn'];
    $userEmail = $_SESSION['user']['email'];
    $userName  = $_SESSION['user']['fullname'];

    $formData = [
        'user_urn'   => $userUrn,
        'user_email' => $userEmail,
        'user_name'  => $userName,
        'semester'   => $_POST['semester'] ?? '',
        'program'    => $_POST['program'] ?? '',
        'courses'    => array_values($courses),
        'confirm'    => isset($_POST['confirm']),
        'submitted_at' => date('c')
    ];

    $records[] = $formData;
    file_put_contents($dataFile, json_encode($records, JSON_PRETTY_PRINT));

    header("Location: 0002.php?submitted=true");
    exit;
}

// ---------- View only this user's submission ----------
if (isset($_GET['view']) && $_GET['view'] === 'true' && !empty($records)) {
    $currentUrn = $_SESSION['user']['urn'];
    $userSubmissions = array_filter($records, function ($entry) use ($currentUrn) {
        return isset($entry['user_urn']) && $entry['user_urn'] === $currentUrn;
    });
    if (!empty($userSubmissions)) {
        $formData = end($userSubmissions); // latest submission by this user
    } else {
        $formData = null;
    }
}

// helpers
function checked($name, $value, $formData) {
    if (!isset($formData[$name])) return '';
    if ($name === 'courses') return in_array($value, $formData['courses']) ? 'checked' : '';
    return ($formData[$name] === $value) ? 'checked' : '';
}
function selectedVal($val, $formData, $key) {
    return (isset($formData[$key]) && $formData[$key] == $val) ? 'selected' : '';
}

// flag for readonly mode
$isReadonly = isset($formData) && !empty($formData);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>0002 • Course Selection Form</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="forms.css">
  <style>
    .readonly input, .readonly textarea, .readonly select { background:#f4f4f4; border:1px solid #ccc; cursor:not-allowed; }
    .readonly label { cursor:not-allowed; }
  </style>
</head>
<body>

  <div class="header">
    <a href="index.php">← Back to UNiDIGI Form Portal</a>
  </div>

  <div class="wrap card">
    <header><h1>0002 — COURSE SELECTION FORM</h1></header>

    <form class="form <?= $isReadonly ? 'readonly' : '' ?>" method="POST" action="0002.php">

      <!-- auto-filled user info -->
      <div>
        <label for="urn">URN</label>
        <input id="urn" name="urn" value="<?= htmlspecialchars($_SESSION['user']['urn']) ?>" readonly required>
      </div>

      <div>
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="<?= htmlspecialchars($_SESSION['user']['email']) ?>" readonly required>
      </div>

      <div>
        <label for="name">Full Name</label>
        <input id="name" name="name" value="<?= htmlspecialchars($_SESSION['user']['fullname']) ?>" readonly required>
      </div>

      <div>
        <label for="semester">Semester</label>
        <select id="semester" name="semester" required <?= $isReadonly ? 'disabled' : '' ?>>
          <option value="">Select…</option>
          <?php for ($i=1; $i<=8; $i++): ?>
            <option <?= selectedVal($i, $formData, 'semester') ?>><?= $i ?></option>
          <?php endfor; ?>
        </select>
      </div>

      <div class="program-block">
        <label>Program</label>
        <div class="choices program-wide">
          <label><input type="radio" name="program" value="B-Tech Software Engineering" <?= checked('program','B-Tech Software Engineering',$formData) ?> <?= $isReadonly ? 'disabled' : '' ?> required> Software Engg.</label>
          <label><input type="radio" name="program" value="AIDS" <?= checked('program','AIDS',$formData) ?> <?= $isReadonly ? 'disabled' : '' ?>> AIDS</label>
          <label><input type="radio" name="program" value="Cyber Security" <?= checked('program','Cyber Security',$formData) ?> <?= $isReadonly ? 'disabled' : '' ?>> Cyber Security</label>
        </div>
      </div>

      <div class="full section-title">Select Courses</div>

      <div class="full course-grid">
        <div class="course-col">
          <label class="checkbox-line"><input type="checkbox" name="courses[]" value="CE-001 :  Network Security" <?= checked('courses','CE-001 :  Network Security',$formData) ?> <?= $isReadonly ? 'disabled' : '' ?>>CE-001 :  Network Security</label>
          <label class="checkbox-line"><input type="checkbox" name="courses[]" value="CE-002 : Applied Machine Learning" <?= checked('courses','CE-002 : Applied Machine Learning',$formData) ?> <?= $isReadonly ? 'disabled' : '' ?>>CE-002 : Applied Machine Learning</label>
          <label class="checkbox-line"><input type="checkbox" name="courses[]" value="CE-003 : Software Design & Architecture" <?= checked('courses','CE-003 : Software Design & Architecture',$formData) ?> <?= $isReadonly ? 'disabled' : '' ?>>CE-003 : Software Design & Architecture</label>
          <label class="checkbox-line"><input type="checkbox" name="courses[]" value="ME-001 : Advanced Algorithms" <?= checked('courses','ME-001 : Advanced Algorithms',$formData) ?> <?= $isReadonly ? 'disabled' : '' ?>>ME-001 : Advanced Algorithms</label>
          <label class="checkbox-line"><input type="checkbox" name="courses[]" value="ME-002 : Cloud Computing" <?= checked('courses','ME-002 : Cloud Computing',$formData) ?> <?= $isReadonly ? 'disabled' : '' ?>>ME-002 : Cloud Computing</label>
        </div>

        <div class="course-col">
          <label class="checkbox-line"><input type="checkbox" name="courses[]" value="ME-003 : Database Management Systems" <?= checked('courses','ME-003 : Database Management Systems',$formData) ?> <?= $isReadonly ? 'disabled' : '' ?>>ME-003 : Database Management Systems</label>
          <label class="checkbox-line"><input type="checkbox" name="courses[]" value="OE-001 : Technical Writing" <?= checked('courses','OE-001 : Technical Writing',$formData) ?> <?= $isReadonly ? 'disabled' : '' ?>>OE-001 : Technical Writing</label>
          <label class="checkbox-line"><input type="checkbox" name="courses[]" value="OE-002 : Entrepreneurship & Innovation" <?= checked('courses','OE-002 : Entrepreneurship & Innovation',$formData) ?> <?= $isReadonly ? 'disabled' : '' ?>>OE-002 : Entrepreneurship & Innovation</label>
        </div>
      </div>

      <div class="full">
        <label class="confirm">
          <input type="checkbox" name="confirm" <?= (isset($formData['confirm']) && $formData['confirm']) ? 'checked' : '' ?> <?= $isReadonly ? 'disabled' : '' ?> required>
          I confirm that all the information above I have provided is correct.
        </label>
      </div>

      <?php if (!$isReadonly): ?>
        <div class="full actions">
          <button type="submit">Submit</button>
          <button type="reset" class="secondary">Reset</button>
          <span class="note">Code: 0002</span>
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
