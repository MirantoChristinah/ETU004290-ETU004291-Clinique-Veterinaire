<?php

namespace app\controllers;

use app\models\AnimalModel;
use app\models\ClientModel;
use app\models\CommandeModel;
use app\models\CorbeilleModel;
use app\models\HistoriqueModel;
use app\helpers\Csrf;
use flight\Engine;
use Flight;
use PDOException;

class ClinicController
{
	private Engine $app;
	private ClientModel $clients;
	private AnimalModel $animals;
	private CommandeModel $orders;
	private HistoriqueModel $history;
	private CorbeilleModel $trash;

	public function __construct(Engine $app)
	{
		$this->app = $app;
		$db = Flight::db();
		$this->clients = new ClientModel($db);
		$this->animals = new AnimalModel($db);
		$this->orders = new CommandeModel($db);
		$this->history = new HistoriqueModel($db);
		$this->trash = new CorbeilleModel($db);
	}

	public function clients(): void
	{
		$page = $this->pageNumber();
		$filters = [
			'q' => trim((string) ($_GET['q'] ?? '')),
			'sort' => (string) ($_GET['sort'] ?? 'nom'),
			'direction' => (string) ($_GET['direction'] ?? 'asc'),
		];
		$result = $this->clients->listPage($filters['q'], $filters['sort'], $filters['direction'], $page);
		$this->render('clients', ['result' => $result, 'page' => $page, 'filters' => $filters]);
	}

	public function clientDetail(string $id): void
	{
		$client = $this->clients->find($this->id($id));
		if (!$client) {
			$this->app->halt(404, 'Client introuvable.');
		}
		$this->render('client-detail', ['client' => $client]);
	}

	public function clientForm(?string $id = null): void
	{
		$this->requireBusinessEditor();

		$client = $id === null ? ['prenom' => '', 'nom' => '', 'telephone' => '', 'email' => '', 'adresse' => ''] :
			$this->clients->find($this->id($id));
		if (!$client) {
			$this->app->halt(404, 'Client introuvable.');
		}
		$this->render('client-form', ['client' => $client, 'errors' => []]);
	}

	public function saveClient(?string $id = null): void
	{
		$this->requireBusinessEditor();
		$this->requireCsrf();
		$data = $this->clientInput();
		$recordId = $id === null ? null : $this->id($id);
		if ($recordId !== null) {
			$data['id'] = $recordId;
		}
		$errors = $this->validateClient($data);
		if (!$errors && !$this->clients->emailAvailable($data['email'], $recordId)) {
			$errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
		}
		if ($errors) {
			$this->render('client-form', ['client' => $data, 'errors' => $errors]);
			return;
		}

		try {
			$clientId = $this->clients->save($data, $recordId);
		} catch (PDOException $error) {
			if (strpos($error->getMessage(), 'clients.email') !== false) {
				$this->render('client-form', ['client' => $data, 'errors' => ['email' => 'Cette adresse e-mail est déjà utilisée.']]);
				return;
			}
			throw $error;
		}
		$this->log($id === null ? 'creation' : 'modification', 'client', $clientId);
		$this->flash('success', $id === null ? 'Client créé.' : 'Client modifié.');
		$this->app->redirect('/clients/' . $clientId);
	}

	public function deleteClient(string $id): void
	{
		$this->requireGestionnaire();
		$this->requireCsrf();
		$clientId = $this->id($id);
		try {
			if (!$this->clients->softDelete($clientId)) {
				$this->app->halt(404, 'Client introuvable.');
			}
		} catch (\DomainException $error) {
			$this->flash('error', $error->getMessage());
			$this->app->redirect('/clients/' . $clientId);
			return;
		}
		$this->log('mise_en_corbeille', 'client', $clientId);
		$this->flash('success', 'Client déplacé dans la corbeille.');
		$this->app->redirect('/clients');
	}

