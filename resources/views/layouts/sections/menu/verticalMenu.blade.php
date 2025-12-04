@php
  use Illuminate\Support\Facades\Route;
  $currentRouteName = Route::currentRouteName();
@endphp

<aside id="layout-menu" class="layout-menu menu-vertical menu">

  <!-- App Brand -->
  <div class="app-brand demo">
    <a href="{{ url('/') }}" class="app-brand-link">
      <span class="app-brand-logo demo me-1">@include('_partials.macros')</span>
      <span class="app-brand-text demo menu-text fw-semibold ms-2">{{ config('variables.templateName') }}</span>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
      <i class="menu-toggle-icon d-xl-none align-middle"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">
    @foreach ($menuData[0]->menu as $menu)
      {{-- Menu Header --}}
      @if (isset($menu->menuHeader))
        <li class="menu-header mt-7">
          <span class="menu-header-text">{{ __($menu->menuHeader) }}</span>
        </li>
      @else
        @php
          $activeClass = '';

          // If menu slug is an array, check all slugs
          if (is_array($menu->slug)) {
              foreach ($menu->slug as $slug) {
                  if (str_starts_with($currentRouteName, $slug)) {
                      $activeClass = 'active open';
                      break;
                  }
              }
          } else {
              if (str_starts_with($currentRouteName, $menu->slug)) {
                  $activeClass = 'active open';
              }
          }
        @endphp

        <li class="menu-item {{ $activeClass }}">
          <a href="{{ isset($menu->url) ? url($menu->url) : 'javascript:void(0);' }}"
            class="{{ isset($menu->submenu) ? 'menu-link menu-toggle' : 'menu-link' }}"
            @if (isset($menu->target) && !empty($menu->target)) target="_blank" @endif>

            @isset($menu->icon)
              <i class="{{ $menu->icon }}"></i>
            @endisset

            <div>{{ $menu->name ?? '' }}</div>

            @isset($menu->badge)
              <div class="badge rounded-pill bg-{{ $menu->badge[0] }} rounded-pill ms-auto">{{ $menu->badge[1] }}</div>
            @endisset
          </a>

          {{-- Submenu --}}
          @isset($menu->submenu)
            @include('layouts.sections.menu.submenu', [
                'menu' => $menu->submenu,
                'currentRouteName' => $currentRouteName,
            ])
          @endisset
        </li>
      @endif
    @endforeach
  </ul>

</aside>
