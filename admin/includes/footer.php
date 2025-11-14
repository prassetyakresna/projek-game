    </div> <!-- End admin-wrapper -->

    <!-- Theme Toggle Button -->
    <button class="theme-toggle" id="themeToggle" aria-label="Toggle Theme">
        <i class="fas fa-moon"></i>
    </button>

    <!-- Admin Scripts -->
    <script src="<?= ADMIN_URL ?>/js/admin-main.js"></script>
    <script>
    // Toggle Sidebar
    document.getElementById('sidebarToggle').addEventListener('click', function() {
        document.querySelector('.sidebar').classList.toggle('collapsed');
        document.querySelector('.main-content').classList.toggle('expanded');
        this.classList.toggle('active');
    });
    </script>
    
    <?php if (isset($includeCharts) && $includeCharts): ?>
    <script src="<?= ADMIN_URL ?>/js/chart-loader.js"></script>
    <script src="<?= ADMIN_URL ?>/js/admin-charts.js"></script>
    <?php endif; ?>
</body>
</html>
