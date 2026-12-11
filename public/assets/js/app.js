/* ---------- Gestionnaire de formulaires AJAX ----------
 * S'applique uniquement aux formulaires portant l'attribut data-ajax="true".
 * Tous les autres formulaires (connexion, déconnexion, suppression...) sont
 * soumis normalement par le navigateur.
 */

document.addEventListener('DOMContentLoaded', function () {
	// Afficher / masquer un mot de passe avec une case à cocher.
	document.querySelectorAll('[data-password-toggle]').forEach(function (toggle) {
		var target = document.getElementById(toggle.getAttribute('data-password-toggle'));
		if (!target) {
			return;
		}

		var label = toggle.parentElement.querySelector('[data-password-toggle-label]');

		toggle.addEventListener('change', function () {
			target.type = toggle.checked ? 'text' : 'password';
			if (label) {
				label.textContent = toggle.checked ? 'Masquer' : 'Afficher';
			}
		});
	});

	// Recherche avec délai de déclenchement : évite une requête à chaque touche.
	document.querySelectorAll('input[type="search"]').forEach(function (input) {
		var form = input.form;
		if (!form || (form.method || '').toLowerCase() !== 'get') {
			return;
		}

		var timer = null;
		input.addEventListener('input', function () {
			window.clearTimeout(timer);
			timer = window.setTimeout(function () {
				if (typeof form.requestSubmit === 'function') {
					form.requestSubmit();
				} else {
					form.submit();
				}
			}, 500);
		});
	});

	// Confirmation demandée par un formulaire (suppressions, désactivations…).
	// On l'intercepte en phase de capture pour pouvoir annuler la soumission
	// avant le gestionnaire AJAX.
	document.addEventListener('submit', function (event) {
		var form = event.target;
		var message = form.getAttribute('data-confirm');

		if (!message) {
			return;
		}

		if (!window.confirm(message)) {
			event.preventDefault();
			event.stopImmediatePropagation();
		}
	}, true);

	document.addEventListener('submit', function (event) {
		var form = event.target;

		if (!form.hasAttribute('data-ajax')) {
			return; // Soumission classique : on ne touche à rien.
		}

		event.preventDefault();
		setSubmitting(form, true);

		// Nettoyer les messages précédents avant de renvoyer.
		clearMessages(form);
		clearFieldErrors(form);

		var xhr = new XMLHttpRequest();
		xhr.open(form.method || 'POST', form.action, true);
		xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

		xhr.onload = function () {
			var data = null;

			try {
				data = JSON.parse(xhr.responseText);
			} catch (e) {
				data = null;
			}

			if (xhr.status >= 200 && xhr.status < 300 && data) {
				if (data.success) {
					setSubmitting(form, false);
					showFormMessage(form, 'success', data.message || 'Enregistrement réussi.');

					if (data.redirect) {
						setSubmitting(form, true);
						window.setTimeout(function () {
							window.location.href = data.redirect;
						}, 800);
					}
				} else if (data.errors) {
					setSubmitting(form, false);
					showFormErrors(form, data.errors);
				} else {
					setSubmitting(form, false);
					showFormMessage(form, 'error', data.error || 'Une erreur est survenue.');
				}
				return;
			}

			setSubmitting(form, false);

			// Erreur de validation (400) : le serveur renvoie les erreurs en JSON.
			if (data && data.errors) {
				showFormErrors(form, data.errors);
				return;
			}

			if (data && data.error) {
				showFormMessage(form, 'error', data.error);
				return;
			}

			showFormMessage(form, 'error', 'Une erreur est survenue. Veuillez réessayer.');
		};

		xhr.onerror = function () {
			setSubmitting(form, false);
			showFormMessage(form, 'error', 'Erreur de connexion. Veuillez réessayer.');
		};

		xhr.send(new FormData(form));
	});

	// Protection générale contre le double envoi des formulaires classiques.
	document.addEventListener('submit', function (event) {
		var form = event.target;
		if (event.defaultPrevented || form.hasAttribute('data-ajax') || form.dataset.submitting === '1') {
			return;
		}
		form.dataset.submitting = '1';
		setSubmitting(form, true);
	});

	function setSubmitting(form, actif) {
		var submit = form.querySelector('[type="submit"]');
		if (!submit) {
			return;
		}

		if (actif) {
			if (!submit.dataset.initialHtml) {
				submit.dataset.initialHtml = submit.innerHTML;
			}
			submit.disabled = true;
			submit.setAttribute('aria-busy', 'true');
			submit.textContent = 'Enregistrement…';
		} else {
			submit.disabled = false;
			submit.removeAttribute('aria-busy');
			if (submit.dataset.initialHtml) {
				submit.innerHTML = submit.dataset.initialHtml;
			}
		}
	}

	function clearMessages(form) {
		var container = form.parentElement;
		container.querySelectorAll('.form-ajax-message, .form-errors-summary').forEach(function (node) {
			node.remove();
		});
	}

	function clearFieldErrors(form) {
		form.querySelectorAll('.is-invalid').forEach(function (field) {
			field.classList.remove('is-invalid');
		});
		form.querySelectorAll('.invalid-feedback').forEach(function (node) {
			node.remove();
		});
	}

	// Message de succès (ou d'erreur globale) en haut du formulaire.
	function showFormMessage(form, type, message) {
		var alertClass = type === 'success' ? 'alert-success' : 'alert-error';
		var alertElement = document.createElement('div');
		alertElement.className = 'alert ' + alertClass + ' form-ajax-message';
		alertElement.setAttribute('role', 'alert');
		alertElement.textContent = message;

		var container = form.parentElement;
		container.insertBefore(alertElement, form);
	}

	// Résumé des erreurs ajouté EN BAS du formulaire (les valeurs sont conservées).
	function showFormErrors(form, errors) {
		var list = document.createElement('ul');

		Object.keys(errors).forEach(function (key) {
			var message = errors[key];
			var field = form.elements[key];

			if (field && field.classList) {
				field.classList.add('is-invalid');

				var feedback = document.createElement('div');
				feedback.className = 'invalid-feedback';
				feedback.textContent = message;
				field.parentElement.appendChild(feedback);
			}

			var item = document.createElement('li');
			item.textContent = message;
			list.appendChild(item);
		});

		var summary = document.createElement('div');
		summary.className = 'form-errors-summary alert alert-error';
		summary.setAttribute('role', 'alert');

		var title = document.createElement('h4');
		title.textContent = 'Veuillez corriger les champs suivants :';
		summary.appendChild(title);
		summary.appendChild(list);

		// En bas du formulaire : après les champs, avant le bouton de soumission.
		var submit = form.querySelector('[type="submit"]');
		if (submit) {
			form.insertBefore(summary, submit);
		} else {
			form.appendChild(summary);
		}
	}

	// Si l'utilisateur revient avec le bouton Retour, on réactive les formulaires.
	window.addEventListener('pageshow', function () {
		document.querySelectorAll('form[data-submitting="1"]').forEach(function (form) {
			delete form.dataset.submitting;
			setSubmitting(form, false);
		});
	});

	// Styles minimaux pour les champs en erreur.
	var style = document.createElement('style');
	style.textContent = `
		.is-invalid {
			border-color: #dc3545 !important;
		}
		.invalid-feedback {
			display: block;
			margin-top: 0.25rem;
			font-size: 80%;
			color: #dc3545;
		}
		.form-errors-summary,
		.form-ajax-message {
			padding: 1rem;
			margin-bottom: 1rem;
		}
		button[aria-busy="true"] {
			cursor: wait;
			opacity: 0.75;
		}
	`;
	document.head.appendChild(style);
});
