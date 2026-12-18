(function () {
	var form = document.querySelector(".contact-form");
	if (!form) {
		return;
	}

	var typeField = form.querySelector("#enquiry-type");
	var capability = form.querySelector("#capability");
	var projectFields = form.querySelector("[data-contact-project]");
	var fileFields = form.querySelector("[data-contact-file]");
	var fileInput = form.querySelector("#resume");
	var fileName = form.querySelector("[data-contact-file-name]");
	var fileChoose = form.querySelector("[data-contact-choose]");
	var fileRemove = form.querySelector("[data-contact-remove]");
	var emptyLabel = fileName ? fileName.textContent : "No file chosen";
	var routes = {
		"/capabilities/communications-infrastructure/": "Communications infrastructure",
		"/capabilities/power-and-energy/": "Power and energy",
		"/capabilities/modular-infrastructure/": "Modular infrastructure",
		"/products/data-rooms/": "Data Rooms",
		"/products/facilities/": "Facilities"
	};
	var aliases = {
		"communications-infrastructure": "Communications infrastructure",
		"communications": "Communications infrastructure",
		"power-and-energy": "Power and energy",
		"power": "Power and energy",
		"modular-infrastructure": "Modular infrastructure",
		"modular": "Modular infrastructure",
		"data-rooms": "Data Rooms",
		"communication-equipment-rooms": "Communication Equipment Rooms",
		"modular-data-centres": "Modular Data Centres",
		"facilities": "Facilities"
	};

	function selectValue(select, value) {
		if (!select || !value) {
			return;
		}
		Array.prototype.forEach.call(select.options, function (option) {
			if (option.text === value || option.value === value) {
				select.value = option.value;
			}
		});
	}

	function showFile(file) {
		if (fileName) {
			fileName.textContent = file && file.name ? file.name : emptyLabel;
		}
		if (fileRemove) {
			fileRemove.hidden = !(file && file.name);
		}
	}

	function clearFile() {
		if (fileInput) {
			fileInput.value = "";
		}
		showFile(null);
	}

	function updateEnquiryType() {
		var value = typeField ? typeField.value : "";
		if (projectFields) {
			projectFields.hidden = value !== "Project enquiry";
		}
		if (fileFields) {
			fileFields.hidden = value !== "Careers / Employment";
		}
		if (value !== "Careers / Employment") {
			clearFile();
		}
		Array.prototype.forEach.call(form.querySelectorAll("[data-contact-helper]"), function (helper) {
			helper.hidden = helper.getAttribute("data-contact-helper") !== (value === "Careers / Employment" ? "careers" : "default");
		});
	}

	if (typeField) {
		typeField.addEventListener("change", updateEnquiryType);
	}

	if (fileChoose && fileInput) {
		fileChoose.addEventListener("click", function () {
			fileInput.click();
		});
	}

	if (fileInput) {
		fileInput.addEventListener("change", function () {
			showFile(fileInput.files && fileInput.files[0]);
		});
	}

	if (fileRemove) {
		fileRemove.addEventListener("click", function () {
			clearFile();
		});
	}

	var params = new URLSearchParams(window.location.search);
	var requested = params.get("capability") || "";
	var prefill = aliases[requested] || "";

	if (!prefill && document.referrer) {
		try {
			var path = new URL(document.referrer).pathname;
			if (path.slice(-1) !== "/") {
				path += "/";
			}
			prefill = routes[path] || "";
		} catch (error) {
			prefill = "";
		}
	}

	if (prefill) {
		selectValue(typeField, "Project enquiry");
		selectValue(capability, prefill);
	}

	updateEnquiryType();

	var submit = form.querySelector(".contact-submit");
	var submitLabel = submit ? submit.value : "Send enquiry";

	function syncSubmit() {
		if (!submit) {
			return;
		}
		var privacy = form.querySelector('.contact-consent input[type="checkbox"]');
		submit.classList.toggle("is-inactive", !privacy || !privacy.checked);
	}

	function setSending(on) {
		if (!submit) {
			return;
		}
		submit.value = on ? "Sending…" : submitLabel;
		submit.disabled = on;
		submit.classList.toggle("is-sending", on);
		submit.setAttribute("aria-busy", on ? "true" : "false");
		syncSendingNote(on);
	}

	function syncSendingNote(on) {
		var note = form.querySelector("[data-contact-sending]");
		if (!note) {
			return;
		}
		var careers = typeField && typeField.value === "Careers / Employment";
		var hasFile = fileInput && fileInput.files && fileInput.files[0];
		note.hidden = !(on && careers && hasFile);
	}

	function formEvent(event) {
		return form.contains(event.target);
	}

	form.addEventListener("change", syncSubmit);
	document.addEventListener("wpcf7beforesubmit", function (event) {
		if (!formEvent(event)) {
			return;
		}
		setSending(true);
	});
	document.addEventListener("wpcf7submit", function (event) {
		if (!formEvent(event)) {
			return;
		}
		if (form.getAttribute("data-status") === "sent") {
			return;
		}
		setSending(false);
		syncSubmit();
	});
	new MutationObserver(function () {
		var status = form.getAttribute("data-status");
		if (status === "submitting") {
			setSending(true);
			return;
		}
		if (status === "invalid" || status === "unaccepted" || status === "spam" || status === "aborted" || status === "failed") {
			setSending(false);
			syncSubmit();
		}
	}).observe(form, { attributes: true, attributeFilter: ["data-status"] });
	document.addEventListener("wpcf7reset", function () {
		clearFile();
		updateEnquiryType();
		if (form.getAttribute("data-status") !== "sent") {
			setSending(false);
		}
		syncSubmit();
	});
	document.addEventListener("wpcf7mailsent", function (event) {
		if (!formEvent(event)) {
			return;
		}
		var next = form.getAttribute("data-thank-you");
		if (next) {
			window.location.assign(next);
		}
	});
	syncSubmit();
})();
