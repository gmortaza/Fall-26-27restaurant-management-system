<?php
$details = $details ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Something went wrong | RMS</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <main class="container">
    <div class="auth-box">
      <div class="card error-card">
        <p class="error-code">500</p>
        <h1 class="page-title">Something went wrong</h1>
        <p class="page-subtitle">The system cannot process your request right now. Please try again in a few minutes.</p>
        <p class="hint">Check that MySQL is running and your database configuration in config/db.php is valid.</p>
        <?php if ($details !== ""): ?>
          <p class="message error"><?= htmlspecialchars($details) ?></p>
        <?php endif; ?>
        <a href="index.php?action=home" class="btn">Try again</a>
      </div>
    </div>
  </main>
</body>
</html>
