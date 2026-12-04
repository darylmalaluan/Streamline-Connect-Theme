(function () {
	var cards = Array.prototype.slice.call(document.querySelectorAll(".leader-card"));
	if (!cards.length) {
		return;
	}

	function overflows(bio) {
		if (!bio || !bio.parentNode) {
			return false;
		}
		var probe = bio.cloneNode(true);
		probe.style.setProperty("-webkit-line-clamp", "unset", "important");
		probe.style.setProperty("line-clamp", "unset", "important");
		probe.style.setProperty("-webkit-box-orient", "unset", "important");
		probe.style.setProperty("display", "block", "important");
		probe.style.setProperty("overflow", "visible", "important");
		probe.style.setProperty("position", "absolute", "important");
		probe.style.setProperty("visibility", "hidden", "important");
		probe.style.setProperty("height", "auto", "important");
		probe.style.setProperty("max-height", "none", "important");
		probe.style.width = bio.getBoundingClientRect().width + "px";
		bio.parentNode.appendChild(probe);
		var full = probe.scrollHeight;
		probe.remove();
		return full > bio.clientHeight + 1;
	}

	function revealButtons() {
		cards.forEach(function (card) {
			var button = card.querySelector(".leader-more");
			var bio = card.querySelector(".leader-bio");
			if (!button) {
				return;
			}
			if ("true" === button.getAttribute("data-always")) {
				button.hidden = false;
				return;
			}
			button.hidden = !overflows(bio);
		});
	}

	function closeCard(card) {
		var overlay = card.querySelector(".leader-overlay");
		var button = card.querySelector(".leader-more");
		if (!overlay || !card.classList.contains("is-open")) {
			return;
		}
		card.classList.add("is-closing");
		card.classList.remove("is-open");
		if (button) {
			button.setAttribute("aria-expanded", "false");
		}
		window.setTimeout(function () {
			overlay.hidden = true;
			card.classList.remove("is-closing");
		}, 260);
	}

	function openCard(card) {
		cards.forEach(function (other) {
			if (other !== card) {
				closeCard(other);
			}
		});
		var overlay = card.querySelector(".leader-overlay");
		var button = card.querySelector(".leader-more");
		if (!overlay) {
			return;
		}
		overlay.hidden = false;
		window.requestAnimationFrame(function () {
			card.classList.add("is-open");
		});
		if (button) {
			button.setAttribute("aria-expanded", "true");
		}
		var close = card.querySelector(".leader-close");
		if (close) {
			close.focus();
		}
	}

	cards.forEach(function (card) {
		var more = card.querySelector(".leader-more");
		var close = card.querySelector(".leader-close");
		if (more) {
			more.addEventListener("click", function () {
				if (card.classList.contains("is-open")) {
					closeCard(card);
					return;
				}
				openCard(card);
			});
		}
		if (close) {
			close.addEventListener("click", function () {
				closeCard(card);
				if (more) {
					more.focus();
				}
			});
		}
	});

	document.addEventListener("keydown", function (event) {
		if (event.key !== "Escape") {
			return;
		}
		cards.forEach(closeCard);
	});

	revealButtons();
	window.addEventListener("resize", revealButtons);
})();
