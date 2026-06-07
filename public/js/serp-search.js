var rowCount = 2;
var MAX_ROWS = 5;
var MIN_ROWS = 1;

function updateCounter() {
    var countEl = document.getElementById('queryCount');
    var addBtn  = document.getElementById('addQueryBtn');

    if (countEl) countEl.textContent = '(' + rowCount + '/' + MAX_ROWS + ')';
    if (addBtn)  addBtn.disabled = rowCount >= MAX_ROWS;

    var rows = document.querySelectorAll('.query-row');
    rows.forEach(function (row) {
        var btn = row.querySelector('.btn-remove');
        if (btn) btn.style.visibility = rows.length <= MIN_ROWS ? 'hidden' : 'visible';
    });

    document.querySelectorAll('.query-number').forEach(function (el, i) {
        el.textContent = i + 1;
    });
}

function addRow() {
    if (rowCount >= MAX_ROWS) return;
    rowCount++;

    var container = document.getElementById('queryContainer');
    var div = document.createElement('div');
    div.className = 'query-row';
    div.id = 'row-' + rowCount;
    div.innerHTML =
        '<div class="query-number">' + rowCount + '</div>' +
        '<input type="text" name="queries[]" class="form-control query-input"' +
        ' placeholder="Enter search query..." maxlength="200">' +
        '<button type="button" class="btn-remove" onclick="removeRow(this)" title="Remove">' +
        '<i class="fa-solid fa-xmark"></i></button>';

    container.appendChild(div);
    div.querySelector('input').focus();
    updateCounter();
}

function removeRow(btn) {
    var rows = document.querySelectorAll('.query-row');
    if (rows.length <= MIN_ROWS) return;
    btn.closest('.query-row').remove();
    rowCount--;
    updateCounter();
}

function clearAll() {
    document.querySelectorAll('.query-input').forEach(function (input) {
        input.value = '';
    });
    var first = document.querySelector('.query-input');
    if (first) first.focus();
}

document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('searchForm');

    if (form) {
        MAX_ROWS = parseInt(form.getAttribute('data-max')) || MAX_ROWS;
        MIN_ROWS = parseInt(form.getAttribute('data-min')) || MIN_ROWS;

        form.addEventListener('submit', function () {
            var filled = Array.from(document.querySelectorAll('.query-input'))
                .filter(function (i) { return i.value.trim() !== ''; });
            if (filled.length > 0) {
                var overlay = document.getElementById('loadingOverlay');
                if (overlay) overlay.classList.add('active');
            }
        });
    }

    updateCounter();
});
