<header class="site-header" id="site-header">
  <div class="wrap header-inner">
    <a class="brand" href="#/home" data-nav="home">
      <svg width="50" height="50" viewBox="0 0 64 64" aria-hidden="true" focusable="false">
    <!-- navy disc -->
    <circle cx="32" cy="32" r="31" fill="#16324F"/>

    <!-- two interlocking rings -->
    <circle cx="25.6" cy="26" r="9.4" fill="none" stroke="#C9A227" stroke-width="2.3"/>
    <circle cx="38.4" cy="26" r="9.4" fill="none" stroke="#A8C0A0" stroke-width="2.3"/>

    <!-- heart lock at the crossing point -->
    <path d="M32 38
             C32 38 27 35 27 31.6
             C27 29.7 28.4 28.3 30.1 28.3
             C31.2 28.3 32 29 32 29
             C32 29 32.8 28.3 33.9 28.3
             C35.6 28.3 37 29.7 37 31.6
             C37 35 32 38 32 38 Z"
          fill="#FBF7EF" stroke="#16324F" stroke-width="0.9" stroke-linejoin="round"/>

    <!-- TTC signature -->
    <text x="32.9" y="51.5"
          text-anchor="middle"
          font-family="Lora, Georgia, 'Times New Roman', serif"
          font-size="9"
          font-weight="600"
          letter-spacing="1.6"
          fill="#FBF7EF">TTC</text>
  </svg>
      <span>
        The Companion Circle
        <small>Companionship in Coventry</small>
      </span>
    </a>

    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" id="nav-toggle">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
        <path d="M4 7h16M4 12h16M4 17h16"/>
      </svg>
      Menu
    </button>

    <nav class="main-nav" id="primary-nav" aria-label="Main navigation">
      <ul>
        <li><a href="{{ route('home') }}" data-nav="home"
           @class(['nav-link', 'is-active' => request()->routeIs('home')])
           @if(request()->routeIs('home')) aria-current="page" @endif>
           Home</a>
        </li>
        <li><a href="{{ route('about') }}" data-nav="about"
          @class(['nav-link', 'is-active' => request()->routeIs('about*')])
          @if(request()->routeIs('about*')) aria-current="page" @endif>
          About</a>
        </li>
        <li><a href="{{ route('services') }}" data-nav="services"
          @class(['nav-link', 'is-active' => request()->routeIs('services*')])
          @if(request()->routeIs('services*')) aria-current="page" @endif>
          Services</a>
        </li>
        <li><a href="{{ route('activities') }}" data-nav="activities"
          @class(['nav-link', 'is-active' => request()->routeIs('activities*')])
          @if(request()->routeIs('activities*')) aria-current="page" @endif>
          Activities</a>
        </li>
        <li><a href="{{ route('contact') }}" data-nav="contact"
          @class(['nav-link', 'is-active' => request()->routeIs('contact*')])
          @if(request()->routeIs('contact*')) aria-current="page" @endif>
          Contact</a>
        </li>
      </ul>
    </nav>

    <div class="header-actions">
      <a class="phone-link" href="tel:+442476000000">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M6.5 3h3l1.5 4.5-2 1.5a12 12 0 0 0 6 6l1.5-2L21 14.5v3a2.5 2.5 0 0 1-2.7 2.5A17.5 17.5 0 0 1 3.5 5.7 2.5 2.5 0 0 1 6.5 3z"/>
        </svg>
        <span class="label">024 7600 0000</span>
        <span class="sr-only">Call The Companion Circle</span>
      </a>
      <a class="btn btn-primary btn-sm" href="/contact">Request Companionship</a>
    </div>
  </div>
</header>