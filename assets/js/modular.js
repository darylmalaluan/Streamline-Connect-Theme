(function () {
	var root = document.querySelector("[data-modular-accordion]");
	if (!root) {
		return;
	}

	var panels = Array.prototype.slice.call(root.querySelectorAll("[data-modular-panel]"));
	var reduce = window.matchMedia("(prefers-reduced-motion: reduce)");
	var desktop = window.matchMedia("(min-width: 1024px)");
	var timer = null;
	var index = 0;

	function open(next) {
		index = next;
		panels.forEach(function (panel, item) {
			var on = item === index;
			panel.classList.toggle("is-open", on);
			var button = panel.querySelector(".modular-panel-toggle");
			if (button) {
				button.setAttribute("aria-expanded", on ? "true" : "false");
			}
		});
	}

	panels.forEach(function (panel, item) {
		var button = panel.querySelector(".modular-panel-toggle");
		if (!button) {
			return;
		}
		button.addEventListener("click", function () {
			open(item);
		});
	});

	function stop() {
		if (timer) {
			window.clearInterval(timer);
			timer = null;
		}
	}

	function start() {
		stop();
		if (reduce.matches || !desktop.matches || panels.length < 2) {
			return;
		}
		timer = window.setInterval(function () {
			open((index + 1) % panels.length);
		}, 2500);
	}

	root.addEventListener("mouseenter", stop);
	root.addEventListener("mouseleave", start);
	root.addEventListener("focusin", stop);
	root.addEventListener("focusout", function (event) {
		if (!root.contains(event.relatedTarget)) {
			start();
		}
	});
	desktop.addEventListener("change", start);
	start();
})();
