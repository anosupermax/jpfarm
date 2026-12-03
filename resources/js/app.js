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

document.querySelectorAll('[data-hero-carousel]').forEach((heroCarousel) => {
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
});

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

const teamModal = document.querySelector('[data-team-modal]');

if (teamModal) {
    const photo = teamModal.querySelector('[data-team-photo]');
    const name = teamModal.querySelector('[data-team-name]');
    const position = teamModal.querySelector('[data-team-position]');
    const biography = teamModal.querySelector('[data-team-bio]');
    const contacts = teamModal.querySelector('[data-team-contacts]');

    const mailIcon = '<svg class="size-4 shrink-0 text-forest-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" /></svg>';
    const phoneIcon = '<svg class="size-4 shrink-0 text-forest-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" /></svg>';
    const linkClasses = 'flex items-center gap-3 rounded-xl border border-forest-900/10 bg-cream-50 px-4 py-3 text-sm font-medium text-forest-800 transition hover:border-sun-400';

    const contactRow = (href, icon, label) => {
        const anchor = document.createElement('a');
        anchor.href = href;
        anchor.className = linkClasses;
        anchor.innerHTML = icon;
        const text = document.createElement('span');
        text.className = 'break-all';
        text.textContent = label;
        anchor.appendChild(text);

        return anchor;
    };

    const openTeamModal = (member) => {
        photo.src = member.photo;
        photo.alt = member.name || 'JP-Ubuntu team member';
        name.textContent = member.name || 'JP-Ubuntu Integrated Farms Ltd';
        position.textContent = member.position || 'Team Member';
        position.classList.toggle('hidden', !member.position);
        biography.textContent = member.biography || 'Full profile coming soon.';

        contacts.replaceChildren();
        (member.emails || []).forEach((email) => {
            contacts.appendChild(contactRow(`mailto:${email}`, mailIcon, email));
        });
        (member.phones || []).forEach((phone) => {
            contacts.appendChild(contactRow(`tel:${phone}`, phoneIcon, phone));
        });
        contacts.classList.toggle('hidden', !contacts.children.length);

        teamModal.classList.remove('hidden');
        teamModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    };

    const closeTeamModal = () => {
        teamModal.classList.add('hidden');
        teamModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        photo.src = '';
    };

    document.querySelectorAll('[data-team-open]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            openTeamModal(JSON.parse(trigger.dataset.member || '{}'));
        });
    });

    teamModal.querySelectorAll('[data-team-close]').forEach((button) => {
        button.addEventListener('click', closeTeamModal);
    });

    teamModal.addEventListener('click', (event) => {
        if (event.target === teamModal) {
            closeTeamModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !teamModal.classList.contains('hidden')) {
            closeTeamModal();
        }
    });
}
