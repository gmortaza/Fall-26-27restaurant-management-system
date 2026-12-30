<?php
$pageTitle   = $title ?? "RMS";
$currentRole = (string) ($_SESSION["role"] ?? "");
$displayName = (string) ($_SESSION["name"] ?? $_SESSION["full_name"] ?? "User");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?> | RMS</title>
  <link rel="stylesheet" href="assets/css/style.Css">
</head>
<body>

  <header class="header">
    <a href="index.php?action=home" class="logo">R<span>MS</span></a>

    <div class="user-info">
      <?php if (isLoggedIn()): ?>
        <span class="badge <?= htmlspecialchars(strtolower($currentRole)) ?>"><?= htmlspecialchars($currentRole) ?></span>
        <span class="profile-link"><?= htmlspecialchars($displayName) ?></span>
        <form action="index.php?action=logout" method="post">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrfToken()) ?>">
          <button type="submit" class="btn btn-small btn-light">Logout</button>
        </form>
      <?php else: ?>
        <a href="index.php?action=login" class="btn btn-small btn-light">Login</a>
        <a href="index.php?action=register" class="btn btn-small">Register</a>
      <?php endif; ?>
    </div>
  </header>

  <?php if (isLoggedIn() && currentPage() !== "home"): ?>
    <nav class="topnav">
      <?php foreach (getMenu($currentRole) as $actionName => $label): ?>
        <a href="index.php?action=<?= htmlspecialchars($actionName) ?>"<?php if ($actionName === currentPage()) echo ' class="active"'; ?>>
          <?= htmlspecialchars($label) ?>
        </a>
      <?php endforeach; ?>
    </nav>
  <?php else: ?>
    <nav class="topnav">
      <?php if (isLoggedIn()): ?>
        <a href="index.php?action=<?= htmlspecialchars(dashboardPage($currentRole)) ?>">My Dashboard</a>
      <?php endif; ?>
      <a href="index.php?action=home"<?php if (currentPage() === "home") echo ' class="active"'; ?>>Home</a>
    </nav>
  <?php endif; ?>
