  <footer class="footer">
    &copy; <?= date("Y") ?> Restaurant Management System
  </footer>

  <script src="assets/js/common.js"></script>
  <?php foreach ($scripts ?? [] as $script): ?>
    <script src="assets/js/<?= htmlspecialchars((string) $script) ?>"></script>
  <?php endforeach; ?>
</body>
</html>

