<x-layout>
    <section class="account-page" aria-labelledby="account-heading">
        <div class="account-card">
            <h1 id="account-heading">
                {{ $registering ? 'Create an account' : 'Welcome back' }}
            </h1>

            <p>
                {{ $registering
                    ? 'Join The Next Page to buy and sell books.'
                    : 'Log in to The Next Page.' }}
            </p>

            <form method="POST"
                  action="{{ route($registering ? 'register' : 'login') }}">
                @csrf

                @if ($registering)
                    <label for="name">Full name</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        autocomplete="name"
                        maxlength="255"
                        required
                    >
                    @error('name')
                        <small role="alert">{{ $message }}</small>
                    @enderror
                @endif

                <label for="email">Email address</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    maxlength="255"
                    required
                >
                @error('email')
                    <small role="alert">{{ $message }}</small>
                @enderror

                <label for="password">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="{{ $registering ? 'new-password' : 'current-password' }}"
                    @if ($registering) minlength="8" aria-describedby="password-help" @endif
                    required
                >

                @if ($registering)
                    <span id="password-help">Use at least 8 characters.</span>
                @endif

                @error('password')
                    <small role="alert">{{ $message }}</small>
                @enderror

                @if ($registering)
                    <label for="password_confirmation">Confirm password</label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        required
                    >
                @endif

                <button type="submit">
                    {{ $registering ? 'Create account' : 'Log in' }}
                </button>
            </form>

            <p class="account-switch">
                @if ($registering)
                    Already have an account?
                    <a href="{{ route('login') }}">Log in</a>
                @else
                    New to The Next Page?
                    <a href="{{ route('register') }}">Create an account</a>
                @endif
            </p>
        </div>
    </section>
</x-layout>