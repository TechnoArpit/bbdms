(function () {
	"use strict";

	var body = document.body;
	var sidebarToggle = document.querySelector(".admin-sidebar-toggle");
	var sidebarBackdrop = document.querySelector(".admin-sidebar-backdrop");

	function isMobileLayout() {
		return window.innerWidth <= 1024;
	}

	function setSidebarOpen(isOpen) {
		body.classList.toggle("admin-sidebar-open", isOpen);
		if (sidebarToggle) {
			sidebarToggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
		}
	}

	if (sidebarToggle && isMobileLayout()) {
		sidebarToggle.setAttribute("aria-expanded", "false");
	}

	if (sidebarToggle) {
		sidebarToggle.addEventListener("click", function () {
			if (isMobileLayout()) {
				setSidebarOpen(!body.classList.contains("admin-sidebar-open"));
			} else {
				body.classList.toggle("sidebar-collapsed");
				sidebarToggle.setAttribute(
					"aria-expanded",
					body.classList.contains("sidebar-collapsed") ? "false" : "true"
				);
			}
		});
	}

	if (sidebarBackdrop) {
		sidebarBackdrop.addEventListener("click", function () {
			setSidebarOpen(false);
		});
	}

	document.addEventListener("keydown", function (event) {
		if (event.key === "Escape") {
			setSidebarOpen(false);
		}
	});

	window.addEventListener("resize", function () {
		if (!isMobileLayout()) {
			setSidebarOpen(false);
		}
	});

	document.addEventListener("click", function (event) {
		var collapseButton = event.target.closest("[data-panel-collapse]");
		if (collapseButton) {
			var panel = collapseButton.closest(".admin-panel");
			var panelContent = panel && panel.querySelector(".admin-panel-content");
			if (panelContent) {
				var isCollapsed = panel.classList.toggle("is-collapsed");
				collapseButton.setAttribute("aria-expanded", isCollapsed ? "false" : "true");
			}
			return;
		}

		var refreshButton = event.target.closest("[data-panel-refresh]");
		if (refreshButton) {
			window.location.reload();
		}
	});
})();
