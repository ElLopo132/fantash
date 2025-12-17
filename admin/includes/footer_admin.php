</div> </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const btnOpen = document.getElementById('sidebarCollapse');
        const btnClose = document.getElementById('dismiss');

        btnOpen.addEventListener('click', function () {
            sidebar.classList.add('active');
            overlay.classList.add('active');
        });
        function closeMenu() {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        }

        btnClose.addEventListener('click', closeMenu);
        overlay.addEventListener('click', closeMenu);
    });
</script>

</body>
</html>