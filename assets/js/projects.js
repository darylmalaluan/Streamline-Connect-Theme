(function () {
	var root = document.querySelector("[data-project-filters]");
	var grid = document.querySelector(".project-grid");
	if (!root || !grid) {
		return;
	}

	var buttons = root.querySelectorAll("[data-project-filter]");
	var cards = grid.querySelectorAll("[data-project-capabilities]");
	var empty = grid.querySelector("[data-project-empty]");
	var current = "all";
	var pending = 0;
	var token = 0;

	Array.prototype.forEach.call(buttons, function (button) {
		if (button.classList.contains("is-selected")) {
			current = button.getAttribute("data-project-filter");
		}
	});

	function reduced() {
		return window.matchMedia("(prefers-reduced-motion: reduce)").matches;
	}

	function duration() {
		if (reduced()) {
			return 0;
		}
		var raw = window.getComputedStyle(document.documentElement).getPropertyValue("--duration").trim();
		if (raw.slice(-2) === "ms") {
			return parseFloat(raw) || 500;
		}
		if (raw.slice(-1) === "s") {
			return (parseFloat(raw) || 0.5) * 1000;
		}
		return 500;
	}

	function matches(card, key) {
		var capabilities = (card.getAttribute("data-project-capabilities") || "").split("|");
		return key === "all" || capabilities.indexOf(key) !== -1;
	}

	function select(key) {
		Array.prototype.forEach.call(buttons, function (button) {
			var selected = button.getAttribute("data-project-filter") === key;
			button.classList.toggle("is-selected", selected);
			button.setAttribute("aria-pressed", selected ? "true" : "false");
		});
	}

	function release(card) {
		card.style.position = "";
		card.style.left = "";
		card.style.top = "";
		card.style.width = "";
		card.style.height = "";
		card.style.transform = "";
		card.style.transition = "";
		card.classList.remove("is-leaving", "is-entering");
	}

	function commitLeaving() {
		Array.prototype.forEach.call(cards, function (card) {
			if (!card.classList.contains("is-leaving")) {
				return;
			}
			card.hidden = true;
			release(card);
		});
		grid.style.minHeight = "";
	}

	function paint(key) {
		window.clearTimeout(pending);
		pending = 0;
		commitLeaving();
		var shown = 0;
		Array.prototype.forEach.call(cards, function (card) {
			card.hidden = !matches(card, key);
			release(card);
			if (!card.hidden) {
				shown += 1;
			}
		});
		if (empty) {
			empty.hidden = shown > 0;
			empty.classList.remove("is-leaving", "is-entering");
		}
		grid.style.minHeight = "";
	}

	function apply(key) {
		if (key === current && !pending) {
			return;
		}
		select(key);
		current = key;
		token += 1;
		var id = token;
		var wait = duration();
		if (!wait) {
			paint(key);
			return;
		}

		window.clearTimeout(pending);
		commitLeaving();
		Array.prototype.forEach.call(cards, function (card) {
			card.style.transform = "";
			card.style.transition = "";
		});

		var gridRect = grid.getBoundingClientRect();
		var before = [];
		Array.prototype.forEach.call(cards, function (card) {
			if (card.hidden) {
				return;
			}
			before.push({
				card: card,
				rect: card.getBoundingClientRect(),
				show: matches(card, key)
			});
		});

		var staying = false;
		before.forEach(function (item) {
			if (item.show) {
				staying = true;
				return;
			}
			var card = item.card;
			card.classList.add("is-leaving");
			card.style.position = "absolute";
			card.style.left = (item.rect.left - gridRect.left) + "px";
			card.style.top = (item.rect.top - gridRect.top) + "px";
			card.style.width = item.rect.width + "px";
			card.style.height = item.rect.height + "px";
		});
		if (!staying && before.length) {
			grid.style.minHeight = gridRect.height + "px";
		}

		var entering = [];
		var visible = 0;
		Array.prototype.forEach.call(cards, function (card) {
			if (card.classList.contains("is-leaving")) {
				return;
			}
			var show = matches(card, key);
			var wasHidden = card.hidden;
			card.hidden = !show;
			if (!show) {
				return;
			}
			visible += 1;
			if (wasHidden) {
				card.classList.add("is-entering");
				entering.push(card);
			}
		});
		if (empty) {
			var emptyHidden = empty.hidden;
			empty.hidden = visible > 0;
			empty.classList.remove("is-leaving");
			if (!empty.hidden && emptyHidden) {
				empty.classList.add("is-entering");
				entering.push(empty);
			}
		}

		var movers = [];
		before.forEach(function (item) {
			if (!item.show) {
				return;
			}
			var next = item.card.getBoundingClientRect();
			var dx = item.rect.left - next.left;
			var dy = item.rect.top - next.top;
			if (Math.abs(dx) < 0.5 && Math.abs(dy) < 0.5) {
				return;
			}
			item.card.style.transition = "none";
			item.card.style.transform = "translate(" + dx + "px, " + dy + "px)";
			movers.push(item.card);
		});
		if (movers.length) {
			movers[0].getBoundingClientRect();
		}

		window.requestAnimationFrame(function () {
			window.requestAnimationFrame(function () {
				if (id !== token) {
					return;
				}
				movers.forEach(function (card) {
					card.style.transition = "";
					card.style.transform = "";
				});
				entering.forEach(function (node) {
					node.classList.remove("is-entering");
				});
			});
		});

		pending = window.setTimeout(function () {
			pending = 0;
			if (id !== token) {
				return;
			}
			commitLeaving();
		}, wait);
	}

	root.addEventListener("click", function (event) {
		var button = event.target.closest("[data-project-filter]");
		if (!button || !root.contains(button)) {
			return;
		}
		apply(button.getAttribute("data-project-filter"));
	});
})();