	public function animals(): void
	{
		$page = $this->pageNumber();
		$filters = [
			'q' => trim((string) ($_GET['q'] ?? '')),
			'sort' => (string) ($_GET['sort'] ?? 'nom'),
			'direction' => (string) ($_GET['direction'] ?? 'asc'),
		];
		$result = $this->animals->listPage($filters['q'], $page, $filters['sort'], $filters['direction']);
		$this->render('animals', ['result' => $result, 'page' => $page, 'filters' => $filters]);
	}

	public function animalDetail(string $id): void
	{
		$animal = $this->animals->find($this->id($id));
		if (!$animal) {
			$this->app->halt(404, 'Animal introuvable.');
		}
		$this->render('animal-detail', ['animal' => $animal]);
	}

	public function animalForm(?string $id = null): void
	{
		$this->requireBusinessEditor();

		$animal = $id === null ? [
			'client_id' => '', 'nom' => '', 'id_espece' => '', 'id_race' => '',
			'date_naissance' => '', 'sexe' => 'inconnu', 'poids_kg' => '', 'notes' => '',
		] : $this->animals->find($this->id($id));
		if (!$animal) {
			$this->app->halt(404, 'Animal introuvable.');
		}
		$this->render('animal-form', [
			'animal' => $animal,
			'clients' => $this->animals->activeClients(),
			'especes' => $this->animals->especes(),
			'races' => $this->animals->races(),
			'errors' => [],
		]);
	}

	public function saveAnimal(?string $id = null): void
	{
		$this->requireBusinessEditor();
		$this->requireCsrf();
		$data = $this->animalInput();
		$recordId = $id === null ? null : $this->id($id);
		if ($recordId !== null) {
			$data['id'] = $recordId;
		}
		$errors = $this->validateAnimal($data);
		if ($errors) {
			$this->render('animal-form', [
				'animal' => $data,
				'clients' => $this->animals->activeClients(),
				'especes' => $this->animals->especes(),
				'races' => $this->animals->races(),
				'errors' => $errors,
			]);
			return;
		}
		$animalId = $this->animals->save($data, $recordId);
		$this->log($id === null ? 'creation' : 'modification', 'animal', $animalId);
		$this->flash('success', $id === null ? 'Animal enregistré.' : 'Animal modifié.');
		$this->app->redirect('/animaux/' . $animalId);
	}

	public function deleteAnimal(string $id): void
	{
		$this->requireGestionnaire();
		$this->requireCsrf();
		$animalId = $this->id($id);
		if (!$this->animals->softDelete($animalId)) {
			$this->app->halt(404, 'Animal introuvable.');
		}
		$this->log('mise_en_corbeille', 'animal', $animalId);
		$this->flash('success', 'Animal déplacé dans la corbeille.');
		$this->app->redirect('/animaux');
	}

	public function orders(): void
	{
		$page = $this->pageNumber();
		$filters = [
			'q' => trim((string) ($_GET['q'] ?? '')),
			'status' => (string) ($_GET['status'] ?? ''),
			'date_debut' => $this->validDateInput((string) ($_GET['date_debut'] ?? '')),
			'date_fin' => $this->validDateInput((string) ($_GET['date_fin'] ?? '')),
			'sort' => (string) ($_GET['sort'] ?? 'date_commande'),
			'direction' => (string) ($_GET['direction'] ?? 'desc'),
			'retard' => (string) ($_GET['retard'] ?? '') === '1',
		];
		$result = $this->orders->listPage(
			$filters['q'],
			$filters['status'],
			$filters['sort'],
			$filters['direction'],
			$page,
			$filters['date_debut'],
			$filters['date_fin'],
			20,
			(bool) $filters['retard']
		);
		$this->render('orders', ['result' => $result, 'page' => $page, 'filters' => $filters]);
	}

	public function orderDetail(string $id): void
	{
		$order = $this->orders->find($this->id($id));
		if (!$order) {
			$this->app->halt(404, 'Commande introuvable.');
		}
		$this->render('order-detail', [
			'order' => $order,
			'historique' => $this->orders->historique((int) $order['id']),
		]);
	}

