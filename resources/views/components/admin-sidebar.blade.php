<aside class="admin-sidebar" id="admin-sidebar" aria-label="Admin navigation">
    <div class="sidebar-brand">
        <img src="{{ asset('images/chef-logo.png') }}" alt="" class="sidebar-logo">
        <div>
            <strong>UCLM Canteen</strong>
            <span>Admin panel</span>
        </div>
        <button type="button" class="sidebar-close" aria-label="Close menu">&times;</button>
    </div>

    <nav class="sidebar-nav">
        <p class="sidebar-label">Manage</p>
        <a href="{{ route('admin.menu-items.index') }}"
           class="{{ request()->routeIs('admin.menu-items.*') ? 'active' : '' }}">
            <x-icon name="menu" /> Menu items
        </a>
        <a href="{{ route('admin.orders.index') }}"
           class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <x-icon name="receipt" /> Orders
        </a>

        <p class="sidebar-label">Shortcuts</p>
        <a href="{{ route('home') }}" target="_blank" rel="noopener">
            <x-icon name="external" /> View website
        </a>
        <a href="{{ url('/api/catalog') }}" target="_blank" rel="noopener">
            <x-icon name="code" /> Catalog JSON <span class="tag">API</span>
        </a>
    </nav>
</aside>
