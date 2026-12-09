<header class="site-header">
    <nav class="book-nav" aria-label="Main navigation">
        <a class="nav-logo" href="{{ url('/') }}">
            <img
                src="{{ asset('images/logo.png') }}"
                alt="The Next Page home"
                width="96"
                height="96"
            >
        </a>

        <form class="nav-search" action="{{ url('/books') }}" method="GET" role="search">
            <input
                type="search"
                name="q"
                aria-label="Search books by title or author"
                placeholder="Search by title or author"
            >
            <button type="submit" aria-label="Search books">
                <i class="bi bi-search" aria-hidden="true"></i>
            </button>
        </form>

        <a class="nav-help" href="{{ url('/how-it-works') }}">
            How it works
        </a>

        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="nav-login" type="submit">Log out</button>
            </form>
        @else
            <a
                class="nav-login"
                href="{{ route('login') }}"
                data-account-open="login"
                aria-haspopup="dialog"
            >
                Log in / Register
            </a>
        @endauth
    </nav>
</header>