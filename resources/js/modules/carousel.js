/**
 * Swipeable onboarding slides (scroll-snap) with dot indicators.
 * Without JavaScript the slides still scroll; the dots just do not update.
 */
export function initCarousels(doc = document) {
    doc.querySelectorAll('[data-carousel]').forEach((root) => {
        const track = root.querySelector('[data-carousel-track]');
        const slides = [...root.querySelectorAll('[data-carousel-slide]')];
        const dots = [...root.querySelectorAll('[data-carousel-dot]')];

        if (!track || slides.length === 0) {
            return;
        }

        const setCurrent = (index) => {
            dots.forEach((dot, i) => {
                if (i === index) {
                    dot.setAttribute('aria-current', 'true');
                } else {
                    dot.removeAttribute('aria-current');
                }
            });
        };

        const currentIndex = () =>
            Math.round(track.scrollLeft / Math.max(track.clientWidth, 1));

        track.addEventListener('scroll', () => setCurrent(currentIndex()), {
            passive: true,
        });

        dots.forEach((dot, i) => {
            dot.addEventListener('click', () => {
                track.scrollTo({
                    left: i * track.clientWidth,
                    behavior: 'smooth',
                });
                setCurrent(i);
            });
        });

        track.addEventListener('keydown', (event) => {
            const step = { ArrowRight: 1, ArrowLeft: -1 }[event.key];

            if (step) {
                event.preventDefault();
                const next = Math.min(
                    Math.max(currentIndex() + step, 0),
                    slides.length - 1,
                );
                track.scrollTo({
                    left: next * track.clientWidth,
                    behavior: 'smooth',
                });
                setCurrent(next);
            }
        });
    });
}
