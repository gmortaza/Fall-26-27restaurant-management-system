<?php
require __DIR__ . "/../partials/header.php";
?>
  <main class="container">
    <div class="auth-box">
      <div class="card error-card">
        <p class="error-code"><?= (int) $status ?></p>
        <h1 class="page-title"><?= htmlspecialchars($heading) ?></h1>
        <p class="page-subtitle"><?= htmlspecialchars($text) ?></p>
        <?php if (isLoggedIn()): ?>
          <a href="index.php?action=<?= htmlspecialchars(dashboardPage((string) ($_SESSION["role"] ?? ""))) ?>" class="btn">Go to my dashboard</a>
        <?php else: ?>
          <a href="index.php?action=home" class="btn">Go to the home page</a>
        <?php endif; ?>
      </div>
    </div>
  </main>
<?php require __DIR__ . "/../partials/footer.php"; ?>
