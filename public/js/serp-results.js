document.addEventListener('DOMContentLoaded', function () {
    var table = document.getElementById('resultsTable');
    if (table) {
        $(table).DataTable({
            pageLength: 25,
            order: [[0, 'asc'], [1, 'asc']],
            columnDefs: [
                { orderable: false, targets: [3] }
            ],
            language: {
                search: '',
                searchPlaceholder: 'Search results...',
                lengthMenu: 'Show _MENU_ results',
                info: 'Showing _START_–_END_ of _TOTAL_ results',
                emptyTable: 'No results found.'
            },
            dom: '<"row align-items-center mb-3"<"col-sm-6"l><"col-sm-6"f>>rtip'
        });
    }
});
