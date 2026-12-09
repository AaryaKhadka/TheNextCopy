@php
    $mode = $registering ? 'register' : 'login';
    $otherMode = $registering ? 'login' : 'register';
    $showErrors = !$inDialog || old('account_form') === $mode;
@endphp

<div class="account-card">
    <h1 id="{{ $mode }}-heading">
        {{ $registering ? 'Create an account' : 'Welcome back' }}
    </h1>

    <p>
        {{ $registering
            ? 'Join The Next Page to buy and sell books.'
            : 'Log in to The Next Page.' }}
    </p>

    <form method="POST" action="{{ route($mode) }}">
        @csrf

        @if ($inDialog)
            <input type="hidden" name="account_form" value="{{ $mode }}">
        @endif

        @if ($registering)
            <label for="{{ $mode }}-name">Full name</label>
            <input
                id="{{ $mode }}-name"
                name="name"
                type="text"
                value="{{ $showErrors ? old('name') : '' }}"
                autocomplete="name"
                maxlength="255"
                required
            >
            @if ($showErrors)
                @error('name') <small role="alert">{{ $message }}</small> @enderror
            @endif
        @endif

        <label for="{{ $mode }}-email">Email address</label>
        <input
            id="{{ $mode }}-email"
            name="email"
            type="email"
            value="{{ $showErrors ? old('email') : '' }}"
            autocomplete="email"
            maxlength="255"
            required
        >
        @if ($showErrors)
            @error('email') <small role="alert">{{ $message }}</small> @enderror
        @endif

        <label for="{{ $mode }}-password">Password</label>
        <input
            id="{{ $mode }}-password"
            name="password"
            type="password"
            autocomplete="{{ $registering ? 'new-password' : 'current-password' }}"
            @if ($registering) minlength="8" aria-describedby="password-help" @endif
            required
        >

        @if ($registering)
            <span id="password-help">Use at least 8 characters.</span>
        @endif

        @if ($showErrors)
            @error('password') <small role="alert">{{ $message }}</small> @enderror
        @endif

        @if ($registering)
            <label for="{{ $mode }}-confirmation">Confirm password</label>
            <input
                id="{{ $mode }}-confirmation"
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
        {{ $registering ? 'Already have an account?' : 'New to The Next Page?' }}
        <a
            href="{{ route($otherMode) }}"
            @if ($inDialog) data-account-open="{{ $otherMode }}" @endif
        >
            {{ $registering ? 'Log in' : 'Create an account' }}
        </a>
    </p>
</div>