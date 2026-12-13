(function () {
	'use strict';

	// Sticky header background on scroll
	var header = document.getElementById('site-header');
	function onScroll() {
		if (!header) return;
		if (window.scrollY > 30) {
			header.classList.add('is-scrolled');
		} else {
			header.classList.remove('is-scrolled');
		}
	}
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();

	// Mobile nav toggle
	var toggle = document.getElementById('nav-toggle');
	var nav = document.getElementById('main-nav');
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var isOpen = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
		});
		nav.querySelectorAll('a').forEach(function (link) {
			link.addEventListener('click', function () {
				nav.classList.remove('is-open');
				toggle.setAttribute('aria-expanded', 'false');
			});
		});
	}

	// Scroll reveal
	var revealEls = document.querySelectorAll('.reveal');
	if ('IntersectionObserver' in window && revealEls.length) {
		var observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						observer.unobserve(entry.target);
					}
				});
			},
			{ threshold: 0.12, rootMargin: '0px 0px -60px 0px' }
		);
		revealEls.forEach(function (el) { observer.observe(el); });
	} else {
		revealEls.forEach(function (el) { el.classList.add('is-visible'); });
	}

	// Scroll to contact section if form feedback is present
	if (window.location.search.indexOf('pj_contact=') !== -1) {
		var contact = document.getElementById('kontakt');
		if (contact) {
			window.setTimeout(function () {
				contact.scrollIntoView({ behavior: 'smooth', block: 'start' });
			}, 200);
		}
	}
})();
