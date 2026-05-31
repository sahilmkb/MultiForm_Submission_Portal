<?php
session_start();

// Require login
if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

// ---------- Storage paths ----------
$dataFile  = __DIR__ . "/submissions/form_0005.json";
$uploadDir = __DIR__ . "/submissions/certificates/";
if (!file_exists(dirname($dataFile))) mkdir(dirname($dataFile), 0777, true);
if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);

// Load previous data
$records  = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];
$formData = null;

// ---------- Handle form submission ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // User info from session
    $userUrn   = $_SESSION['user']['urn'];
    $userEmail = $_SESSION['user']['email'];
    $userName  = $_SESSION['user']['fullname'];

    // File upload
    $certificatePath = '';
    if (isset($_FILES['certificate']) && $_FILES['certificate']['error'] === UPLOAD_ERR_OK) {
        $tmp  = $_FILES['certificate']['tmp_name'];
        $name = basename($_FILES['certificate']['name']);
        $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $allowed = ['pdf','jpg','jpeg','png'];
        if (in_array($ext, $allowed)) {
            $newName = uniqid("cert_").".$ext";
            $destination = $uploadDir.$newName;
            move_uploaded_file($tmp, $destination);
            $certificatePath = "submissions/certificates/".$newName;
        }
    }

    $formData = [
        'user_urn'   => $userUrn,
        'user_email' => $userEmail,
        'user_name'  => $userName,
        'issue'        => $_POST['issue'] ?? '',
        'certificate'  => $certificatePath,
        'from_date'    => $_POST['from_date'] ?? '',
        'to_date'      => $_POST['to_date'] ?? '',
        'reason'       => $_POST['reason'] ?? '',
        'submitted_at' => date('c')
    ];

    $records[] = $formData;
    file_put_contents($dataFile, json_encode($records, JSON_PRETTY_PRINT));

    header("Location: 0005.php?submitted=true");
    exit;
}

// ---------- Filter: only show current user's submission ----------
if (isset($_GET['view']) && $_GET['view'] === 'true' && !empty($records)) {
    $currentUrn = $_SESSION['user']['urn'];
    $userSubmissions = array_filter($records, function ($r) use ($currentUrn) {
        return isset($r['user_urn']) && $r['user_urn'] === $currentUrn;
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
<title>0005 • Medical Leave Form</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="forms.css">
<style>
  .readonly input, .readonly textarea, .readonly select {
    background:#f4f4f4;
    border:1px solid #ccc;
    cursor:not-allowed;
  }
  .readonly .file-link { display:block; margin-top:8px; }
  .readonly label { cursor:not-allowed; }
</style>
</head>

<body>

<div class="header">
  <a href="index.php">← Back</a>
</div>

<div class="wrap card">
<header><h1>0005 — MEDICAL LEAVE FORM</h1></header>

<form class="form <?= $isReadonly ? 'readonly' : '' ?>" method="POST" enctype="multipart/form-data">

  <!-- Auto-filled identity -->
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
    <label>Medical Issue</label>
    <input name="issue" required value="<?= htmlspecialchars($formData['issue'] ?? '') ?>" <?= $isReadonly ? 'disabled' : '' ?>>
  </div>

  <div>
    <label for="certificate">Medical Certificate Upload</label>
    <?php if (!$isReadonly): ?>
      <input type="file" id="certificate" name="certificate" accept=".pdf,.jpg,.jpeg,.png" required>
    <?php else: ?>
      <?php if (!empty($formData['certificate'])): ?>
        <a href="<?= htmlspecialchars($formData['certificate']) ?>" target="_blank" rel="noopener noreferrer" class="file-link">View Uploaded Certificate</a>
      <?php else: ?>
        <span>No certificate uploaded</span>
      <?php endif; ?>
    <?php endif; ?>
  </div>

  <div>
    <label>From Date</label>
    <input type="date" name="from_date" required value="<?= htmlspecialchars($formData['from_date'] ?? '') ?>" <?= $isReadonly ? 'disabled' : '' ?>>
  </div>

  <div>
    <label>To Date</label>
    <input type="date" name="to_date" required value="<?= htmlspecialchars($formData['to_date'] ?? '') ?>" <?= $isReadonly ? 'disabled' : '' ?>>
  </div>

  <div class="full">
    <label for="reason">Reason Summary</label>
    <textarea id="reason" name="reason" required <?= $isReadonly ? 'disabled' : '' ?>><?= htmlspecialchars($formData['reason'] ?? '') ?></textarea>
  </div>

  <?php if (!$isReadonly): ?>
    <div class="full actions">
      <button type="submit">Submit</button>
      <button type="reset" class="secondary">Reset</button>
      <span class="note">Code: 0005</span>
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
