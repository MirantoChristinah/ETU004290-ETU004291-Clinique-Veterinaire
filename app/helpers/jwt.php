<?php

declare(strict_types=1);

/**
 * Encode base64url (sans padding), format utilisé par JWT.
 */
function base64url_encoder(string $data): string
{
	return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64url_decoder(string $data): string
{
	$reste = strlen($data) % 4;
	if ($reste !== 0) {
		$data .= str_repeat('=', 4 - $reste);
	}

	$decoded = base64_decode(strtr($data, '-_', '+/'), true);

	return $decoded === false ? '' : $decoded;
}

/**
 * Génère un JWT HS256.
 *
 * @param array<string, mixed> $payload
 */
function jwt_generer(array $payload, int $ttlSecondes = 86400): string
{
	$secret = (string) config('app.secret', 'change-me');
	$maintenant = time();
	$payload = array_merge([
		'iat' => $maintenant,
		'exp' => $maintenant + $ttlSecondes,
	], $payload);

	$header = base64url_encoder((string) json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
	$body = base64url_encoder((string) json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
	$signature = base64url_encoder(hash_hmac('sha256', $header . '.' . $body, $secret, true));

	return $header . '.' . $body . '.' . $signature;
}

/**
 * Vérifie un JWT HS256 et retourne le payload, ou null si invalide/expiré.
 *
 * @return array<string, mixed>|null
 */
function jwt_verifier_token(string $jwt): ?array
{
	$parties = explode('.', $jwt);
	if (count($parties) !== 3) {
		return null;
	}

	[$headerB64, $bodyB64, $signatureB64] = $parties;
	$secret = (string) config('app.secret', 'change-me');
	$attendue = base64url_encoder(hash_hmac('sha256', $headerB64 . '.' . $bodyB64, $secret, true));

	if (!hash_equals($attendue, $signatureB64)) {
		return null;
	}

	$header = json_decode(base64url_decoder($headerB64), true);
	$payload = json_decode(base64url_decoder($bodyB64), true);

	if (!is_array($header) || ($header['alg'] ?? '') !== 'HS256' || !is_array($payload)) {
		return null;
	}

	$exp = $payload['exp'] ?? null;
	if (is_int($exp) && $exp < time()) {
		return null;
	}

	return $payload;
}
