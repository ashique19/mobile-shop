@php
    $user = auth('tenant')->user();
    $canReports = $user?->can('reports.view');
    $canBusiness = $user?->can('business.manage');
    $canStaff = $user?->can('staff.manage');
    $canInventory = $user?->can('inventory.view');
    $canIssueInvoices = $user?->can('invoices.issue');
    $canInvoicesHub = $canIssueInvoices || $canReports;
    $showSettings = $canBusiness || $canStaff;
    $showCatalog = $canInventory;
    $showReports = $canReports;
@endphp

<p class="app-sidebar__group">{{ __('nav.group_sell') }}</p>
<a href="{{ localized_route('admin.pos.home') }}" @class(['app-nav-link', 'app-nav-link--active' => $active === 'pos'])>
    <x-app.icon name="cart" class="h-5 w-5 shrink-0" />
    <span class="app-sidebar__label">{{ __('pos.nav_pos') }}</span>
</a>
@if ($branchParam)
    <a href="{{ localized_route('admin.pos.history', [$branchParam]) }}" @class(['app-nav-link', 'app-nav-link--active' => $active === 'orders'])>
        <x-app.icon name="clipboard" class="h-5 w-5 shrink-0" />
        <span class="app-sidebar__label">{{ __('pos.nav_orders') }}</span>
    </a>
    <a href="{{ localized_route('admin.pos.eod', [$branchParam]) }}" @class(['app-nav-link', 'app-nav-link--active' => $active === 'eod'])>
        <x-app.icon name="clock" class="h-5 w-5 shrink-0" />
        <span class="app-sidebar__label">{{ __('pos.nav_eod') }}</span>
    </a>
@endif

@if ($canInvoicesHub)
    <p class="app-sidebar__group">{{ __('nav.group_invoices') }}</p>
    <a href="{{ localized_route('admin.invoices') }}" @class(['app-nav-link', 'app-nav-link--active' => $active === 'invoices'])>
        <x-app.icon name="document" class="h-5 w-5 shrink-0" />
        <span class="app-sidebar__label">{{ __('invoices.nav') }}</span>
    </a>
@endif

@if ($showCatalog)
    <p class="app-sidebar__group">{{ __('nav.group_catalog') }}</p>
    <a href="{{ localized_route('admin.catalog') }}" @class(['app-nav-link', 'app-nav-link--active' => $active === 'catalog'])>
        <x-app.icon name="phone" class="h-5 w-5 shrink-0" />
        <span class="app-sidebar__label">{{ __('catalog.nav') }}</span>
    </a>
    <a href="{{ localized_route('admin.inventory') }}" @class(['app-nav-link', 'app-nav-link--active' => $active === 'inventory'])>
        <x-app.icon name="cube" class="h-5 w-5 shrink-0" />
        <span class="app-sidebar__label">{{ __('inventory.nav') }}</span>
    </a>
@endif

@if ($showReports)
    <p class="app-sidebar__group">{{ __('nav.group_reports') }}</p>
    <a href="{{ localized_route('admin.reports') }}" @class(['app-nav-link', 'app-nav-link--active' => $active === 'analytics'])>
        <x-app.icon name="chart" class="h-5 w-5 shrink-0" />
        <span class="app-sidebar__label">{{ __('reports.nav') }}</span>
    </a>
    <a href="{{ localized_route('admin.vat-returns') }}" @class(['app-nav-link', 'app-nav-link--active' => $active === 'vat-returns'])>
        <x-app.icon name="document" class="h-5 w-5 shrink-0" />
        <span class="app-sidebar__label">VAT Returns</span>
    </a>
@endif

@if ($showSettings)
    <p class="app-sidebar__group">{{ __('nav.group_settings') }}</p>
    @if ($canBusiness)
        <a href="{{ localized_route('admin.business') }}" @class(['app-nav-link', 'app-nav-link--active' => $active === 'business'])>
            <x-app.icon name="briefcase" class="h-5 w-5 shrink-0" />
            <span class="app-sidebar__label">{{ __('business.nav') }}</span>
        </a>
    @endif
    @if ($canStaff)
        <a href="{{ localized_route('admin.team') }}" @class(['app-nav-link', 'app-nav-link--active' => $active === 'team'])>
            <x-app.icon name="identification" class="h-5 w-5 shrink-0" />
            <span class="app-sidebar__label">{{ __('operations.nav') }}</span>
        </a>
    @endif
@endif
