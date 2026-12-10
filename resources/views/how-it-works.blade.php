<x-layout>
    <section class="hiw-hero">
        <h1>How The Next Page Works</h1>
        <p>
            Give the books you’ve finished a second home, and find your next
            read from another student.
        </p>
    </section>

    <section class="hiw-steps" aria-labelledby="hiw-buy-heading">
        <h2 id="hiw-buy-heading" class="hiw-group-title">Buy a book</h2>

        <ol class="hiw-list">
            <li class="hiw-card">
                <span class="hiw-number" aria-hidden="true">1</span>
                <i class="bi bi-person-plus hiw-icon" aria-hidden="true"></i>
                <h3>Log in or sign up</h3>
                <p>
                    Create a free account or log in to your existing one so you
                    can place orders.
                </p>
            </li>

            <li class="hiw-card">
                <span class="hiw-number" aria-hidden="true">2</span>
                <i class="bi bi-search hiw-icon" aria-hidden="true"></i>
                <h3>Browse</h3>
                <p>
                    Search by title or author and look through the books other
                    students have listed.
                </p>
            </li>

            <li class="hiw-card">
                <span class="hiw-number" aria-hidden="true">3</span>
                <i class="bi bi-bag-check hiw-icon" aria-hidden="true"></i>
                <h3>Place order</h3>
                <p>
                    Choose the book you want and place your order to complete
                    the purchase.
                </p>
            </li>
        </ol>
    </section>

    <section class="hiw-steps" aria-labelledby="hiw-sell-heading">
        <h2 id="hiw-sell-heading" class="hiw-group-title">Sell a book</h2>

        <ol class="hiw-list">
            <li class="hiw-card">
                <span class="hiw-number" aria-hidden="true">1</span>
                <i class="bi bi-person-plus hiw-icon" aria-hidden="true"></i>
                <h3>Log in or register</h3>
                <p>
                    Log in, or register for free, to start selling the books
                    you’ve finished.
                </p>
            </li>

            <li class="hiw-card">
                <span class="hiw-number" aria-hidden="true">2</span>
                <i class="bi bi-journal-plus hiw-icon" aria-hidden="true"></i>
                <h3>List a book</h3>
                <p>
                    Add the title, author, condition and your price so other
                    students can find your book.
                </p>
            </li>

            <li class="hiw-card">
                <span class="hiw-number" aria-hidden="true">3</span>
                <i class="bi bi-cash-coin hiw-icon" aria-hidden="true"></i>
                <h3>Receive payment</h3>
                <p>
                    When your book sells, you get paid the sale price minus our
                    <strong>10% platform fee</strong>.
                </p>
                <p class="hiw-fee">
                    Example: a book sold for 500 pays you 450.
                </p>
            </li>
        </ol>
    </section>

    <section class="hiw-more-wrap">
        <p class="hiw-more">
            More questions? Visit the <a href="{{ url('/faq') }}">FAQ</a>.
        </p>
    </section>
</x-layout>