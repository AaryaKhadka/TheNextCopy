<x-layout>
    <section
        class="account-page"
        aria-labelledby="{{ $registering ? 'register' : 'login' }}-heading"
    >
        @include('auth.form', [
            'registering' => $registering,
            'inDialog' => false,
        ])
    </section>
</x-layout>