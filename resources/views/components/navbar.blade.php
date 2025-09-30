<nav class="navbar">
  <div class="nav-container">
    {{-- Logo --}}
    <div class="logo">
      <a href="{{ route('home') }}">
        <img src="/assets/img/logo.png" alt="Logo">
      </a>
    </div>

    {{-- Menu Links --}}
    <ul class="nav-links">
      <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
      <li><a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Canyoning List</a></li>
      <li><a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.*') ? 'active' : '' }}">Blog</a></li>
      <li><a href="{{ route('trekking.index') }}" class="{{ request()->routeIs('trekking.*') ? 'active' : '' }}">Tracking</a></li>
      <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
    </ul>

    {{-- Actions --}}
    <div class="actions">
      <div class="translate-dropdown">
        <button class="flag-btn">
          <img src="/assets/img/flag.png" alt="English">
        </button>
        <div class="dropdown-menu">
          <a href="?lang=en"><img src="/assets/img/flag.png" alt=""> English</a>
          <a href="?lang=id"><img src="/assets/img/flag-id.png" alt=""> Indonesia</a>
        </div>
      </div>
      <a href="#booking" class="btn-nav">Book Now</a>
    </div>

    {{-- Mobile toggle --}}
    <button class="menu-toggle" id="menu-toggle">☰</button>
  </div>

  {{-- Mobile Menu --}}
  <div class="mobile-menu" id="mobile-menu">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
    <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Canyoning List</a>
    <a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.*') ? 'active' : '' }}">Blog</a>
    <a href="{{ route('trekking.index') }}" class="{{ request()->routeIs('trekking.*') ? 'active' : '' }}">Tracking</a>
    <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
    <div class="actions-mobile">
      <div class="translate-flags-mobile">
        <a href="?lang=en"><img src="/assets/img/flag.png" alt="English"></a>
        <a href="?lang=id"><img src="/assets/img/flag-id.png" alt="Indonesia"></a>
      </div>
      <a href="#booking" class="btn-mobile">Book Now</a>
    </div>
  </div>
</nav>
