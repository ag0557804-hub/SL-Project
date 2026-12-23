// Confirm before delete
document.addEventListener('click', function (e) {
    if (e.target.matches('.btn-delete')) {
        if (!confirm('Are you sure you want to delete this record?')) {
            e.preventDefault();
        }
    }
});

// Live client-side table filter (in addition to server-side search)
document.addEventListener('DOMContentLoaded', function () {
    const liveFilter = document.getElementById('liveFilter');
    const table = document.getElementById('dataTable');
    if (liveFilter && table) {
        liveFilter.addEventListener('keyup', function () {
            const q = liveFilter.value.toLowerCase();
            table.querySelectorAll('tbody tr').forEach(function (row) {
                row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    }
});
