<footer class="site-footer">
    <div class="site-footer__main">
        <section aria-labelledby="footer-team-heading">
            <h2 id="footer-team-heading">A note from the team</h2>

            <p class="site-footer__note">
                We started The Next Page with a simple idea: a book you’ve
                finished could be the one another student is looking for.
                Thanks for giving your books a second home.
            </p>
        </section>

        <nav aria-labelledby="footer-help-heading">
            <h2 id="footer-help-heading">Help &amp; information</h2>

            <ul class="site-footer__links">
                <li><a href="{{ url('/how-it-works') }}">How it works</a></li>
                <li><a href="{{ url('/faq') }}">FAQ</a></li>
                <li><a href="{{ url('/privacy-policy') }}">Privacy policy</a></li>
            </ul>
        </nav>

        <section aria-labelledby="footer-contact-heading">
            <h2 id="footer-contact-heading">Contact us</h2>

            <a class="site-footer__email" href="mailto:thenextpage01@gmail.com">
                thenextpage01@gmail.com
            </a>
        </section>
    </div>

    <div class="site-footer__bottom">
        <small>&copy; {{ now()->year }} The Next Page</small>
    </div>
</footer>