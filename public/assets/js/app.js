/* ---------- Gestionnaire de formulaires AJAX ----------
 * S'applique uniquement aux formulaires portant l'attribut data-ajax="true".
 * Tous les autres formulaires (connexion, déconnexion, suppression...) sont
 * soumis normalement par le navigateur.
 */

document.addEventListener('DOMContentLoaded', function () {
	initPasswordToggles();
	initSearchDebounce();
	initConfirmations();
	initAjaxForms();
	initClassicFormGuard();
	initNetworkStatus();
	restoreSubmittingForms();

	// Styles minimaux pour les champs en erreur / réseau.
	var style = document.createElement('style');
	style.textContent = `
		.is-invalid { border-color: #dc3545 !important; }
		.invalid-feedback { display: block; margin-top: 0.25rem; font-size: 80%; color: #dc3545; }
		.form-errors-summary, .form-ajax-message { padding: 1rem; margin-bottom: 1rem; }
		button[aria-busy="true"] { cursor: wait; opacity: 0.75; }
		.retry-action { margin-left: .75rem; text-decoration: underline; background: none; border: 0; color: inherit; font: inherit; cursor: pointer; padding: 0; }
	`;
	document.head.appendChild(style);
});

function initPasswordToggles() {
	document.querySelectorAll('[data-password-toggle]').forEach(function (toggle) {
		var target = document.getElementById(toggle.getAttribute('data-password-toggle'));
		if (!target) return;
		var label = toggle.parentElement.querySelector('[data-password-toggle-label]');
		toggle.addEventListener('change', function () {
			target.type = toggle.checked ? 'text' : 'password';
			if (label) label.textContent = toggle.checked ? 'Masquer' : 'Afficher';
		});
	});
}

function initSearchDebounce() {
	document.querySelectorAll('input[type="search"]').forEach(function (input) {
		var form = input.form;
		if (!form || (form.method || '').toLowerCase() !== 'get') return;
		var timer = null;
		input.addEventListener('input', function () {
			window.clearTimeout(timer);
			timer = window.setTimeout(function () {
				if (typeof form.requestSubmit === 'function') form.requestSubmit();
				else form.submit();
			}, 500);
		});
	});
}

function initConfirmations() {
	document.addEventListener('submit', function (event) {
		var form = event.target;
		var message = form.getAttribute('data-confirm');
		if (!message) return;
		if (!window.confirm(message)) {
			event.preventDefault();
			event.stopImmediatePropagation();
		}
	}, true);
}

function initAjaxForms() {
	document.addEventListener('submit', function (event) {
		var form = event.target;
		if (!form.hasAttribute('data-ajax')) return;
		event.preventDefault();

		if (!navigator.onLine) {
			showNetworkError(form, 'Connexion perdue. Vérifiez votre réseau, puis réessayez. Vos informations sont conservées.');
			return;
		}

		setSubmitting(form, true);
		clearMessages(form);
		clearFieldErrors(form);

		var xhr = new XMLHttpRequest();
		xhr.open(form.method || 'POST', form.action, true);
		xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

		xhr.onload = function () {
			var data = null;
			try { data = JSON.parse(xhr.responseText); } catch (e) { data = null; }

			if (xhr.status >= 200 && xhr.status < 300 && data) {
				if (data.success) {
					setSubmitting(form, false);
					showFormMessage(form, 'success', data.message || 'Enregistrement réussi.');
					if (data.redirect) {
						setSubmitting(form, true);
						window.setTimeout(function () { window.location.href = data.redirect; }, 800);
					}
				} else if (data.errors) {
					setSubmitting(form, false);
					clearPasswordFields(form);
					showFormErrors(form, data.errors);
				} else {
					setSubmitting(form, false);
					clearPasswordFields(form);
					showFormMessage(form, 'error', data.error || 'Une erreur est survenue.', true);
				}
				return;
			}

			setSubmitting(form, false);
			if (data && data.errors) { clearPasswordFields(form); showFormErrors(form, data.errors); return; }
			if (data && data.error) { clearPasswordFields(form); showFormMessage(form, 'error', data.error, true); return; }
			showFormMessage(form, 'error', 'Une erreur est survenue. Veuillez réessayer.', true);
		};

		xhr.onerror = function () {
			setSubmitting(form, false);
			showNetworkError(form, 'Connexion perdue pendant l’envoi. Vos informations sont conservées. Vérifiez le réseau puis réessayez.');
		};

		xhr.send(new FormData(form));
	});
}

function initClassicFormGuard() {
	// Protection générale contre le double envoi des formulaires classiques.
	document.addEventListener('submit', function (event) {
		var form = event.target;
		if (event.defaultPrevented || form.hasAttribute('data-ajax') || form.dataset.submitting === '1') return;

		if (!navigator.onLine && (form.method || 'get').toLowerCase() === 'post') {
			event.preventDefault();
			showNetworkError(form, 'Connexion perdue. Le formulaire n’a pas été envoyé et vos informations sont conservées. Reconnectez-vous puis réessayez.');
			return;
		}

		form.dataset.submitting = '1';
		setSubmitting(form, true);
	});
}