	public function orderForm(?string $id = null): void
	{
		$this->requireBusinessEditor();
		$order = [
			'id' => null,
			'client_id' => '',
			'animal_id' => '',
			'statut' => 'draft',
			'notes' => '',
			'lignes' => [],
		];

		if ($id !== null) {
			$order = $this->orderForEditor($id);
			if (statut_commande_final((string) $order['statut'])) {
				$this->flash('error', 'Une commande livrée ou annulée ne peut plus être modifiée.');
				$this->app->redirect('/commandes/' . (int) $order['id']);
				return;
			}
		}

		$this->render('order-form', [
			'clients' => $this->orders->activeClients(),
			'animals' => $this->orders->activeAnimals(),
			'products' => $this->orders->activeProducts(),
			'errors' => [],
			'order' => $order,
			'isEdition' => $id !== null,
		]);
	}

	public function saveOrder(?string $id = null): void
	{
		$this->requireBusinessEditor();
		$this->requireCsrf();

		$existante = null;
		if ($id !== null) {
			$existante = $this->orderForEditor($id);
			if (statut_commande_final((string) $existante['statut'])) {
				$this->flash('error', 'Une commande livrée ou annulée ne peut plus être modifiée.');
				$this->app->redirect('/commandes/' . (int) $existante['id']);
				return;
			}
		}

		$data = [
			'id' => $existante['id'] ?? null,
			'client_id' => trim((string) ($_POST['client_id'] ?? '')),
			'animal_id' => trim((string) ($_POST['animal_id'] ?? '')),
			'statut' => (string) ($_POST['statut'] ?? ($existante['statut'] ?? 'draft')),
			'notes' => trim((string) ($_POST['notes'] ?? '')),
			'lignes' => $this->orderLines(),
		];

		// Seul le gestionnaire pilote le statut ; l'utilisateur modifie le contenu.
		if ($this->role() !== 'gestionnaire') {
			$data['statut'] = (string) ($existante['statut'] ?? 'draft');
		}
		$errors = [];
		if (!filter_var($data['client_id'], FILTER_VALIDATE_INT) || !$this->activeClientExists((int) $data['client_id'])) {
			$errors['client_id'] = 'Sélectionnez un client actif.';
		}
		if ($data['animal_id'] !== '' && (
			!filter_var($data['animal_id'], FILTER_VALIDATE_INT)
			|| !filter_var($data['client_id'], FILTER_VALIDATE_INT)
			|| !$this->orders->animalBelongsToClient((int) $data['animal_id'], (int) $data['client_id'])
		)) {
			$errors['animal_id'] = 'Choisissez un animal actif appartenant au client sélectionné.';
		}
		if (!array_key_exists($data['statut'], CommandeModel::STATUTS)) {
			$errors['statut'] = 'Statut de commande invalide.';
		} elseif ($existante !== null && !$this->orders->transitionAutorisee((string) $existante['statut'], $data['statut'])) {
			$errors['statut'] = 'Ce changement de statut n’est pas autorisé.';
		}
		if (!$data['lignes']) {
			$errors['lignes'] = 'Ajoutez au moins un article.';
		}
		foreach ($data['lignes'] as $line) {
			if ($line['produit_id'] < 1 || $line['quantite'] < 1) {
				$errors['lignes'] = 'Chaque article doit avoir un produit et une quantité positive.';
			}
		}
		if ($errors) {
			$this->render('order-form', [
				'clients' => $this->orders->activeClients(), 'animals' => $this->orders->activeAnimals(),
				'products' => $this->orders->activeProducts(), 'errors' => $errors, 'order' => $data,
				'isEdition' => $existante !== null,
			]);
			return;
		}
		try {
			if ($existante !== null) {
				$this->orders->update((int) $existante['id'], $data, (int) $this->user()['id']);
				$orderId = (int) $existante['id'];
				$action = 'modification';
				$message = 'Commande modifiée.';
			} else {
				$orderId = $this->orders->create($data, (int) $this->user()['id']);
				$action = 'creation';
				$message = 'Commande créée.';
			}
		} catch (\DomainException $error) {
			$this->render('order-form', [
				'clients' => $this->orders->activeClients(), 'animals' => $this->orders->activeAnimals(),
				'products' => $this->orders->activeProducts(), 'errors' => ['lignes' => $error->getMessage()],
				'order' => $data, 'isEdition' => $existante !== null,
			]);
			return;
		}
		$this->log($action, 'commande', $orderId);
		$this->flash('success', $message);
		$this->app->redirect('/commandes/' . $orderId);
	}

