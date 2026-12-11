<?php

declare(strict_types=1);

/**
 * Envoie un e-mail avec le transport configuré.
 *
 * - transport « log » (défaut) : le message est écrit dans app/log/mail.log.
 *   Cela permet de tester les liens sans serveur SMTP.
 * - transport « mail » : utilise mail() de PHP.
 */
function envoyer_mail(string $destinataire, string $sujet, string $corps): bool
{
	$transport = (string) config('mail.transport', 'log');
	$expediteur = (string) config('mail.from', 'no-reply@vetcare.test');

	if ($transport === 'mail') {
		$entetes = implode("\r\n", [
			'From: ' . $expediteur,
			'MIME-Version: 1.0',
			'Content-Type: text/plain; charset=UTF-8',
		]);
		return @mail($destinataire, $sujet, $corps, $entetes);
	}

	$ligne = sprintf(
		"[%s]\nÀ : %s\nDe : %s\nSujet : %s\n\n%s\n%s\n",
		date('Y-m-d H:i:s'),
		$destinataire,
		$expediteur,
		$sujet,
		$corps,
		str_repeat('-', 72)
	);

	$dossier = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'log';
	if (!is_dir($dossier)) {
		@mkdir($dossier, 0775, true);
	}

	return @file_put_contents($dossier . DIRECTORY_SEPARATOR . 'mail.log', $ligne, FILE_APPEND) !== false;
}
