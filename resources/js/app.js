// Homepage hero slider
const hero = document.querySelector('.home-slider');

if (hero) {
    const slides = hero.querySelectorAll('.home-slide');
    const photos = hero.querySelectorAll('.home-slider__photo');
    const dots = hero.querySelectorAll('.slider-dot');
    let slideTimer;

    function showSlide(index) {
        clearTimeout(slideTimer);

        slides.forEach((slide, position) => {
            const isActive = position === index;

            slide.classList.toggle('is-active', isActive);
            slide.inert = !isActive;
            photos[position].classList.toggle('is-active', isActive);
            dots[position].setAttribute('aria-pressed', String(isActive));
        });

        slideTimer = setTimeout(() => {
            showSlide((index + 1) % slides.length);
        }, 2500);
    }

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => showSlide(index));
    });

    showSlide(0);
}

// Recently Listed carousel
const shelf = document.querySelector('.recent-books');

if (shelf) {
    const bookList = shelf.querySelector('.recent-books__list');
    const cards = Array.from(bookList.children);
    const previousButton = shelf.querySelector('[data-books-prev]');
    const nextButton = shelf.querySelector('[data-books-next]');
    const status = shelf.querySelector('.recent-books__status');
    const smallScreen = window.matchMedia('(max-width: 900px)');

    let firstIndex = 0;

    function visibleCount() {
        return smallScreen.matches ? 3 : 5;
    }

    function lastStartIndex() {
        return Math.max(0, cards.length - visibleCount());
    }

    function updateCarousel() {
        firstIndex = Math.min(firstIndex, lastStartIndex());
        const endIndex = Math.min(firstIndex + visibleCount(), cards.length);

        cards.forEach((card, index) => {
            card.hidden = index < firstIndex || index >= endIndex;
        });

        previousButton.disabled = firstIndex === 0;
        nextButton.disabled = firstIndex === lastStartIndex();
        bookList.scrollLeft = 0;

        if (cards.length > 0) {
            status.textContent =
                `Showing books ${firstIndex + 1} to ${endIndex} of ${cards.length}.`;
        }
    }

    nextButton.addEventListener('click', () => {
        firstIndex = Math.min(firstIndex + 3, lastStartIndex());
        updateCarousel();
    });

    previousButton.addEventListener('click', () => {
        firstIndex = Math.max(firstIndex - 3, 0);
        updateCarousel();
    });

    smallScreen.addEventListener('change', updateCarousel);
    updateCarousel();
}

// Login and registration popup
const accountDialog = document.querySelector('#account-dialog');

if (accountDialog) {
    const panels = accountDialog.querySelectorAll('[data-account-panel]');
    const closeButton = accountDialog.querySelector('.account-close');

    function openAccountForm(mode) {
        if (mode !== 'login' && mode !== 'register') return;

        panels.forEach(panel => {
            panel.hidden = panel.dataset.accountPanel !== mode;
        });

        accountDialog.setAttribute('aria-labelledby', `${mode}-heading`);

        if (!accountDialog.open) {
            accountDialog.showModal();
        }

        const activePanel = accountDialog.querySelector(
            `[data-account-panel="${mode}"]`
        );

        const card = activePanel.querySelector('.account-card');
        const firstField = card.querySelector('input:not([type="hidden"])');

        card.scrollTop = 0;
        firstField.focus({ preventScroll: true });
    }

    document.querySelectorAll('[data-account-open]').forEach(link => {
        link.addEventListener('click', event => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
                return;
            }

            event.preventDefault();
            openAccountForm(link.dataset.accountOpen);
        });
    });

    closeButton.addEventListener('click', () => {
        accountDialog.close();
    });

    accountDialog.addEventListener('click', event => {
        if (event.target !== accountDialog) return;

        const bounds = accountDialog.getBoundingClientRect();
        const clickedBackdrop =
            event.clientX < bounds.left ||
            event.clientX > bounds.right ||
            event.clientY < bounds.top ||
            event.clientY > bounds.bottom;

        if (clickedBackdrop) {
            accountDialog.close();
        }
    });

    // Reopen the submitted form after Laravel returns a validation error.
    openAccountForm(accountDialog.dataset.reopen);
}