/* Pojedyń Jeden Blog — main.js */

(function () {
	'use strict';

	var toggle = document.getElementById('pjb-nav-toggle');
	var nav = document.getElementById('pjb-nav');

	if (!toggle || !nav) {
		return;
	}

	toggle.addEventListener('click', function () {
		var open = nav.classList.toggle('open');
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		toggle.setAttribute('aria-label', open ? 'Zamknij menu' : 'Otwórz menu');
	});

	document.addEventListener('click', function (event) {
		if (nav.classList.contains('open') && !nav.contains(event.target) && !toggle.contains(event.target)) {
			nav.classList.remove('open');
			toggle.setAttribute('aria-expanded', 'false');
		}
	});
})();
