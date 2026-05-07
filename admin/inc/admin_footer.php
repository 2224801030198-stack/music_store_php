<?php
// admin/inc/admin_footer.php
?>
</div> <!-- admin-main -->
</div> <!-- admin-main -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
window.addEventListener('DOMContentLoaded', function() {
	var sidebarToggle = document.getElementById('sidebarToggle');
	var adminSidebar = document.getElementById('adminSidebar');
	var adminMain = document.getElementById('adminMain');
	if (sidebarToggle && adminSidebar && adminMain) {
		sidebarToggle.onclick = function() {
			adminSidebar.classList.toggle('collapsed');
			adminMain.classList.toggle('collapsed');
		};
	}
});
</script>
</body>
</html>