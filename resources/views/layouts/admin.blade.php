<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') | UCLM Canteen Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin">
    <x-admin-sidebar />
    <div class="admin-overlay"></div>

    <div class="admin-main">
        {{-- Top bar: only visible on tablet/phone, holds the hamburger --}}
        <header class="admin-topbar">
            <button type="button" class="admin-menu-btn" aria-label="Open menu"
                    aria-expanded="false" aria-controls="admin-sidebar">
                <x-icon name="bars" />
            </button>
            <span class="admin-topbar-title">@yield('title', 'Admin')</span>
        </header>

        <main class="admin-content">
            @if (session('success'))
                <div class="flash flash-success" role="status" data-flash>
                    <x-icon name="check" />
                    <span>{{ session('success') }}</span>
                    <button type="button" class="flash-close" aria-label="Dismiss">&times;</button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- Delete confirmation pop up (used by any form that has the data-confirm attribute) --}}
    <div id="confirm-modal" class="modal-backdrop" hidden role="dialog" aria-modal="true" aria-labelledby="confirm-title">
        <div class="confirm-card">
            <div class="confirm-icon"><x-icon name="alert" /></div>
            <h2 id="confirm-title">Are you sure?</h2>
            <p id="confirm-text"></p>
            <div class="confirm-actions">
                <button type="button" class="btn btn-outline" id="confirm-cancel">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirm-ok">Delete</button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var body = document.body;

            /* ---------- Sidebar drawer (tablet / phone) ---------- */
            var sidebar = document.getElementById('admin-sidebar');
            var overlay = document.querySelector('.admin-overlay');
            var openBtn = document.querySelector('.admin-menu-btn');
            var closeBtn = document.querySelector('.sidebar-close');

            function setNav(open) {
                sidebar.classList.toggle('is-open', open);
                overlay.classList.toggle('is-open', open);
                body.classList.toggle('admin-lock', open);
                if (openBtn) openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
            if (openBtn) openBtn.addEventListener('click', function () { setNav(true); });
            if (closeBtn) closeBtn.addEventListener('click', function () { setNav(false); });
            overlay.addEventListener('click', function () { setNav(false); });
            sidebar.querySelectorAll('a').forEach(function (a) {
                a.addEventListener('click', function () { setNav(false); });
            });
            window.addEventListener('resize', function () { if (window.innerWidth > 960) setNav(false); });

            /* ---------- Flash message close button ---------- */
            document.querySelectorAll('[data-flash]').forEach(function (el) {
                var x = el.querySelector('.flash-close');
                if (x) x.addEventListener('click', function () { el.remove(); });
            });

            /* ---------- Delete confirmation pop up ---------- */
            var modal = document.getElementById('confirm-modal');
            var titleEl = document.getElementById('confirm-title');
            var textEl = document.getElementById('confirm-text');
            var okBtn = document.getElementById('confirm-ok');
            var cancelBtn = document.getElementById('confirm-cancel');
            var pendingForm = null;
            var lastFocus = null;

            function openConfirm(form) {
                pendingForm = form;
                lastFocus = document.activeElement;
                titleEl.textContent = form.dataset.confirmTitle || 'Are you sure?';
                textEl.textContent = form.dataset.confirmText || '';
                okBtn.textContent = form.dataset.confirmButton || 'Delete';
                modal.hidden = false;
                body.classList.add('admin-lock');
                cancelBtn.focus();
            }
            function closeConfirm() {
                modal.hidden = true;
                pendingForm = null;
                if (!sidebar.classList.contains('is-open')) body.classList.remove('admin-lock');
                if (lastFocus) lastFocus.focus();
            }

            document.addEventListener('submit', function (e) {
                var form = e.target;
                if (form.matches && form.matches('form[data-confirm]')) {
                    e.preventDefault();
                    openConfirm(form);
                }
            });
            okBtn.addEventListener('click', function () {
                var form = pendingForm;
                modal.hidden = true;
                if (form) form.submit();   // submitting the real DELETE form
            });
            cancelBtn.addEventListener('click', closeConfirm);
            modal.addEventListener('click', function (e) { if (e.target === modal) closeConfirm(); });
            document.addEventListener('keydown', function (e) {
                if (e.key !== 'Escape') return;
                if (!modal.hidden) closeConfirm(); else setNav(false);
            });

            /* ---------- Table search + status filter chips ---------- */
            var rows = document.querySelectorAll('[data-filter-row]');
            if (rows.length) {
                var search = document.querySelector('[data-table-search]');
                var chips = document.querySelectorAll('[data-status-chip]');
                var empty = document.querySelector('.no-results');
                var activeStatus = 'all';

                function applyFilters() {
                    var q = search ? search.value.trim().toLowerCase() : '';
                    var shown = 0;
                    rows.forEach(function (row) {
                        var okText = !q || (row.dataset.search || '').indexOf(q) !== -1;
                        var okStatus = activeStatus === 'all' || row.dataset.status === activeStatus;
                        row.hidden = !(okText && okStatus);
                        if (!row.hidden) shown++;
                    });
                    if (empty) empty.hidden = shown !== 0;
                }

                if (search) search.addEventListener('input', applyFilters);
                chips.forEach(function (chip) {
                    chip.addEventListener('click', function () {
                        activeStatus = chip.dataset.statusChip;
                        chips.forEach(function (c) {
                            var on = c === chip;
                            c.classList.toggle('active', on);
                            c.setAttribute('aria-pressed', on ? 'true' : 'false');
                        });
                        applyFilters();
                    });
                });
            }
        })();
    </script>
</body>
</html>
