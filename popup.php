<?php
// -------------------------
// Auto-detect form context
// -------------------------
$currentFile = basename($_SERVER['PHP_SELF']);
$formCode = strtoupper(pathinfo($currentFile, PATHINFO_FILENAME));

// Optional: map code → human name
$formNames = [
  '0001' => 'Student Details Form',
  '0002' => 'Course Selection Form',
  '0003' => 'Club Enrollment Form',
  '0004' => 'Student Leave Form',
  '0005' => 'Medical Leave Form',
  '0006' => 'Feedback Form',
  '0007' => 'Internship / Placement Form'
];

$formName = $formNames[$formCode] ?? 'Form';
$viewPage = "{$formCode}.php?view=true";
?>

<!-- Popup Structure -->
<div class="overlay" id="popupOverlay">
  <div class="popup">
    <h2>Your <?= htmlspecialchars($formCode) ?> — <?= htmlspecialchars($formName) ?> has been submitted successfully!</h2>
    <div class="popup-buttons">
      <button class="home" onclick="window.location.href='index.php'">Go to Homepage</button>
      <button class="view" onclick="window.location.href='<?= $viewPage ?>'">View Your Submission</button>
    </div>
  </div>
</div>

<style>
  /* Overlay background */
  .overlay {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0, 0, 0, 0.55);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    visibility: hidden;
    opacity: 0;
    transition: opacity 0.3s ease, visibility 0.3s ease;
  }

  /* Popup box */
  .popup {
    background: #fff;
    padding: 35px 45px;
    border-radius: 12px;
    text-align: center;
    max-width: 480px;
    width: 90%;
    box-shadow: 0 8px 25px rgba(0,0,0,0.25);
    font-family: 'Poppins', Arial, sans-serif;
    animation: popupFade 0.3s ease;
  }

  .popup h2 {
    margin-bottom: 25px;
    font-size: 20px;
    color: #333;
    font-weight: 600;
    line-height: 1.4;
  }

  /* Buttons layout */
  .popup-buttons {
    display: flex;
    justify-content: center;
    gap: 20px;
  }

  /* Base button styling */
  .popup button {
    padding: 10px 22px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    font-family: inherit;
    transition: all 0.2s ease;
    font-size: 15px;
  }

  /* Button color themes matching portal */
  .popup button.home {
    background: #b51c1c;
    color: white;
  }
  .popup button.view {
    background: #0033cc;
    color: white;
  }

  /* Hover effects */
  .popup button:hover {
    transform: scale(1.05);
    opacity: 0.95;
  }

  /* Show state */
  .overlay.show {
    visibility: visible;
    opacity: 1;
  }

  @keyframes popupFade {
    from { transform: translateY(15px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
  }

  /* Responsive */
  @media (max-width: 600px) {
    .popup {
      padding: 25px 20px;
    }
    .popup h2 {
      font-size: 18px;
    }
    .popup-buttons {
      flex-direction: column;
      gap: 10px;
    }
    .popup button {
      width: 100%;
    }
  }
</style>

<script>
  function showPopup() {
    document.getElementById("popupOverlay").classList.add("show");
  }

  // Automatically show popup if redirected with ?submitted=true
  window.onload = function() {
    const params = new URLSearchParams(window.location.search);
    if (params.get("submitted") === "true") {
      showPopup();
    }
  };
</script>
