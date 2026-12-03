const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const header = document.querySelector('[data-site-header]');

const updateHeader = () => {
    if (!header) {
        return;
    }

    header.classList.toggle('is-scrolled', window.scrollY > 8);
};

updateHeader();
window.addEventListener('scroll', updateHeader, { passive: true });

const navToggle = document.querySelector('[data-mobile-nav-toggle]');
const mobileNav = document.querySelector('[data-mobile-nav]');
const openIcon = document.querySelector('[data-mobile-nav-open-icon]');
const closeIcon = document.querySelector('[data-mobile-nav-close-icon]');

const closeMobileNav = () => {
    if (!navToggle || !mobileNav) {
        return;
    }

    mobileNav.classList.remove('is-open');
    navToggle.setAttribute('aria-expanded', 'false');
    openIcon?.classList.remove('hidden');
    closeIcon?.classList.add('hidden');
};

navToggle?.addEventListener('click', () => {
    if (!mobileNav) {
        return;
    }

    const isOpen = mobileNav.classList.toggle('is-open');
    navToggle.setAttribute('aria-expanded', String(isOpen));
    openIcon?.classList.toggle('hidden', isOpen);
    closeIcon?.classList.toggle('hidden', !isOpen);
});

mobileNav?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', closeMobileNav);
});

const revealElements = document.querySelectorAll('.reveal');

if (prefersReducedMotion || !('IntersectionObserver' in window)) {
    revealElements.forEach((element) => element.classList.add('is-visible'));
} else {
    const revealObserver = new IntersectionObserver(
        (entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -40px' },
    );

    revealElements.forEach((element) => revealObserver.observe(element));
}

const counters = document.querySelectorAll('[data-counter]');

const setCounterValue = (element, value) => {
    element.textContent = `${value}${element.dataset.suffix ?? ''}`;
};

const animateCounter = (element) => {
    const target = Number(element.dataset.counter);
    const duration = 1400;
    const start = performance.now();

    const step = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        setCounterValue(element, Math.round(target * eased));

        if (progress < 1) {
            window.requestAnimationFrame(step);
        }
    };

    window.requestAnimationFrame(step);
};

if (counters.length) {
    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        counters.forEach((counter) => setCounterValue(counter, Number(counter.dataset.counter)));
    } else {
        const counterObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                });
            },
            { threshold: 0.4 },
        );

        counters.forEach((counter) => counterObserver.observe(counter));
    }
}

const heroCarousel = document.querySelector('[data-hero-carousel]');

if (heroCarousel) {
    const track = heroCarousel.querySelector('[data-hero-carousel-track]');
    const slides = Array.from(heroCarousel.querySelectorAll('[data-hero-carousel-slide]'));
    const dots = Array.from(heroCarousel.querySelectorAll('[data-hero-carousel-dot]'));
    const prevButton = heroCarousel.querySelector('[data-hero-carousel-prev]');
    const nextButton = heroCarousel.querySelector('[data-hero-carousel-next]');
    const interval = 5000;
    let currentIndex = 0;
    let timer = null;
    let touchStartX = 0;

    const showSlide = (index) => {
        if (!track || !slides.length) {
            return;
        }

        currentIndex = (index + slides.length) % slides.length;
        track.style.transform = `translateX(-${currentIndex * 100}%)`;

        dots.forEach((dot, dotIndex) => {
            const active = dotIndex === currentIndex;
            dot.classList.toggle('is-active', active);

            if (active) {
                dot.setAttribute('aria-current', 'true');
            } else {
                dot.removeAttribute('aria-current');
            }
        });
    };

    const stopCarousel = () => {
        if (timer) {
            window.clearInterval(timer);
            timer = null;
        }
    };

    const startCarousel = () => {
        stopCarousel();

        if (!prefersReducedMotion) {
            timer = window.setInterval(() => showSlide(currentIndex + 1), interval);
        }
    };

    const restartCarousel = () => {
        showSlide(currentIndex);
        startCarousel();
    };

    prevButton?.addEventListener('click', () => {
        showSlide(currentIndex - 1);
        startCarousel();
    });

    nextButton?.addEventListener('click', () => {
        showSlide(currentIndex + 1);
        startCarousel();
    });

    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            showSlide(Number(dot.dataset.heroCarouselDot));
            startCarousel();
        });
    });

    heroCarousel.addEventListener('mouseenter', stopCarousel);
    heroCarousel.addEventListener('mouseleave', restartCarousel);
    heroCarousel.addEventListener('focusin', stopCarousel);
    heroCarousel.addEventListener('focusout', restartCarousel);

    heroCarousel.addEventListener(
        'touchstart',
        (event) => {
            touchStartX = event.touches[0].clientX;
            stopCarousel();
        },
        { passive: true },
    );

    heroCarousel.addEventListener(
        'touchend',
        (event) => {
            const delta = event.changedTouches[0].clientX - touchStartX;

            if (Math.abs(delta) > 40) {
                showSlide(currentIndex + (delta < 0 ? 1 : -1));
            }

            startCarousel();
        },
        { passive: true },
    );

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            stopCarousel();
        } else {
            startCarousel();
        }
    });

    showSlide(0);
    startCarousel();
}

