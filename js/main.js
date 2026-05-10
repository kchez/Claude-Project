/* Claude Demo — main.js
   Handles: scroll carousels, FAQ accordion, multi-step form */

(function () {
	'use strict';

	/* ============================================================
	   CAROUSEL — scroll-based, driven by data-carousel attribute
	   ============================================================ */
	function initCarousels() {
		document.querySelectorAll('[data-carousel]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var trackId   = btn.getAttribute('data-carousel');
				var track     = document.getElementById(trackId);
				if (!track) return;

				var card      = track.querySelector('.testimonial-card, .video-card');
				if (!card) return;

				var cardWidth = card.offsetWidth + parseInt(getComputedStyle(card).marginRight || 0, 10);
				var dir       = btn.classList.contains('carousel__btn--next') ? 1 : -1;

				track.scrollBy({ left: dir * cardWidth, behavior: 'smooth' });
			});
		});
	}


	/* ============================================================
	   ACCORDION — FAQ open/close
	   ============================================================ */
	function initAccordion() {
		document.querySelectorAll('.accordion__trigger').forEach(function (trigger) {
			trigger.addEventListener('click', function () {
				var item     = trigger.closest('.accordion__item');
				var body     = item.querySelector('.accordion__body');
				var icon     = trigger.querySelector('.accordion__icon');
				var expanded = trigger.getAttribute('aria-expanded') === 'true';

				/* Close all others */
				document.querySelectorAll('.accordion__item').forEach(function (other) {
					if (other !== item) {
						other.querySelector('.accordion__trigger').setAttribute('aria-expanded', 'false');
						other.querySelector('.accordion__body').hidden = true;
						var otherIcon = other.querySelector('.accordion__icon');
						if (otherIcon) otherIcon.textContent = '+';
						other.classList.remove('accordion__item--open');
					}
				});

				/* Toggle current */
				trigger.setAttribute('aria-expanded', String(!expanded));
				body.hidden = expanded;
				if (icon) icon.textContent = expanded ? '+' : '−';
				item.classList.toggle('accordion__item--open', !expanded);
			});
		});
	}


	/* ============================================================
	   MULTI-STEP FORM
	   ============================================================ */
	function initMultiStepForm() {
		var form         = document.getElementById('cta-form');
		if (!form) return;

		var progressFill = document.getElementById('form-progress-fill');
		var progressLabel= document.getElementById('form-progress-label');
		var successMsg   = document.getElementById('form-success');
		var totalSteps   = form.querySelectorAll('.form-step').length;

		function getStep(num) {
			return form.querySelector('.form-step[data-step="' + num + '"]');
		}

		function updateProgress(currentStep) {
			var pct = Math.round((currentStep / totalSteps) * 100);
			if (progressFill)  progressFill.style.width = pct + '%';
			if (progressLabel) progressLabel.textContent = 'Step ' + currentStep + ' of ' + totalSteps;
		}

		function showStep(from, to) {
			var fromEl = getStep(from);
			var toEl   = getStep(to);
			if (!fromEl || !toEl) return;

			fromEl.hidden = true;
			fromEl.classList.remove('form-step--active');
			toEl.hidden   = false;
			toEl.classList.add('form-step--active');
			updateProgress(to);

			/* Focus first focusable in new step */
			var first = toEl.querySelector('input, select, button');
			if (first) first.focus();
		}

		/* Next buttons */
		form.querySelectorAll('.btn-form-next').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var nextStep = parseInt(btn.getAttribute('data-next'), 10);
				var curStep  = nextStep - 1;
				/* Basic validation: require at least one radio selected on step 1 */
				if (curStep === 1) {
					var checked = form.querySelector('input[name="challenge"]:checked');
					if (!checked) {
						alert('Please select an option to continue.');
						return;
					}
				}
				showStep(curStep, nextStep);
			});
		});

		/* Back buttons */
		form.querySelectorAll('.btn-form-prev').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var prevStep = parseInt(btn.getAttribute('data-prev'), 10);
				var curStep  = prevStep + 1;
				showStep(curStep, prevStep);
			});
		});

		/* Submit */
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			/* Hide all steps, show success */
			form.querySelectorAll('.form-step').forEach(function (s) { s.hidden = true; });
			if (progressFill)  progressFill.style.width = '100%';
			if (progressLabel) progressLabel.textContent = 'Complete!';
			if (successMsg)    successMsg.hidden = false;
		});
	}


	/* ============================================================
	   INIT
	   ============================================================ */
	document.addEventListener('DOMContentLoaded', function () {
		initCarousels();
		initAccordion();
		initMultiStepForm();
	});

})();