	public function changeOrderStatus(string $id): void
	{
		$this->requireGestionnaire();
		$this->requireCsrf();
		$order = $this->orderForEditor($id);
		$statut = (string) ($_POST['statut'] ?? '');

		if (!array_key_exists($statut, CommandeModel::STATUTS)) {
			$this->flash('error', 'Statut de commande invalide.');
			$this->app->redirect('/commandes/' . (int) $order['id']);
			return;
		}
		if (statut_commande_final((string) $order['statut'])) {
			$this->flash('error', 'Cette commande est déjà livrée ou annulée.');
			$this->app->redirect('/commandes/' . (int) $order['id']);
			return;
		}
		if (!$this->orders->transitionAutorisee((string) $order['statut'], $statut)) {
			$this->flash('error', 'Ce changement de statut n’est pas autorisé.');
			$this->app->redirect('/commandes/' . (int) $order['id']);
			return;
		}

		$this->orders->changerStatut((int) $order['id'], $statut, (int) $this->user()['id']);
		$this->log('changement_statut', 'commande', (int) $order['id']);
		$this->flash('success', 'Le statut de la commande est maintenant « ' . libelle_statut_commande($statut) . ' ».');
		$this->app->redirect('/commandes/' . (int) $order['id']);
	}

	public function deleteOrder(string $id): void
	{
		$this->requireGestionnaire();
		$this->requireCsrf();
		$orderId = $this->id($id);
		if (!$this->orders->softDelete($orderId)) {
			$this->app->halt(404, 'Commande introuvable.');
		}
		$this->log('mise_en_corbeille', 'commande', $orderId);
		$this->flash('success', 'Commande déplacée dans la corbeille.');
		$this->app->redirect('/commandes');
	}

	public function history(): void
	{
		$this->requireGestionnaire();
		$page = $this->pageNumber();
		$this->render('history', ['result' => $this->history->listPage($page), 'page' => $page]);
	}

	public function trash(): void
	{
		if (!in_array($this->role(), ['gestionnaire', 'administrateur'], true)) {
			$this->app->halt(403, 'Action réservée au gestionnaire et à l’administrateur.');
		}
		$page = $this->pageNumber();
		$this->render('trash', ['result' => $this->trash->listPage($page), 'page' => $page]);
	}

	public function restoreTrash(string $type, string $id): void
	{
		$this->requireGestionnaire();
		$this->requireCsrf();
		$recordId = $this->id($id);
		try {
			if (!$this->trash->restore($type, $recordId)) {
				$this->app->halt(404, 'Élément introuvable dans la corbeille.');
			}
		} catch (\DomainException $error) {
			$this->flash('error', $error->getMessage());
			$this->app->redirect('/corbeille');
			return;
		}
		$this->log('restauration', $type, $recordId);
		$this->flash('success', 'Élément restauré.');
		$this->app->redirect('/corbeille');
	}

	public function deleteTrashPermanently(string $type, string $id): void
	{
		$this->requireAdministrateur();
		$this->requireCsrf();
		$recordId = $this->id($id);
		try {
			if (!$this->trash->deletePermanently($type, $recordId)) {
				$this->app->halt(404, 'Élément introuvable dans la corbeille.');
			}
		} catch (PDOException $error) {
			$this->flash('error', 'Suppression impossible : des données liées doivent être conservées.');
			$this->app->redirect('/corbeille');
			return;
		}
		$this->log('suppression_definitive', $type, $recordId);
		$this->flash('success', 'Élément supprimé définitivement.');
		$this->app->redirect('/corbeille');
	}

