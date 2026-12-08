/* Confirmation avant les actions destructrices (suppression, désactivation). */
document.addEventListener('submit', function (event) {
	var formulaire = event.target.closest('form[data-confirm]');

	if (formulaire === null) {
		return;
	}

	var message = formulaire.getAttribute('data-confirm');

	if (message && !window.confirm(message)) {
		event.preventDefault();
	}
});
