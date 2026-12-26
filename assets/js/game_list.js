$(document).ready(function () {
    $('#titleFilter').select2({ placeholder: selectTitlePlaceholder, width: '150px' });
    $('#categoryFilter').select2({ placeholder: selectCategoryPlaceholder, width: '200px' });
    $('#usernameFilter').select2({ placeholder: selectContributorPlaceholder, width: '200px' });

    let pending;
    function updateResults(query) {
        // A slower response for a previous selection must not replace the latest page.
        if (pending) pending.abort();
        pending = $.get('filter_games.php' + query)
            .done(function (html) {
                $('#game-results').html(html);
                history.replaceState(null, '', query);
            })
            .fail(function (_, status) {
                if (status !== 'abort') window.location.search = query;
            });
    }

    $('#titleFilter, #categoryFilter, #usernameFilter').on('change', function () {
        const current = new URLSearchParams(window.location.search);
        const filters = {
            page: 1,
            title: $('#titleFilter').val(),
            category: $('#categoryFilter').val(),
            github_username: $('#usernameFilter').val()
        };
        for (const key of ['search', 'sort']) {
            if (current.has(key)) filters[key] = current.get(key);
        }
        updateResults('?' + $.param(filters));
    });

    $('#game-results').on('click', '.page-link', function (event) {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        updateResults(this.search);
    });

    $(".btn-close, .btn-close2").on("click", function () {
        $("#gameModal").modal("hide");
    });

    $(document).on("click", ".btn-details", function () {
        var gameDetails = $(this).data("game-details");

        // Update the modal content with game details
        $("#gameModal .modal-title").text(gameDetails.title);
        $("#gameModal .modal-body").html(
            "<p><strong>Category:</strong> " + gameDetails.category + "</p>" +
            "<p><strong>Release Date:</strong> " + gameDetails.release_date + "</p>" +
            "<p><strong>Sales Numbers (Approx):</strong> " + gameDetails.sales_numbers + "</p>" +
            "<p><strong>Contributor:</strong> " + gameDetails.github_username + "</p>"
        );

        // Show the modal manually
        $("#gameModal").modal("show");
    });
});
