<aside class="app-sidebar desktop-response" id="sidebar">
    <div class="main-sidebar-header p-0 lh-0 lpb-0">
        <a href="/dashboard" class="header-logo">
            <img src="/assets/images/logo.png" alt="logo" class="desktop-logo" style="width: 190px; height: auto;">
            <img src="/assets/images/tcc.png" alt="logo" class="toggle-logo" style="width: 100px; height: auto;">
        </a>
    </div>
    <div class="main-sidebar shadow-none" id="sidebar-scroll">
        <nav class="main-menu-container nav nav-pills flex-col sub-open">
            <div class="slide-left" id="slide-left">
                <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
                    <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path>
                </svg>
            </div>
            <ul class="main-menu">
                

                @php
                    $user = Auth::user();
                    $role = strtolower($user->role ?? 'guest'); // make sure `role` column exists
                @endphp

                @if ($role === 'registrar')
                    @include('components.menu.registrar')
                @elseif ($role === 'faculty')
                    @include('components.menu.faculty')
                @elseif ($role === 'student')
                    @include('components.menu.student')
                @else
                    {{-- fallback (for testing only) --}}
                    @include('components.menu.student')
                @endif
            </ul>
            <div class="slide-right" id="slide-right">
                <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
                    <path d="m10.707 17.707 5.707-5.707-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path>
                </svg>
            </div>
        </nav>
    </div>
</aside>
