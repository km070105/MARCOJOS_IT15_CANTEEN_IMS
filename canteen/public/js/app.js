/* ================================================
   public/js/app.js — Canteen IMS Shared JS
   ================================================ */

/* ── MODAL ───────────────────────────────── */
function openModal(id) {
    var el = document.getElementById(id);
    if (!el) return;
    el.classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeModal(id) {
    var el = document.getElementById(id);
    if (!el) return;
    el.classList.remove('open');
    document.body.style.overflow = '';
}

// Close on overlay background click
document.addEventListener('click', function (e) {
    if (e.target.classList.contains('modal-overlay')) {
        e.target.classList.remove('open');
        document.body.style.overflow = '';
    }
});

// Close on Escape key
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal-overlay.open').forEach(function (m) {
            m.classList.remove('open');
            document.body.style.overflow = '';
        });
    }
});

/* ── DELETE CONFIRM ──────────────────────── */
function confirmDel(event, label) {
    var msg = 'Are you sure you want to delete "' + label + '"?\nThis action cannot be undone.';
    if (!window.confirm(msg)) {
        event.preventDefault();
        return false;
    }
    return true;
}

/* ── CSV EXPORT ──────────────────────────── */
function exportCSV(tableId, filename) {
    var table = document.getElementById(tableId);
    if (!table) return;

    var rows = [];

    // Header row
    var headers = Array.from(table.querySelectorAll('thead th')).map(function (th) {
        return '"' + th.textContent.trim().replace(/"/g, '""') + '"';
    });
    rows.push(headers.join(','));

    // Data rows (skip hidden rows)
    Array.from(table.querySelectorAll('tbody tr')).forEach(function (tr) {
        if (tr.style.display === 'none') return;
        var cols = Array.from(tr.querySelectorAll('td')).map(function (td) {
            return '"' + td.textContent.trim().replace(/\s+/g, ' ').replace(/"/g, '""') + '"';
        });
        rows.push(cols.join(','));
    });

    var blob = new Blob([rows.join('\n')], { type: 'text/csv;charset=utf-8;' });
    var url  = URL.createObjectURL(blob);
    var a    = document.createElement('a');
    a.href     = url;
    a.download = filename + '_' + new Date().toISOString().slice(0, 10) + '.csv';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
}

/* ── AUTO-DISMISS FLASH ──────────────────── */
document.addEventListener('DOMContentLoaded', function () {
    var flash = document.getElementById('flash-msg');
    if (!flash) return;
    setTimeout(function () {
        flash.style.transition = 'opacity .5s';
        flash.style.opacity = '0';
        setTimeout(function () { flash.remove(); }, 500);
    }, 4500);
});