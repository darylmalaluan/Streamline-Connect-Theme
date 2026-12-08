(function () {
	var dialog = document.querySelector(".about-lightbox");
	var photo = dialog && dialog.querySelector(".about-lightbox-photo");
	var close = dialog && dialog.querySelector(".about-lightbox-close");
	var buttons = Array.prototype.slice.call(document.querySelectorAll(".about-shot-open"));
	var last = null;

	if (!dialog || !photo || !buttons.length) {
		return;
	}

	function openPhoto(button) {
		var tile = button.querySelector("img");
		if (!tile) {
			return;
		}
		photo.src = tile.getAttribute("src") || "";
		photo.alt = tile.alt || "";
		if (tile.getAttribute("width")) {
			photo.setAttribute("width", tile.getAttribute("width"));
		}
		if (tile.getAttribute("height")) {
			photo.setAttribute("height", tile.getAttribute("height"));
		}
		last = button;
		dialog.showModal();
		document.documentElement.classList.add("about-lightbox-open");
	}

	buttons.forEach(function (button) {
		button.addEventListener("click", function () {
			openPhoto(button);
		});
	});

	dialog.addEventListener("click", function (event) {
		if (event.target === dialog) {
			dialog.close();
		}
	});

	if (close) {
		close.addEventListener("click", function () {
			dialog.close();
		});
	}

	dialog.addEventListener("close", function () {
		document.documentElement.classList.remove("about-lightbox-open");
		photo.removeAttribute("src");
		if (last) {
			last.focus({ preventScroll: true });
		}
	});
})();
