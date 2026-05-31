<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Details Table</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<header class="header">
  <div class="header-left">
    <img src="assets/images/LOGO.png" alt="University Logo" class="logo">
  </div>

  <div class="header-right">
    <div class="header-content">
      <p class="welcome-text">Welcome, <strong><?= htmlspecialchars($user['fullname']); ?></strong></p>
      <h1 class="project-title">UNiDIGI FORM PORTAL</h1>
    </div>

    <!-- Centered Logout Button -->
    <div class="logout-container">
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>
  </div>
</header>

  <!-- Table Section -->
  <div class="table-container">
    <table class="form-table">
      <thead>
        <tr>
          <th>Form Name</th>
          <th>Description</th>
          <th>Form Code</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Student Form</td>
          <td>Comprehensive Student Information Record</td>
          <td><a href="0001.php" target="_blank" rel="noopener noreferrer">0001</a></td>
        </tr>
        <tr>
          <td>Course Selection Form</td>
          <td>Course Enrollment And Subject Preference Form</td>
          <td><a href="0002.php" target="_blank" rel="noopener noreferrer">0002</a></td>
        </tr>
        <tr>
          <td>Club Selection Form</td>
          <td>Application For Club Enrollment And Participation</td>
          <td><a href="0003.php" target="_blank" rel="noopener noreferrer">0003</a></td>
        </tr>
        <tr>
          <td>Student Leave Form</td>
          <td>Request For Student Leave Or Absence Approval</td>
          <td><a href="0004.php" target="_blank" rel="noopener noreferrer">0004</a></td>
        </tr>
        <tr>
          <td>Medical Leave Form</td>
          <td>Application For Medical Leave Or Absence</td>
          <td><a href="0005.php" target="_blank" rel="noopener noreferrer">0005</a></td>
        </tr>
        <tr>
          <td>Feedback Form</td>
          <td>Student Course And Faculty Feedback Submission</td>
          <td><a href="0006.php" target="_blank" rel="noopener noreferrer">0006</a></td>
        </tr>
        <tr>
          <td>Internship/Placement Form</td>
          <td>Internship or Placement Registration & Details Form</td>
          <td><a href="0007.php" target="_blank" rel="noopener noreferrer">0007</a></td>
        </tr>
      </tbody>
    </table>
  </div>

</body>
</html>