function initNetworkStatus() {
	var banner = document.getElementById('network-banner');
	if (!banner) {
		banner = document.createElement('div');
		banner.id = 'network-banner';
		banner.className = 'network-banner';
		banner.setAttribute('role', 'status');
		banner.setAttribute('aria-live', 'polite');
		document.body.insertBefore(banner, document.body.firstChild);
	}

	function render() {
		if (!navigator.onLine) {
			banner.className = 'network-banner is-offline';
			banner.innerHTML = '<span aria-hidden="true">⚠</span> Connexion perdue. Vos saisies sont conservées. <button type="button" class="retry-btn button button-secondary" id="network-retry">Réessayer</button>';
			var retry = document.getElementById('network-retry');
			if (retry) retry.addEventListener('click', function () { window.location.reload(); });
		} else {
			if (banner.classList.contains('is-offline')) {
				banner.className = 'network-banner is-online';
				banner.textContent = 'Connexion rétablie. Vous pouvez réessayer l’envoi du formulaire.';
				window.setTimeout(function () {
					if (navigator.onLine) { banner.className = 'network-banner'; banner.textContent = ''; }
				}, 4000);
			} else {
				banner.className = 'network-banner';
				banner.textContent = '';
			}
		}
	}

	window.addEventListener('online', render);
	window.addEventListener('offline', render);
	render();
}

function showNetworkError(form, message) {
	clearMessages(form);
	var container = form.parentElement;
	var alertElement = document.createElement('div');
	alertElement.className = 'alert alert-error form-ajax-message';
	alertElement.setAttribute('role', 'alert');

	var text = document.createElement('span');
	text.textContent = message;
	alertElement.appendChild(text);

	var retry = document.createElement('button');
	retry.type = 'button';
	retry.className = 'retry-action';
	retry.textContent = 'Réessayer';
	retry.addEventListener('click', function () {
		clearMessages(form);
		if (typeof form.requestSubmit === 'function') form.requestSubmit();
		else form.submit();
	});
	alertElement.appendChild(retry);

	container.insertBefore(alertElement, form);
}

function setSubmitting(form, actif) {
	var submit = form.querySelector('[type="submit"]');
	if (!submit) return;
	if (actif) {
		if (!submit.dataset.initialHtml) submit.dataset.initialHtml = submit.innerHTML;
		submit.disabled = true;
		submit.setAttribute('aria-busy', 'true');
		submit.textContent = 'Enregistrement…';
	} else {
		submit.disabled = false;
		submit.removeAttribute('aria-busy');
		if (submit.dataset.initialHtml) submit.innerHTML = submit.dataset.initialHtml;
	}
}

function clearMessages(form) {
	var container = form.parentElement;
	container.querySelectorAll('.form-ajax-message, .form-errors-summary').forEach(function (node) { node.remove(); });
	// Nettoie aussi l'éventuel résumé d'erreurs rendu côté serveur.
	container.querySelectorAll('.alert.alert-error').forEach(function (node) {
		if (!node.closest('#network-banner')) node.remove();
	});
}

function clearFieldErrors(form) {
	form.querySelectorAll('.is-invalid').forEach(function (field) { field.classList.remove('is-invalid'); });
	form.querySelectorAll('.invalid-feedback, .field-error').forEach(function (node) { node.remove(); });
}

function clearPasswordFields(form) {
	form.querySelectorAll('input[type="password"]').forEach(function (input) { input.value = ''; });
}

function showFormMessage(form, type, message, withRetry) {
	var alertClass = type === 'success' ? 'alert-success' : 'alert-error';
	var alertElement = document.createElement('div');
	alertElement.className = 'alert ' + alertClass + ' form-ajax-message';
	alertElement.setAttribute('role', 'alert');
	var span = document.createElement('span');
	span.textContent = message;
	alertElement.appendChild(span);
	if (withRetry && type !== 'success') {
		var retry = document.createElement('button');
		retry.type = 'button';
		retry.className = 'retry-action';
		retry.textContent = 'Réessayer';
		retry.addEventListener('click', function () {
			clearMessages(form);
			if (typeof form.requestSubmit === 'function') form.requestSubmit();
			else form.submit();
		});
		alertElement.appendChild(retry);
	}
	var submit = form.querySelector('[type="submit"]');
	if (submit && submit.parentElement === form) {
		form.insertBefore(alertElement, submit);
	} else {
		form.appendChild(alertElement);
	}
}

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
			var target = field.parentElement;
			if (target && target.classList && target.classList.contains('password-input')) {
				target = target.parentElement;
			}
			target.appendChild(feedback);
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
	var submit = form.querySelector('[type="submit"]');
	if (submit) form.insertBefore(summary, submit);
	else form.appendChild(summary);
}

function restoreSubmittingForms() {
	window.addEventListener('pageshow', function () {
		document.querySelectorAll('form[data-submitting="1"]').forEach(function (form) {
			delete form.dataset.submitting;
			setSubmitting(form, false);
		});
	});
}
