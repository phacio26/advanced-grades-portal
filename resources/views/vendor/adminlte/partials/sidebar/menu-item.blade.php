@inject('menuItemHelper', 'JeroenNoten\LaravelAdminLte\Helpers\MenuItemHelper')

@if ($menuItemHelper->isHeader($item))

    {{-- Header Menu Item --}}
    @include('adminlte::partials.sidebar.menu-item-header')

@elseif (isset($item['route']) && $item['route'] === 'logout')

    {{-- ===================================================================== --}}
    {{-- ==       PURE HTML LOGOUT FORM - JAVASCRIPT-INDEPENDENT FIX        == --}}
    {{-- ===================================================================== --}}
    <li class="nav-item">
        <form action="{{ route('logout') }}" method="POST" style="width: 100%;">
            @csrf
            {{-- This button is styled to look exactly like a sidebar link --}}
            <button type="submit" class="nav-link btn btn-link text-left" style="width: 100%; border: none; outline: none; display: flex; align-items: center;">
                <i class="{{ $item['icon'] ?? 'far fa-fw fa-circle' }} {{ $item['icon_color'] ?? '' }}"></i>
                <p style="margin-left: 0.5rem;">{{ $item['text'] }}</p>
            </button>
        </form>
    </li>
    {{-- ===================================================================== --}}
    {{-- ==                          END OF THE FIX                         == --}}
    {{-- ===================================================================== --}}

@elseif ($menuItemHelper->isSubmenu($item))

    {{-- Treeview Menu Item --}}
    @include('adminlte::partials.sidebar.menu-item-treeview')

@elseif ($menuItemHelper->isLink($item))

    {{-- Link Menu Item --}}
    @include('adminlte::partials.sidebar.menu-item-link')

@endif