(function () {
	'use strict';
	var toggle = document.getElementById('sidebarToggle');
	if (toggle) {
		toggle.addEventListener('click', function () {
			document.body.classList.toggle('sidebar-open');
		});
	}
})();
