<header class="site-header">
    <div class="header-inner">
        {{-- Clicking the logo/brand goes back to Home --}}
        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('images/chef-logo.png') }}" alt="" class="brand-logo">
            <span>UCLM Campus Canteen</span>
        </a>

        <button class="nav-toggle" type="button" aria-label="Open menu"
                aria-expanded="false" aria-controls="main-nav">
            <span></span><span></span><span></span>
        </button>

        {{-- Dim background behind the mobile drawer --}}
        <div class="nav-overlay"></div>

        <nav id="main-nav" class="main-nav">
            <button class="nav-close" type="button" aria-label="Close menu">&times;</button>
            <a href="{{ route('home') }}"    class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('menu') }}"    class="{{ request()->routeIs('menu') ? 'active' : '' }}">Menu</a>
            <a href="{{ route('orders.create') }}" class="{{ request()->routeIs('orders.\*') ? 'active' : '' }}">Order</a>
            <a href="{{ route('about') }}"   class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact Us</a>
        </nav>
    </div>

    <script>
        (function () {
            var toggle  = document.querySelector('.nav-toggle');
            var nav     = document.getElementById('main-nav');
            var overlay = document.querySelector('.nav-overlay');
            var close   = document.querySelector('.nav-close');
            if (!toggle || !nav) return;

            function setOpen(open) {
                nav.classList.toggle('is-open', open);
                if (overlay) overlay.classList.toggle('is-open', open);
                document.body.classList.toggle('nav-open', open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            }

            toggle.addEventListener('click', function () {
                setOpen(!nav.classList.contains('is-open'));
            });
            if (close)   close.addEventListener('click', function () { setOpen(false); });
            if (overlay) overlay.addEventListener('click', function () { setOpen(false); });
            nav.querySelectorAll('a').forEach(function (a) {
                a.addEventListener('click', function () { setOpen(false); });
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') setOpen(false);
            });
            window.addEventListener('resize', function () {
                if (window.innerWidth > 860) setOpen(false);
            });
        })();
    </script>
</header>