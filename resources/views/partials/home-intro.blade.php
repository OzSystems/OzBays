{{--
    The home page's opening animation, for the <head>. Plays once per tab: a refresh or coming back doesn't replay it.
    Without JavaScript, or for people who ask their device for less motion, the page shows straight away. If the script
    can't load or hasn't started within 4 seconds, the page is shown without it.
--}}
<style>
    .oz-intro-canvas { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 1029; pointer-events: none; }
    .oz-intro .navbar-brand img { opacity: 0; }
    .oz-intro #content-wrapper { pointer-events: none; }
    .oz-intro #content-wrapper::before, .oz-intro #content-wrapper > .container > *, .oz-intro .oz-footer { opacity: 0; }

    /* The logo flies over the navbar, and the page comes in from the top */
    .oz-intro-landing .oz-intro-canvas { z-index: 1031; }
    .oz-intro-landing #content-wrapper { pointer-events: auto; }
    .oz-intro-landing #content-wrapper::before { animation: oz-intro-in .65s .4s ease-out forwards; }
    .oz-intro-landing #content-wrapper > .container > *, .oz-intro-landing .oz-footer { animation: oz-intro-in .65s 1.2s ease-out forwards; }
    .oz-intro-landing #content-wrapper > .container > .alert-wrapper { animation-delay: .8s; }
    .oz-intro-landing #content-wrapper > .container > .oz-hero { animation-delay: .95s; }
    @keyframes oz-intro-in { from { opacity: 0; } to { opacity: 1; } }
</style>
<script>
    (function (root) {
        try {
            if (!window.requestAnimationFrame || matchMedia('(prefers-reduced-motion: reduce)').matches || sessionStorage.getItem('ozbays-intro')) return;
        } catch (e) { return; }
        root.classList.add('oz-intro');
        setTimeout(function () { if (!window.ozIntroStarted) root.classList.remove('oz-intro'); }, 4000);
    })(document.documentElement);
</script>
<script src="{{ asset('js/home-intro.js') }}?v={{ @filemtime(public_path('js/home-intro.js')) }}" defer onerror="document.documentElement.classList.remove('oz-intro')"></script>
