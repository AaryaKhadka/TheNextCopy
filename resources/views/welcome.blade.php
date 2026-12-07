<x-layout>
    {{-- Homepage hero --}}
    <section class="home-slider" aria-label="BookSwap Society highlights">
        <div class="home-slider__photos" aria-hidden="true">
            <img
                class="home-slider__photo is-active"
                src="{{ asset('images/slider.jpeg') }}"
                alt=""
            >
            <img
                class="home-slider__photo"
                src="{{ asset('images/slider.jpeg') }}"
                alt=""
            >
        </div>

        <div class="home-slider__captions">
            <div class="home-slide is-active" id="browse-slide">
                <h1>Your next favorite book is on someone’s shelf.</h1>

                <p>
                    Explore secondhand reads, from well-loved novels to
                    books for your next hobby.
                </p>

                <a class="home-slide__button" href="{{ url('/books') }}">
                    Browse books
                </a>
            </div>

            <div class="home-slide" id="sell-slide" inert>
                <h1>Finished a book?<br>Pass it on.</h1>

                <p>
                    Snap a cover photo, set your price, and give another
                    reader a chance to enjoy it.
                </p>

                <a class="home-slide__button" href="{{ url('/books/create') }}">
                    List a book
                </a>
            </div>
        </div>

        <div class="slider-dots" role="group" aria-label="Choose a slide">
            <button
                type="button"
                class="slider-dot"
                aria-label="Show Browse books"
                aria-controls="browse-slide"
                aria-pressed="true"
            ></button>

            <button
                type="button"
                class="slider-dot"
                aria-label="Show List a book"
                aria-controls="sell-slide"
                aria-pressed="false"
            ></button>
        </div>
    </section>

    {{-- Sample data for the landing page --}}
    @php
        $recentBooks = [
            ['Database System Concepts', 'Abraham Silberschatz', 750],
            ['Computer Networking', 'James Kurose', 650],
            ['Operating System Concepts', 'Abraham Silberschatz', 800],
            ['Clean Code', 'Robert C. Martin', 550],
            ['Introduction to Algorithms', 'Thomas H. Cormen', 950],
            ['The Psychology of Money', 'Morgan Housel', 400],
            ['Atomic Habits', 'James Clear', 450],
            ['The Design of Everyday Things', 'Don Norman', 500],
            ['Computer Networks', 'Andrew S. Tanenbaum', 700],
            ['The Pragmatic Programmer', 'Andrew Hunt', 600],
            ['Deep Work', 'Cal Newport', 420],
            ['Digital Design', 'M. Morris Mano', 650],
            ['The Alchemist', 'Paulo Coelho', 300],
            ['A Brief History of Time', 'Stephen Hawking', 480],
            ['The Lean Startup', 'Eric Ries', 520],
        ];

        $coverThemes = ['forest', 'clay', 'blue', 'plum', 'olive'];

        $bookCategories = [
            'Computer Science', 'Engineering', 'Mathematics', 'Physics', 'Chemistry', 'Biology',
            'Business', 'Management', 'Accounting', 'Economics', 'Law', 'Medicine',
            'Psychology', 'Education', 'History', 'Literature', 'Fiction', 'Self-Help',
        ];
    @endphp

    {{-- Recently Listed --}}
    <section class="recent-books" aria-labelledby="recent-books-heading">
        <h2 id="recent-books-heading">Recently Listed</h2>

        <div class="recent-books__carousel">
            <button
                type="button"
                class="recent-books__arrow"
                data-books-prev
                aria-label="Previous three books"
                aria-controls="recent-book-list"
                disabled
            >
                <span aria-hidden="true">&#8249;</span>
            </button>

            <ul id="recent-book-list" class="recent-books__list">
                @foreach ($recentBooks as [$title, $author, $price])
                    <li class="recent-books__card">
                        <div
                            class="recent-books__cover"
                            data-theme="{{ $coverThemes[$loop->index % count($coverThemes)] }}"
                            aria-hidden="true"
                        >
                            {{ $title }}
                        </div>

                        <div class="recent-books__info">
                            <h3>{{ $title }}</h3>
                            <p>{{ $author }}</p>
                            <strong>Rs. {{ number_format($price) }}</strong>
                        </div>
                    </li>
                @endforeach
            </ul>

            <button
                type="button"
                class="recent-books__arrow"
                data-books-next
                aria-label="Next three books"
                aria-controls="recent-book-list"
            >
                <span aria-hidden="true">&#8250;</span>
            </button>
        </div>

        <span class="recent-books__status" role="status"></span>
    </section>

    {{-- Browse by Categories --}}
    <section class="book-categories" aria-labelledby="categories-heading">
        <h2 id="categories-heading">Browse by Categories</h2>

        <ul class="book-categories__grid">
            @foreach ($bookCategories as $category)
                <li>
                    <a
                        class="book-categories__link"
                        href="{{ url('/books') . '?' . http_build_query(['category' => $category]) }}"
                    >
                        {{ $category }}
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="book-categories__footer">
            <a class="book-categories__all" href="{{ url('/categories') }}">
                List all categories <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </section>
</x-layout>