(function () {
	var root = document.querySelector("[data-project-filters]");
	var grid = document.querySelector(".project-grid");
	if (!root || !grid) {
		return;
	}

	var buttons = root.querySelectorAll("[data-project-filter]");
	var cards = grid.querySelectorAll("[data-project-capabilities]");
	var empty = grid.querySelector("[data-project-empty]");

	function apply(key) {
		var visible = 0;
		Array.prototype.forEach.call(buttons, function (button) {
			var selected = button.getAttribute("data-project-filter") === key;
			button.classList.toggle("is-selected", selected);
			button.setAttribute("aria-pressed", selected ? "true" : "false");
		});
		Array.prototype.forEach.call(cards, function (card) {
			var capabilities = (card.getAttribute("data-project-capabilities") || "").split("|");
			var hide = key !== "all" && capabilities.indexOf(key) === -1;
			card.hidden = hide;
			if (!hide) {
				visible += 1;
			}
		});
		if (empty) {
			empty.hidden = visible > 0;
		}
	}

	root.addEventListener("click", function (event) {
		var button = event.target.closest("[data-project-filter]");
		if (!button || !root.contains(button)) {
			return;
		}
		apply(button.getAttribute("data-project-filter"));
	});
})();
