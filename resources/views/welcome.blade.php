<x-layout>
    <section class="home-slider" aria-label="BookSwap Society highlights">

        {{-- Background images, in slide order --}}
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
            {{-- Slide 1: Browse books --}}
            <div class="home-slide is-active" id="browse-slide">
                <h1>Your next favorite book is on someone’s shelf.</h1>

                <p>Explore secondhand reads, from well-loved novels to books for your next hobby.</p>

                <a class="home-slide__button" href="{{ url('/books') }}">
                    Browse books
                </a>
            </div>

            {{-- Slide 2: List a book --}}
            <div class="home-slide" id="sell-slide" inert>
                <h1>Finished a book?<br>Pass it on.</h1>

                <p>Snap a cover photo, set your price, and give another reader a chance to enjoy it.</p>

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

    <script type="module">
        const slider = document.querySelector('.home-slider');
        const slides = slider.querySelectorAll('.home-slide');
        const photos = slider.querySelectorAll('.home-slider__photo');
        const dots = slider.querySelectorAll('.slider-dot');
        let timer;

        function showSlide(index) {
            clearTimeout(timer);

            slides.forEach((slide, i) => {
                const isActive = i === index;

                slide.classList.toggle('is-active', isActive);
                slide.inert = !isActive;
                photos[i].classList.toggle('is-active', isActive);
                dots[i].setAttribute('aria-pressed', String(isActive));
            });

            timer = setTimeout(() => {
                showSlide((index + 1) % slides.length);
            }, 2500);
        }

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => showSlide(index));
        });

        showSlide(0);
    </script>
</x-layout>