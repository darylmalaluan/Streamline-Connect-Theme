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

	var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

	function focusWithoutScroll(node) {
		if (!node) {
			return;
		}
		var root = document.documentElement;
		var previous = root.style.scrollBehavior;
		root.style.scrollBehavior = "auto";
		node.focus({ preventScroll: true });
		root.style.scrollBehavior = previous;
	}

	function clearClose(card) {
		var overlay = card.querySelector(".leader-overlay");
		if (card._slcCloseTimer) {
			window.clearTimeout(card._slcCloseTimer);
			card._slcCloseTimer = 0;
		}
		if (card._slcOpenTimer) {
			window.clearTimeout(card._slcOpenTimer);
			card._slcOpenTimer = 0;
		}
		if (overlay && card._slcOnClose) {
			overlay.removeEventListener("transitionend", card._slcOnClose);
			card._slcOnClose = null;
		}
		if (card._slcOnOpen) {
			var close = card.querySelector(".leader-close");
			if (close) {
				close.removeEventListener("transitionend", card._slcOnOpen);
			}
			if (overlay) {
				overlay.removeEventListener("transitionend", card._slcOnOpen);
			}
			card._slcOnOpen = null;
		}
	}

	function finishClose(card) {
		var overlay = card.querySelector(".leader-overlay");
		clearClose(card);
		if (!overlay || card.classList.contains("is-open")) {
			return;
		}
		overlay.hidden = true;
		card.classList.remove("is-closing");
		var back = card._slcReturnFocus;
		card._slcReturnFocus = null;
		if (back) {
			focusWithoutScroll(back);
		}
	}

	function closeCard(card, returnFocus) {
		var overlay = card.querySelector(".leader-overlay");
		var button = card.querySelector(".leader-more");
		if (!overlay || !card.classList.contains("is-open")) {
			return;
		}
		clearClose(card);
		card._slcReturnFocus = returnFocus ? button : null;
		card.classList.add("is-closing");
		card.classList.remove("is-open");
		if (button) {
			button.setAttribute("aria-expanded", "false");
		}
		if (reduceMotion) {
			finishClose(card);
			return;
		}
		card._slcOnClose = function (event) {
			if (event.target !== overlay || event.propertyName.indexOf("transform") === -1) {
				return;
			}
			finishClose(card);
		};
		overlay.addEventListener("transitionend", card._slcOnClose);
		card._slcCloseTimer = window.setTimeout(function () {
			finishClose(card);
		}, 400);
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
		clearClose(card);
		card.classList.remove("is-closing");
		overlay.hidden = false;
		if (reduceMotion) {
			card.classList.add("is-open");
		} else {
			void overlay.offsetWidth;
			card.classList.add("is-open");
		}
		if (button) {
			button.setAttribute("aria-expanded", "true");
		}
		var close = card.querySelector(".leader-close");
		if (!close) {
			return;
		}
		if (reduceMotion) {
			focusWithoutScroll(close);
			return;
		}
		card._slcOnOpen = function (event) {
			if (event.target !== close || (event.propertyName !== "opacity" && event.propertyName !== "transform")) {
				return;
			}
			close.removeEventListener("transitionend", card._slcOnOpen);
			card._slcOnOpen = null;
			if (card.classList.contains("is-open")) {
				focusWithoutScroll(close);
			}
		};
		close.addEventListener("transitionend", card._slcOnOpen);
		card._slcOpenTimer = window.setTimeout(function () {
			card._slcOpenTimer = 0;
			if (!card._slcOnOpen || !card.classList.contains("is-open")) {
				return;
			}
			close.removeEventListener("transitionend", card._slcOnOpen);
			card._slcOnOpen = null;
			focusWithoutScroll(close);
		}, 700);
	}

	cards.forEach(function (card) {
		var more = card.querySelector(".leader-more");
		var close = card.querySelector(".leader-close");
		if (more) {
			more.addEventListener("mousedown", function (event) {
				event.preventDefault();
			});
			more.addEventListener("click", function () {
				if (card.classList.contains("is-open")) {
					closeCard(card, true);
					return;
				}
				openCard(card);
			});
		}
		if (close) {
			close.addEventListener("mousedown", function (event) {
				event.preventDefault();
			});
			close.addEventListener("click", function () {
				closeCard(card, true);
			});
		}
	});

	document.addEventListener("keydown", function (event) {
		if (event.key !== "Escape") {
			return;
		}
		cards.forEach(function (card) {
			closeCard(card);
		});
	});

	revealButtons();
	window.addEventListener("resize", revealButtons);
})();