	private function render(string $view, array $data = []): void
	{
		$flash = $_SESSION['flash'] ?? null;
		unset($_SESSION['flash']);
		$this->app->render('clinic/clinic', array_merge($data, [
			'view' => $view,
			'user' => $this->user(),
			'csrf' => Csrf::token(),
			'flash' => $flash,
		]));
	}

	private function user(): array
	{
		return $this->app->get('current_user');
	}

	private function role(): string
	{
		return (string) ($this->user()['role'] ?? '');
	}

	/**
	 * Création / modification des fiches clients, animaux et commandes :
	 * utilisateur et gestionnaire (l'administrateur n'a pas ce droit métier).
	 */
	private function requireBusinessEditor(): void
	{
		if (!in_array($this->role(), ['utilisateur', 'gestionnaire'], true)) {
			$this->app->halt(403, 'Action réservée aux utilisateurs et aux gestionnaires.');
		}
	}

	/**
	 * Suppression des fiches métier : gestionnaire uniquement.
	 */
	private function requireGestionnaire(): void
	{
		if ($this->role() !== 'gestionnaire') {
			$this->app->halt(403, 'Action réservée au gestionnaire.');
		}
	}

	/**
	 * Suppression définitive depuis la corbeille : administrateur uniquement.
	 */
	private function requireAdministrateur(): void
	{
		if ($this->role() !== 'administrateur') {
			$this->app->halt(403, 'La suppression définitive est réservée à l’administrateur.');
		}
	}

	/**
	 * Charge une commande modifiable par l'utilisateur courant.
	 * Un utilisateur ne peut modifier que ses propres commandes ; le
	 * gestionnaire peut modifier toutes les commandes.
	 */
	private function orderForEditor(string $id): array
	{
		$order = $this->orders->find($this->id($id));
		if ($order === null) {
			$this->app->halt(404, 'Commande introuvable.');
		}
		if ($this->role() !== 'gestionnaire' && (int) $order['utilisateur_id'] !== (int) $this->user()['id']) {
			$this->app->halt(403, 'Vous ne pouvez modifier que vos propres commandes.');
		}
		return $order;
	}

	private function requireCsrf(): void
	{
		if (!Csrf::isValid($_POST['csrf_token'] ?? null)) {
			$this->app->halt(403, 'La session du formulaire a expiré. Rechargez la page.');
		}
	}

	private function log(string $action, string $entity, int $entityId): void
	{
		$this->history->record((int) $this->user()['id'], $action, $entity, $entityId);
	}

	private function flash(string $type, string $message): void
	{
		if (function_exists('flash')) {
			flash($type, $message);
			return;
		}
		$_SESSION['flash'] = ['type' => $type, 'message' => $message];
	}

	private function pageNumber(): int
	{
		return max(1, min(100000, (int) ($_GET['page'] ?? 1)));
	}

	private function id(string $id): int
	{
		$value = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
		if ($value === false) {
			$this->app->halt(404, 'Élément introuvable.');
		}
		return (int) $value;
	}

	private function clientInput(): array
	{
		return [
			'prenom' => trim((string) ($_POST['prenom'] ?? '')),
			'nom' => trim((string) ($_POST['nom'] ?? '')),
			'telephone' => trim((string) ($_POST['telephone'] ?? '')),
			'email' => trim((string) ($_POST['email'] ?? '')),
			'adresse' => trim((string) ($_POST['adresse'] ?? '')),
		];
	}

