(function () {
	var dialog = document.querySelector(".project-lightbox");
	var photo = dialog && dialog.querySelector(".project-lightbox-photo");
	var close = dialog && dialog.querySelector(".project-lightbox-close");
	var buttons = Array.prototype.slice.call(document.querySelectorAll(".project-photo-open"));
	var last = null;
	var token = 0;

	if (!dialog || !photo || !buttons.length) {
		return;
	}

	function openPhoto(button) {
		var tile = button.querySelector("img");
		if (!tile) {
			return;
		}
		photo.src = button.getAttribute("data-full") || tile.currentSrc || tile.getAttribute("src") || "";
		photo.alt = tile.alt || "";
		if (tile.getAttribute("width")) {
			photo.setAttribute("width", tile.getAttribute("width"));
		}
		if (tile.getAttribute("height")) {
			photo.setAttribute("height", tile.getAttribute("height"));
		}
		last = button;
		token += 1;
		dialog.showModal();
		document.documentElement.classList.add("project-lightbox-open");
	}

	buttons.forEach(function (button) {
		button.addEventListener("click", function () {
			openPhoto(button);
		});
	});

	function fadeMs() {
		var value = window.getComputedStyle(dialog).transitionDuration || "";
		var longest = 0;
		value.split(",").forEach(function (part) {
			var number = parseFloat(part);
			if (!number) {
				return;
			}
			longest = Math.max(longest, part.indexOf("ms") === -1 ? number * 1000 : number);
		});
		return longest;
	}

	function releasePhoto() {
		document.documentElement.classList.remove("project-lightbox-open");
		photo.removeAttribute("src");
	}

	function closePhoto() {
		if (dialog.open) {
			dialog.close();
		}
	}

	dialog.addEventListener("click", function (event) {
		if (event.target === dialog) {
			closePhoto();
		}
	});

	if (close) {
		close.addEventListener("click", function () {
			closePhoto();
		});
	}

	dialog.addEventListener("close", function () {
		var wait = fadeMs();
		var mine = token;
		if (last) {
			last.focus({ preventScroll: true });
		}
		if (!wait) {
			if (mine === token) {
				releasePhoto();
			}
			return;
		}
		var done = false;
		function finish() {
			if (done) {
				return;
			}
			done = true;
			dialog.removeEventListener("transitionend", onEnd);
			if (mine !== token) {
				return;
			}
			releasePhoto();
		}
		function onEnd(event) {
			if (event.target === dialog && event.propertyName === "opacity") {
				finish();
			}
		}
		dialog.addEventListener("transitionend", onEnd);
		window.setTimeout(finish, wait + 50);
	});
})();
