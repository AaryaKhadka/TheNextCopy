
<x-layout>

    <section class="all-categories">
        <div class="categories-container">

            <!-- Header -->
            <div class="categories-header">
                <span class="categories-subtitle">THE NEXT PAGE</span>
                <h1>Explore Categories</h1>
                <p>
                    Discover books from different genres and find
                    your next favorite read.
                </p>
            </div>

            <!-- Breadcrumb -->
            <div class="categories-breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <span>/</span>
                <span>Categories</span>
            </div>

            <!-- Categories Grid -->
            <div class="categories-grid">

                @php
                    $bookCategories = [
                        'Fiction',
                        'Non-Fiction',
                        'Science Fiction',
                        'Fantasy',
                        'Mystery & Thriller',
                        'Romance',
                        'Horror',
                        'Adventure',
                        'Biography & Autobiography',
                        'History',
                        'Science & Technology',
                        'Computer & IT',
                        'Business & Economics',
                        'Self-Help',
                        'Psychology',
                        'Philosophy',
                        'Education & Academics',
                        'Literature',
                        'Poetry',
                        'Comics & Graphic Novels',
                        'Children\'s Books',
                        'Young Adult',
                        'Religion & Spirituality',
                        'Travel',
                        'Health & Fitness',
                        'Art & Photography',
                        'Politics',
                        'Law',
                        'Cooking & Food',
                        'Personal Development'
                    ];

                    $categoryIcons = [
                        'bi-book',
                        'bi-journal-text',
                        'bi-rocket-takeoff',
                        'bi-stars',
                        'bi-search',
                        'bi-heart',
                        'bi-moon-stars',
                        'bi-compass',
                        'bi-person-badge',
                        'bi-clock-history',
                        'bi-cpu',
                        'bi-laptop',
                        'bi-briefcase',
                        'bi-lightbulb',
                        'bi-people',
                        'bi-chat-quote',
                        'bi-mortarboard',
                        'bi-journal-bookmark',
                        'bi-feather',
                        'bi-images',
                        'bi-balloon',
                        'bi-person-hearts',
                        'bi-flower1',
                        'bi-globe',
                        'bi-heart-pulse',
                        'bi-palette',
                        'bi-bank',
                        'bi-scale',
                        'bi-cup-hot',
                        'bi-graph-up-arrow'
                    ];
                @endphp

                @foreach ($bookCategories as $index => $category)
                    <a
                        href="{{ url('/books') . '?' . http_build_query(['category' => $category]) }}"
                        class="category-card"
                    >
                        <div class="category-card__icon">
                            <i class="bi {{ $categoryIcons[$index] }}"></i>
                        </div>

                        <div class="category-card__content">
                            <h3>{{ $category }}</h3>
                            <span>Explore Books</span>
                        </div>

                        <div class="category-card__arrow">
                            <i class="bi bi-arrow-up-right"></i>
                        </div>
                    </a>
                @endforeach

            </div>
        </div>
    </section>

</x-layout>
