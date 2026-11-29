  <header class="border-b border-ink/10 bg-cream">
      <div class="max-w-7xl mx-auto flex items-center justify-between px-6 lg:px-10 py-4">
            <img src="{{ asset('images/PontiPin.png') }}" alt="PontiPin Logo" class="h-10 w-auto object-contain md:h-12">

          <nav class="hidden md:flex items-center gap-8 text-[15px] text-ink/70">
              <a href="{{ route('home.index') }}"
                  class="{{ request()->routeIs('home', 'home.*') ? 'text-ink font-medium' : 'hover:text-ink transition-colors' }}"
                  @if (request()->routeIs('home', 'home.*')) aria-current="page" @endif>
                  Home
              </a>
              <a href="{{ route('explore-cafe.index') }}"
                  class="{{ request()->routeIs('explore-cafe.*') ? 'text-ink font-medium' : 'hover:text-ink transition-colors' }}"
                  @if (request()->routeIs('explore-cafe.*')) aria-current="page" @endif>
                  Explore Cafes
              </a>
          </nav>

          @auth
              <details class="group relative">
                  <summary class="flex cursor-pointer list-none items-center gap-3 rounded-full focus:outline-none focus-visible:ring-2 focus-visible:ring-terracotta focus-visible:ring-offset-2">
                      <span class="flex h-8 w-8 items-center justify-center rounded-full bg-terracotta text-sm font-semibold uppercase text-white">
                          {{ substr(auth()->user()->name, 0, 1) }}
                      </span>
                      <span class="hidden text-sm font-medium text-ink/80 sm:inline">{{ auth()->user()->name }}</span>
                      <svg class="size-4 text-ink/60 transition-transform group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                          <path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                      </svg>
                  </summary>
                  <div class="absolute right-0 z-50 mt-2 w-48 rounded-xl border border-ink/10 bg-white p-2 shadow-lg">
                      <a href="{{ route('admin.access') }}" class="block rounded-lg px-3 py-2 text-sm text-ink/80 transition-colors hover:bg-cream hover:text-terracotta">
                          Admin
                      </a>
                      <form method="POST" action="{{ route('logout') }}">
                          @csrf
                          <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-sm text-ink/80 transition-colors hover:bg-cream hover:text-terracotta">
                              Sign out
                          </button>
                      </form>
                  </div>
              </details>
          @else
              <div class="flex items-center gap-3">
                  <a href="{{ route('login') }}" class="text-sm font-medium text-ink/80 hover:text-terracotta transition-colors">
                      Sign in
                  </a>
                  <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center justify-center rounded-full bg-terracotta px-4 py-1.5 text-xs font-semibold text-white hover:bg-terracotta/90 transition-colors">
                      Sign up
                  </a>
              </div>
          @endauth
      </div>
  </header> 