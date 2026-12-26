<?php
$tableLink = function ($changes) use ($filters) {
    $query = $filters + array_intersect_key($_GET, ['search' => true, 'sort' => true]);
    return '?' . htmlspecialchars(http_build_query(array_merge($query, $changes)), ENT_QUOTES, 'UTF-8');
};
?>
<!-- Game List Table -->
<table class="table table-bordered table-striped" id="game-table">
    <thead>
    <tr>
        <th><a href="<?= $tableLink(['sort' => 'title']) ?>"><?php echo $game_title[$langue]; ?></a></th>
        <th><?php echo $game_category[$langue]; ?></th>
        <th><a href="<?= $tableLink(['sort' => $sort === 'newest' ? 'oldest' : 'newest']) ?>"><?php echo $game_date[$langue]; ?></a></th>
        <th><a href = "<?= $tableLink(['sort' => $sort === 'highest' ? 'lowest' : 'highest']) ?>"><?php echo $game_sales_number[$langue]; ?></a></th>
        <th><?php echo $game_contributor[$langue]; ?></th>
        <th><?php echo $game_trailer[$langue]; ?></th>
        <th><?php echo $game_actions[$langue]; ?></th>
    </tr>
    </thead>
    <tbody>
        <?php foreach ($gamesPage as $game) : ?>
            <tr>
                <td><?php echo $game['title']; ?></td>
                <td><?php echo $game['category']; ?></td>
                <td><?php echo $game['release_date']; ?></td>
                <td><?php echo $game['sales_numbers']; ?></td>
                <td><?php echo $game['github_username']; ?></td>
                <td>
                    <?php if (!empty($game['youtube_trailer'])) : ?>
                        <a class="btn btn-primary btn-trailer" href="<?php echo $game['youtube_trailer']; ?>" target="_blank"><?php echo $game_trailer_btn[$langue]; ?></a>
                    <?php endif; ?>
                </td>
                <td><button class="btn btn-primary btn-details" data-game-details="<?php echo htmlspecialchars(json_encode($game), ENT_QUOTES, 'UTF-8'); ?>"><?php echo $game_details[$langue]; ?></button></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Pagination -->
<nav aria-label="Page navigation">
    <ul class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
            <li class="page-item <?php echo ($i == $currentPage) ? 'active' : ''; ?>">
                <a class="page-link" href="<?= $tableLink(['page' => $i]) ?>"><?php echo $i; ?></a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>