const galleryRoot = document.querySelector('[data-gallery-root]');
const lightbox = document.querySelector('[data-lightbox]');

if (galleryRoot && lightbox) {
    const filterButtons = document.querySelectorAll('[data-gallery-filter]');
    const filterCount = document.querySelector('[data-gallery-count]');
    const items = Array.from(galleryRoot.querySelectorAll('[data-gallery-item]'));
    const image = lightbox.querySelector('[data-lightbox-image]');
    const caption = lightbox.querySelector('[data-lightbox-caption]');
    const indexLabel = lightbox.querySelector('[data-lightbox-index]');
    const totalLabel = lightbox.querySelector('[data-lightbox-total]');
    const closeButton = lightbox.querySelector('[data-lightbox-close]');
    const prevButton = lightbox.querySelector('[data-lightbox-prev]');
    const nextButton = lightbox.querySelector('[data-lightbox-next]');
    let visibleItems = [];
    let currentIndex = 0;

    const updateCount = () => {
        if (filterCount) {
            filterCount.textContent = String(items.filter((item) => !item.classList.contains('is-hidden')).length);
        }
    };

    const showSlide = (index) => {
        if (!visibleItems.length) {
            return;
        }

        currentIndex = (index + visibleItems.length) % visibleItems.length;
        const item = visibleItems[currentIndex];

        image.src = item.dataset.src;
        image.alt = item.dataset.alt ?? '';
        caption.textContent = item.dataset.caption ?? '';
        indexLabel.textContent = String(currentIndex + 1);
        totalLabel.textContent = String(visibleItems.length);
    };

    const openLightbox = (item) => {
        visibleItems = items.filter((entry) => !entry.classList.contains('is-hidden'));
        currentIndex = visibleItems.indexOf(item);

        if (currentIndex < 0) {
            return;
        }

        showSlide(currentIndex);
        lightbox.classList.add('is-open');
        lightbox.setAttribute('aria-hidden', 'false');
        document.body.classList.add('overflow-hidden');
        closeButton?.focus();
    };

    const closeLightbox = () => {
        lightbox.classList.remove('is-open');
        lightbox.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('overflow-hidden');
    };

    items.forEach((item) => {
        item.addEventListener('click', () => openLightbox(item));
    });

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const filter = button.dataset.galleryFilter;

            filterButtons.forEach((entry) => {
                const active = entry === button;
                entry.classList.toggle('is-active', active);
                entry.setAttribute('aria-pressed', String(active));
            });

            items.forEach((item) => {
                const shouldShow = filter === 'all' || item.dataset.category === filter;
                item.classList.toggle('is-hidden', !shouldShow);
            });

            updateCount();
        });
    });

    closeButton?.addEventListener('click', closeLightbox);
    prevButton?.addEventListener('click', () => showSlide(currentIndex - 1));
    nextButton?.addEventListener('click', () => showSlide(currentIndex + 1));

    lightbox.addEventListener('click', (event) => {
        if (event.target === lightbox) {
            closeLightbox();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (!lightbox.classList.contains('is-open')) {
            return;
        }

        if (event.key === 'Escape') {
            closeLightbox();
        }

        if (event.key === 'ArrowLeft') {
            showSlide(currentIndex - 1);
        }

        if (event.key === 'ArrowRight') {
            showSlide(currentIndex + 1);
        }
    });

    updateCount();
}

const contactForm = document.querySelector('[data-contact-form]');

contactForm?.addEventListener('submit', () => {
    if (!contactForm.checkValidity()) {
        return;
    }

    const submitButton = contactForm.querySelector('button[type="submit"]');
    const label = submitButton?.querySelector('[data-submit-label]');

    if (submitButton) {
        submitButton.disabled = true;
        submitButton.classList.add('opacity-70');
    }

    if (label) {
        label.textContent = 'Sending';
    }
});
