<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>The Next Page</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&display=swap"
    >
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    @vite('resources/css/app.css')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-header />

    <main>
        {{ $slot }}
    </main>

    <x-footer />
    @guest
    @unless (request()->routeIs('login', 'register'))
        <dialog
            id="account-dialog"
            class="account-dialog"
            aria-labelledby="login-heading"
            data-reopen="{{ $errors->any() ? old('account_form') : '' }}"
        >
            <button
                type="button"
                class="account-close"
                aria-label="Close account window"
            >
                &times;
            </button>

            <div data-account-panel="login">
                @include('auth.form', [
                    'registering' => false,
                    'inDialog' => true,
                ])
            </div>

            <div data-account-panel="register" hidden>
                @include('auth.form', [
                    'registering' => true,
                    'inDialog' => true,
                ])
            </div>
        </dialog>
    @endunless
@endguest
</body>
</html>