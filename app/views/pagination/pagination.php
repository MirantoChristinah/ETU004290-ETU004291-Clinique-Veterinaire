<?php
$totalPages = max(1, (int) ceil($result['total'] / $result['perPage']));
$query = $_GET;
?>
<nav class="pagination" aria-label="Pagination">
	<span><?= $e($result['total']) ?> résultat(s) · page <?= $e($page) ?> sur <?= $e($totalPages) ?></span>
	<?php if ($page > 1): $query['page'] = $page - 1; ?><a class="button button-secondary" href="?<?= $e(http_build_query($query)) ?>">Précédent</a><?php endif; ?>
	<?php if ($page < $totalPages): $query['page'] = $page + 1; ?><a class="button button-secondary" href="?<?= $e(http_build_query($query)) ?>">Suivant</a><?php endif; ?>
</nav>
