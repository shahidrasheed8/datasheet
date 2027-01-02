<aside class="sidebar" x-data="{ open: false }" x-bind:class="{ 'open': open }">
    <div class="sidebar-top">
        <a href="{{ route('dashboard') }}" class="brand">
            <x-application-logo />
            <span>{{ __('ORCIVAL DATASHEETS GENERATOR') }}</span>
        </a>
        <button type="button" class="menu-toggle" x-on:click="open = ! open" x-bind:aria-expanded="open.toString()" aria-controls="sidebar-menu" aria-label="{{ __('Menu') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" /></svg>
        </button>
    </div>

    <div class="sidebar-menu" id="sidebar-menu">
        <nav>
            <a href="{{ route('dashboard') }}" @class(['nav-item', 'active' => request()->routeIs('dashboard') || request()->is('/', 'dashboard')])>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-8 9 8v9a1 1 0 01-1 1h-5v-7H9v7H4a1 1 0 01-1-1z" /></svg>
                {{ __('Dashboard') }}
            </a>
            <a href="{{ route('datasheet') }}" @class(['nav-item', 'active' => request()->routeIs('datasheet')])>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H6a1 1 0 00-1 1v16a1 1 0 001 1h12a1 1 0 001-1V8zM14 3v5h5M9 13h6M9 17h6" /></svg>
                {{ __('Datasheets') }}
            </a>
            @if (Auth::user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" @class(['nav-item', 'active' => request()->routeIs('admin.*')])>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="4" /><path d="M2 21v-1a6 6 0 0112 0v1M16 4.3a4 4 0 010 7.4M22 21v-1a6 6 0 00-4-5.6" /></svg>
                    {{ __('Administration') }}
                </a>
            @endif
            <a href="{{ route('profile.edit') }}" @class(['nav-item', 'active' => request()->routeIs('profile.*')])>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4" /><path d="M4 21v-1a8 8 0 0116 0v1" /></svg>
                {{ __('Profile') }}
            </a>
            @if (! Auth::user()->hasVerifiedEmail())
                <a href="{{ route('verification.notice') }}" class="nav-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="1" /><path d="M3 7l9 6 9-6" /></svg>
                    {{ __('Verify email') }}
                </a>
            @endif
        </nav>

        <div class="sidebar-foot">
            <div class="sidebar-util">
                <x-language-switcher />
                <x-theme-toggle />
            </div>
            <div class="user-chip">
                <div class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</div>
                <div>
                    <div class="name">{{ Auth::user()->name }}</div>
                    <div class="email">{{ Auth::user()->email }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a1 1 0 01-1-1V4a1 1 0 011-1h4M15 17l5-5-5-5M20 12H9" /></svg>
                    {{ __('Log Out') }}
                </button>
            </form>
        </div>
    </div>
</aside>
