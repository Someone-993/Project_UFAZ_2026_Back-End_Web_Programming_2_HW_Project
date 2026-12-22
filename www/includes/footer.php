  </main>
  <footer class="site-footer wrap">
    <p>Each account has a private task list. Filters and status updates are processed by PHP and SQL. Session visits: <?= (int) ($_SESSION['visit_count'] ?? 0) ?>.</p>
  </footer>
  <?php if (!empty($chartData)): ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
    <script>
      window.chartData = <?= json_encode($chartData, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE) ?>;
    </script>
    <script src="assets/js/charts.js"></script>
  <?php endif; ?>
</body>
</html>
