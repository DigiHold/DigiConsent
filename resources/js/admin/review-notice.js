/**
 * DigiConsent Review Notice Handler
 */

(() => {
	document.addEventListener("DOMContentLoaded", function () {
		document.addEventListener("click", function (e) {
			if (
				e.target.classList.contains("digiconsent-dismiss-review-notice") ||
				e.target.closest(".digiconsent-dismiss-review-notice")
			) {
				e.preventDefault();

				let button = e.target.classList.contains(
					"digiconsent-dismiss-review-notice"
				)
					? e.target
					: e.target.closest(".digiconsent-dismiss-review-notice");

				let permanent = button.dataset.permanent === "true";
				let notice = button.closest(".digiconsent-review-notice");

				let formData = new FormData();
				formData.append("action", "digiconsent_dismiss_review_notice");
				formData.append("permanent", permanent ? "true" : "false");
				formData.append("nonce", digiConsentReviewVars.nonce);

				fetch(digiConsentReviewVars.ajaxurl, {
					method: "POST",
					body: formData,
				})
					.then((response) => response.json())
					.then((data) => {
						notice.style.animation = "fadeOut 0.5s";
						setTimeout(function () {
							notice.style.display = "none";
						}, 500);
					})
					.catch((error) => console.error("Error:", error));
			}
		});
	});
})();
