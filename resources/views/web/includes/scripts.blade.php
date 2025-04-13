<!-- Bootstrap Script File -->
<script src="{{ env('APP_URL') . asset('web_files/assets') }}/Bootstrap/js/bootstrap.min.js"></script>
<!-- FontAwesome Script File -->
<script src="{{ env('APP_URL') . asset('web_files/assets') }}/FontAwesome/js/all.min.js"></script>
<!-- Script File -->
<script src="{{ env('APP_URL') . asset('web_files/assets') }}/js/app.js"></script>
<script>
    const counters = document.querySelectorAll('.counter');

    const runCounter = (counter) => {
        const target = +counter.getAttribute('data-target');
        const speed = 200;
        const increment = target / speed;

        const updateCount = () => {
            const count = +counter.innerText;

            if (count < target) {
                counter.innerText = Math.ceil(count + increment);
                setTimeout(updateCount, 10);
            } else {
                counter.innerText = target;
            }
        };

        updateCount();
    };

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                runCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.6
    });

    counters.forEach(counter => {
        observer.observe(counter);
    });
</script>
<!-- Swiper JS -->
<script src="{{ env('APP_URL') . asset('web_files/assets') }}/Swiper/swiper-bundle.min.js"></script>
<script>
    var swiper = new Swiper(".swiper-container", {
        slidesPerView: 3,
        spaceBetween: 20,
        slidesPerGroup: 3,
        loop: false,
        grabCursor: true,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
            dynamicBullets: true,
        },

        breakpoints: {
            0: {
                slidesPerView: 1,
            },
            520: {
                slidesPerView: 2,
            },
            768: {
                slidesPerView: 2,
            },
            1000: {
                slidesPerView: 3,
            },
        },
    });
</script>
<!-- WOW JS -->
<script src="{{ env('APP_URL') . asset('web_files/assets') }}/Wow/js/wow.min.js"></script>
<script>
    wow = new WOW({
        boxClass: "wow", // default
        animateClass: "animated", // default
        offset: 0, // default
        mobile: true, // default
        live: true, // default
    });
    wow.init();
</script>
@stack('script')
</body>

</html>
