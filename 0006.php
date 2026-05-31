<?php
session_start();

// Require login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// File storage
$dataFile = __DIR__ . "/submissions/form_0006.json";
if (!file_exists(dirname($dataFile))) mkdir(dirname($dataFile), 0777, true);
$records = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];

$formData = null;

// Helper to check rating radio buttons
function checkedVal($formData, $field, $val) {
    return (isset($formData[$field]) && $formData[$field] == $val) ? 'checked' : '';
}

// ---------- Handle submission ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pull user info from session
    $userUrn   = $_SESSION['user']['urn'];
    $userName  = $_SESSION['user']['fullname'];

    $formData = [
        'user_urn'     => $userUrn,
        'user_name'    => $userName,
        'fb1' => $_POST['fb1'] ?? '',
        'fb2' => $_POST['fb2'] ?? '',
        'fb3' => $_POST['fb3'] ?? '',
        'fb4' => $_POST['fb4'] ?? '',
        'fb5' => $_POST['fb5'] ?? '',
        'fb6' => $_POST['fb6'] ?? '',
        'fb7' => $_POST['fb7'] ?? '',
        'submitted_at' => date('c')
    ];

    $records[] = $formData;
    file_put_contents($dataFile, json_encode($records, JSON_PRETTY_PRINT));

    // Redirect to show popup and keep user on this page
    header("Location: 0006.php?submitted=true");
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

// Read-only flag
$isReadonly = isset($formData) && !empty($formData);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>0006 • Feedback Form</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="forms.css">
  <style>
    .readonly input,
    .readonly textarea,
    .readonly select {
      background: #f4f4f4;
      border: 1px solid #ccc;
      cursor: not-allowed;
    }
    .readonly label { cursor: not-allowed; }
    .readonly .feedback-rating label { pointer-events: none; }
    .readonly input[type=radio]:checked + label {
      color: #444;
      font-weight: 600;
    }
    .feedback-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 8px 0;
      border-bottom: 1px solid #eee;
    }
    .feedback-row > div { flex: 1; text-align: center; }
    .feedback-rating label { margin: 0 5px; }
    .feedback-row div:first-child { text-align: left; flex: 1.5; }
    .feedback-row div:nth-child(2) { text-align: left; flex: 1.2; }
  </style>
</head>

<body>

  <div class="header">
    <a href="index.php">← Back to UNiDIGI Form Portal</a>
  </div>

  <div class="wrap card">
    <header><h1>0006 — FEEDBACK FORM</h1></header>

    <form class="form <?= $isReadonly ? 'readonly' : '' ?>" method="POST">

      <!-- Auto-filled identity (readonly) -->
      <div>
        <label for="urn">URN</label>
        <input id="urn" name="urn" readonly required value="<?= htmlspecialchars($_SESSION['user']['urn']) ?>">
      </div>

      <div>
        <label for="name">Full Name</label>
        <input id="name" name="name" readonly required value="<?= htmlspecialchars($_SESSION['user']['fullname']) ?>">
      </div>

      <div class="full section-title">Course Feedback</div>

      <!-- Table header -->
      <div class="full feedback-row" style="font-weight:700; border-top:2px solid #e5e7eb;">
        <div>Course Name</div>
        <div>Faculty Name</div>
        <div>Faculty Feedback (Ratings)</div>
      </div>

      <?php
      $rows = [
        ['Design & Analysis Of Algorithm — CE300E', 'Pradip Salve — SE1399', 'fb1'],
        ['Entrepreneurship & Innovation — GIN282', 'Pirzada Navid Gul — PS1429', 'fb2'],
        ['Java Programming — CE303E', 'Mitali Dey — SE1619', 'fb3'],
        ['Management Information System — GLO228', 'Ashish Gaigol — SE1787', 'fb4'],
        ['Microprocessor & Micro Controller — RO302E', 'Ajitkumar Pundge — SE1520', 'fb5'],
        ['Service Oriented Architecture — SF300E', 'Poonamkumar Hanwate — SE1620', 'fb6'],
        ['Software Engineering & Design — CE302E', 'Priyanka Patil — SE1624', 'fb7']
      ];

      foreach ($rows as $r):
        [$course, $faculty, $field] = $r; ?>
        <div class="full feedback-row">
          <div><?= htmlspecialchars($course) ?></div>
          <div><?= htmlspecialchars($faculty) ?></div>
          <div class="feedback-rating">
            <?php for ($i=1; $i<=5; $i++): ?>
              <label>
                <input type="radio"
                       name="<?= $field ?>"
                       value="<?= $i ?>"
                       <?= checkedVal($formData, $field, $i) ?>
                       <?= $isReadonly ? 'disabled' : '' ?>
                       required> <?= $i ?>
              </label>
            <?php endfor; ?>
          </div>
        </div>
      <?php endforeach; ?>

      <?php if (!$isReadonly): ?>
        <div class="full actions">
          <button type="submit">Submit</button>
          <button type="reset" class="secondary">Reset</button>
          <span class="note">Code: 0006</span>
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

  <!-- Include shared popup -->
  <?php include 'popup.php'; ?>

</body>
</html>