	private function validateClient(array $data): array
	{
		$errors = [];
		if ($data['prenom'] === '' || $this->textLength($data['prenom']) > 100) {
			$errors['prenom'] = 'Le prénom est obligatoire (100 caractères maximum).';
		}
		if ($data['nom'] === '' || $this->textLength($data['nom']) > 100) {
			$errors['nom'] = 'Le nom est obligatoire (100 caractères maximum).';
		}
		if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
			$errors['email'] = 'Saisissez une adresse e-mail valide.';
		}
		if ($this->textLength($data['telephone']) > 30 || $this->textLength($data['email']) > 254 || $this->textLength($data['adresse']) > 500) {
			$errors['general'] = 'Un des champs dépasse la longueur autorisée.';
		}
		return $errors;
	}

	private function animalInput(): array
	{
		return [
			'client_id' => trim((string) ($_POST['client_id'] ?? '')),
			'nom' => trim((string) ($_POST['nom'] ?? '')),
			'id_espece' => trim((string) ($_POST['id_espece'] ?? '')),
			'id_race' => trim((string) ($_POST['id_race'] ?? '')),
			'date_naissance' => trim((string) ($_POST['date_naissance'] ?? '')),
			'sexe' => (string) ($_POST['sexe'] ?? 'inconnu'),
			'poids_kg' => trim((string) ($_POST['poids_kg'] ?? '')),
			'notes' => trim((string) ($_POST['notes'] ?? '')),
		];
	}

	private function validateAnimal(array $data): array
	{
		$errors = [];
		if (!filter_var($data['client_id'], FILTER_VALIDATE_INT) || !$this->activeClientExists((int) $data['client_id'])) {
			$errors['client_id'] = 'Sélectionnez un client actif.';
		}
		if ($data['nom'] === '' || $this->textLength($data['nom']) > 100) {
			$errors['nom'] = 'Le nom est obligatoire (100 caractères maximum).';
		}

		$especeId = filter_var($data['id_espece'], FILTER_VALIDATE_INT);
		if ($especeId === false || $especeId < 1 || !$this->animals->especeExists((int) $especeId)) {
			$errors['id_espece'] = 'Sélectionnez une espèce valide.';
			$especeId = false;
		}

		if ($data['id_race'] !== '') {
			$raceId = filter_var($data['id_race'], FILTER_VALIDATE_INT);
			if ($raceId === false || $raceId < 1) {
				$errors['id_race'] = 'Sélectionnez une race valide.';
			} elseif ($especeId !== false && !$this->animals->raceBelongsToEspece((int) $raceId, (int) $especeId)) {
				$errors['id_race'] = 'La race sélectionnée ne correspond pas à l’espèce.';
			}
		}

		if (!in_array($data['sexe'], ['male', 'femelle', 'inconnu'], true)) {
			$errors['sexe'] = 'Sélectionnez une valeur valide.';
		}
		if ($data['poids_kg'] !== '' && (!is_numeric($data['poids_kg']) || (float) $data['poids_kg'] <= 0)) {
			$errors['poids_kg'] = 'Le poids doit être un nombre positif.';
		}
		if ($data['date_naissance'] !== '' && !$this->validDate($data['date_naissance'])) {
			$errors['date_naissance'] = 'Saisissez une date valide.';
		}
		return $errors;
	}

	private function orderLines(): array
	{
		$productIds = $_POST['produit_id'] ?? [];
		$quantities = $_POST['quantite'] ?? [];
		if (!is_array($productIds) || !is_array($quantities)) {
			return [];
		}
		$lines = [];
		foreach ($productIds as $index => $productId) {
			$quantity = $quantities[$index] ?? '';
			if (trim((string) $productId) === '' && trim((string) $quantity) === '') {
				continue;
			}
			$lines[] = [
				'produit_id' => filter_var($productId, FILTER_VALIDATE_INT) ?: 0,
				'quantite' => filter_var($quantity, FILTER_VALIDATE_INT) ?: 0,
			];
		}
		return $lines;
	}

	private function activeClientExists(int $id): bool
	{
		$stmt = Flight::db()->prepare('SELECT 1 FROM clients WHERE id = :id AND date_suppression IS NULL');
		$stmt->execute(['id' => $id]);
		return (bool) $stmt->fetchColumn();
	}

	private function validDate(string $date): bool
	{
		$parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
		return $parsed !== false && $parsed->format('Y-m-d') === $date && $date <= date('Y-m-d');
	}

	/**
	 * Vérifie le format d'une date utilisée dans un filtre.
	 */
	private function validDateInput(string $date): string
	{
		if ($date === '') {
			return '';
		}
		$parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
		return $parsed !== false && $parsed->format('Y-m-d') === $date ? $date : '';
	}

	private function textLength(string $value): int
	{
		return function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
	}
}
