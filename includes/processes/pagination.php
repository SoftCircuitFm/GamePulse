<?php
// Keep the full list for the select boxes. Only the matching rows are paginated.
$filteredGames = $games;
$filters = [];
foreach (['title', 'category', 'github_username'] as $field) {
    $values = array_filter((array) ($_GET[$field] ?? []), 'is_string');
    $filters[$field] = $values;
    if ($values) {
        $filteredGames = array_filter($filteredGames, function ($row) use ($field, $values) {
            return in_array($row[$field], $values, true);
        });
    }
}

$itemsPerPage = array_filter($filters) ? 5 : 20;
$totalPages = (int) ceil(count($filteredGames) / $itemsPerPage);
$currentPage = (int) ($_GET['page'] ?? 1);
if ($currentPage < 1 || $currentPage > $totalPages) {
    $currentPage = 1;
}

$gamesPage = array_slice($filteredGames, ($currentPage - 1) * $itemsPerPage, $itemsPerPage);
