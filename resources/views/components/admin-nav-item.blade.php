@props(['route', 'icon' => 'circle'])

<a href="{{ route($route) }}"
   class="admin-nav-item {{ request()->routeIs($route) || request()->routeIs(explode('.', $route)[0].'.*') ? 'active' : '' }}">
    <i data-lucide="{{ $icon }}" class="w-4 h-4 flex-shrink-0"></i>
    <span>{{ $slot }}</span>
</a>

