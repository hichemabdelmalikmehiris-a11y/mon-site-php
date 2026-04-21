(function () {
    const venueSelect = document.getElementById('venue_id');
    const packSelect = document.getElementById('pack_id');
    const serviceCheckboxes = document.querySelectorAll('.service-checkbox');
    const venuePriceDisplay = document.getElementById('venue_price_display');
    const servicesPriceDisplay = document.getElementById('services_price_display');
    const totalPriceDisplay = document.getElementById('total_price_display');

    function formatAmount(value) {
        return Number(value).toFixed(2);
    }

    function calculateTotal() {
        if (!venueSelect || !packSelect) return;

        const selectedVenue = venueSelect.options[venueSelect.selectedIndex];
        const selectedPack = packSelect.options[packSelect.selectedIndex];
        const venueBasePrice = parseFloat(selectedVenue?.dataset?.price || 0);
        const packMultiplier = parseFloat(selectedPack?.dataset?.multiplier || 1);
        const packName = selectedPack?.dataset?.name || '';

        const venuePrice = venueBasePrice * packMultiplier;
        let servicesTotal = 0;

        serviceCheckboxes.forEach((checkbox) => {
            if (checkbox.checked) {
                const classicPrice = parseFloat(checkbox.dataset.classic || 0);
                const vipPrice = parseFloat(checkbox.dataset.vip || 0);
                servicesTotal += packName === 'VIP' ? vipPrice : classicPrice;
            }
        });

        const total = venuePrice + servicesTotal;

        if (venuePriceDisplay) venuePriceDisplay.textContent = formatAmount(venuePrice);
        if (servicesPriceDisplay) servicesPriceDisplay.textContent = formatAmount(servicesTotal);
        if (totalPriceDisplay) totalPriceDisplay.textContent = formatAmount(total);
    }

    if (venueSelect) venueSelect.addEventListener('change', calculateTotal);
    if (packSelect) packSelect.addEventListener('change', calculateTotal);
    serviceCheckboxes.forEach((checkbox) => checkbox.addEventListener('change', calculateTotal));
    calculateTotal();

    const animatedBlocks = document.querySelectorAll('.fade-in-up');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show');
                }
            });
        }, { threshold: 0.15 });

        animatedBlocks.forEach((block) => observer.observe(block));
    } else {
        animatedBlocks.forEach((block) => block.classList.add('show'));
    }

    const lightboxImages = document.querySelectorAll('[data-lightbox-image]');
    let lightbox = document.getElementById('lightboxModal');

    if (!lightbox) {
        lightbox = document.createElement('div');
        lightbox.id = 'lightboxModal';
        lightbox.className = 'lightbox-modal';
        lightbox.innerHTML = `
            <div class="lightbox-content">
                <button class="lightbox-close" type="button" aria-label="Fermer">&times;</button>
                <img src="" alt="Preview">
            </div>
        `;
        document.body.appendChild(lightbox);
    }

    const lightboxImg = lightbox.querySelector('img');
    const lightboxClose = lightbox.querySelector('.lightbox-close');

    lightboxImages.forEach((img) => {
        img.addEventListener('click', function () {
            lightboxImg.src = this.getAttribute('data-lightbox-image');
            lightbox.classList.add('show');
        });
    });

    function closeLightbox() {
        lightbox.classList.remove('show');
        setTimeout(() => {
            lightboxImg.src = '';
        }, 150);
    }

    if (lightboxClose) {
        lightboxClose.addEventListener('click', closeLightbox);
    }

    lightbox.addEventListener('click', function (e) {
        if (e.target === lightbox) {
            closeLightbox();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && lightbox.classList.contains('show')) {
            closeLightbox();
        }
    });

    document.querySelectorAll('.gallery-nav').forEach((btn) => {
        btn.addEventListener('click', function () {
            const targetId = this.getAttribute('data-gallery-target');
            const container = document.getElementById(targetId);
            if (!container) return;
            const amount = this.classList.contains('next') ? 340 : -340;
            container.scrollBy({ left: amount, behavior: 'smooth' });
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        const slider = document.getElementById('eventsSlider');
        const track = document.getElementById('eventsTrack');

        if (!slider || !track) return;

        let originalSlides = Array.from(track.querySelectorAll('.event-slide'));
        if (!originalSlides.length) return;

        function getVisibleCount() {
            if (window.innerWidth <= 767) return 1;
            if (window.innerWidth <= 991) return 2;
            return 3;
        }

        let visibleCount = getVisibleCount();

        if (originalSlides.length <= visibleCount) {
            track.style.transform = 'translateX(0)';
            track.style.transition = 'none';
            track.style.justifyContent = 'center';
            return;
        }

        const firstClones = [];
        const lastClones = [];

        for (let i = 0; i < visibleCount; i++) {
            firstClones.push(originalSlides[i].cloneNode(true));
            lastClones.push(originalSlides[originalSlides.length - visibleCount + i].cloneNode(true));
        }

        lastClones.forEach(clone => {
            clone.classList.add('clone-slide');
            track.insertBefore(clone, track.firstChild);
        });

        firstClones.forEach(clone => {
            clone.classList.add('clone-slide');
            track.appendChild(clone);
        });

        let slides = Array.from(track.querySelectorAll('.event-slide'));
        let currentIndex = visibleCount;
        let autoSlide;

        function getGap() {
            const styles = window.getComputedStyle(track);
            return parseInt(styles.gap || 20, 10);
        }

        function getSlideWidth() {
            return slides[0].offsetWidth + getGap();
        }

        function moveToIndex(index, animate = true) {
            track.style.transition = animate ? 'transform 0.7s ease' : 'none';
            track.style.transform = `translateX(-${index * getSlideWidth()}px)`;
        }

        moveToIndex(currentIndex, false);

        function nextSlide() {
            currentIndex++;
            moveToIndex(currentIndex, true);
        }

        function startAutoSlide() {
            stopAutoSlide();
            autoSlide = setInterval(nextSlide, 2500);
        }

        function stopAutoSlide() {
            if (autoSlide) {
                clearInterval(autoSlide);
                autoSlide = null;
            }
        }

        track.addEventListener('transitionend', function () {
            const totalOriginal = originalSlides.length;

            if (currentIndex >= totalOriginal + visibleCount) {
                currentIndex = visibleCount;
                moveToIndex(currentIndex, false);
            }

            if (currentIndex < visibleCount) {
                currentIndex = totalOriginal + visibleCount - 1;
                moveToIndex(currentIndex, false);
            }
        });

        slider.addEventListener('mouseenter', stopAutoSlide);
        slider.addEventListener('mouseleave', startAutoSlide);

        window.addEventListener('resize', function () {
            location.reload();
        });

        startAutoSlide();
    });
})();