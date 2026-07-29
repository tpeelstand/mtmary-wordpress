/**
 * Testimonial Block Controller
 * 
 * Features:
 * - Auto-rotates testimonials every 10 seconds
 * - Pause on hover
 * - Next/Previous button navigation, each with its own slide direction
 * - Indicator dot navigation
 * - Keyboard support (arrow keys)
 * - Accessible ARIA attributes
 */

class TestimonialBlock {
    constructor(blockElement) {
        this.block = blockElement;
        this.slidesContainer = blockElement.querySelector('.testimonial-slides');
        this.slides = blockElement.querySelectorAll('.testimonial-slide');
        this.prevBtn = blockElement.querySelector('.testimonial-nav-prev');
        this.nextBtn = blockElement.querySelector('.testimonial-nav-next');
        this.indicators = blockElement.querySelectorAll('.indicator');

        this.currentIndex = 0;
        this.slideCount = this.slides.length;
        this.autoplayInterval = null;
        this.autoplayDelay = 10000; // 10 seconds
        this.isPaused = false;
        this.isAnimating = false;

        // Touch/swipe tracking
        this.touchStartX = 0;
        this.touchStartY = 0;
        this.touchDeltaX = 0;
        this.isSwiping = false;
        this.swipeThreshold = 50; // minimum px to count as an intentional swipe

        // Make sure exactly one slide starts active (in case markup
        // didn't already mark one) so the container has a height.
        if (!this.block.querySelector('.testimonial-slide.active') && this.slides[0]) {
            this.slides[0].classList.add('active');
        }

        this.init();
    }

    init() {
        // Only initialize if we have multiple slides
        if (this.slideCount <= 1) {
            return;
        }

        // Event listeners
        this.prevBtn?.addEventListener('click', () => this.prevSlide());
        this.nextBtn?.addEventListener('click', () => this.nextSlide());

        // Indicator navigation
        this.indicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => this.goToSlide(index));
        });

        // Keyboard navigation
        this.block.addEventListener('keydown', (e) => this.handleKeyboard(e));

        // Pause on hover
        this.slidesContainer?.addEventListener('mouseenter', () => this.pauseAutoplay());
        this.slidesContainer?.addEventListener('mouseleave', () => this.resumeAutoplay());

        // Touch / swipe support
        this.slidesContainer?.addEventListener('touchstart', (e) => this.handleTouchStart(e), { passive: true });
        this.slidesContainer?.addEventListener('touchmove', (e) => this.handleTouchMove(e), { passive: false });
        this.slidesContainer?.addEventListener('touchend', () => this.handleTouchEnd());

        // Start autoplay
        this.startAutoplay();
    }

    /**
     * Go to a specific slide (e.g. from an indicator dot).
     * Direction is inferred from whether the target is "ahead of"
     * or "behind" the current slide.
     */
    goToSlide(index) {
        index = index % this.slideCount;
        if (index === this.currentIndex) {
            return;
        }
        const direction = index > this.currentIndex ? 'next' : 'prev';
        this.transitionTo(index, direction);
        this.resetAutoplay();
    }

    /**
     * Next slide — new slide enters from the right
     */
    nextSlide() {
        const newIndex = (this.currentIndex + 1) % this.slideCount;
        this.transitionTo(newIndex, 'next');
        this.resetAutoplay();
    }

    /**
     * Previous slide — new slide enters from the left
     */
    prevSlide() {
        const newIndex = (this.currentIndex - 1 + this.slideCount) % this.slideCount;
        this.transitionTo(newIndex, 'prev');
        this.resetAutoplay();
    }

    /**
     * Animate from the current slide to newIndex.
     * direction: 'next' => incoming slide slides in from the right,
     *            outgoing slide exits to the left.
     *            'prev' => incoming slide slides in from the left,
     *            outgoing slide exits to the right.
     */
    transitionTo(newIndex, direction) {
        if (newIndex === this.currentIndex) {
            return;
        }

        // If a previous transition never cleaned itself up (e.g. its
        // transitionend event got swallowed), snap it to completion
        // now instead of letting clicks keep getting ignored.
        if (this.isAnimating) {
            this.finishPendingTransition();
        }
        this.isAnimating = true;

        const oldIndex = this.currentIndex;
        const oldSlide = this.slides[oldIndex];
        const newSlide = this.slides[newIndex];

        const enterClass = direction === 'next' ? 'entering-from-right' : 'entering-from-left';
        const exitClass = direction === 'next' ? 'exit-to-left' : 'exit-to-right';

        // --- Step 1: place the new slide off-screen with transitions off ---
        newSlide.style.transition = 'none';
        newSlide.classList.add('active', enterClass);
        newSlide.setAttribute('aria-hidden', 'false');

        // --- Step 2: mark the old slide as exiting, pinned at its current spot ---
        oldSlide.style.transition = 'none';
        oldSlide.classList.remove('active');
        oldSlide.classList.add('exiting');
        oldSlide.setAttribute('aria-hidden', 'true');

        // Force a reflow so the browser registers the "before" positions
        // before we remove the transition:none overrides.
        void newSlide.offsetWidth;

        // --- Step 3: re-enable transitions and animate both slides ---
        requestAnimationFrame(() => {
            newSlide.style.transition = '';
            oldSlide.style.transition = '';
            newSlide.classList.remove(enterClass); // animates to translateX(0)
            oldSlide.classList.add(exitClass);      // animates off-screen
        });

        // Remember what's mid-transition so we can force-finish it later
        // if needed (see finishPendingTransition above).
        this.pendingOldSlide = oldSlide;
        this.pendingExitClass = exitClass;

        // --- Step 4: clean up once the transition finishes ---
        const cleanup = () => {
            newSlide.removeEventListener('transitionend', cleanup);
            clearTimeout(this.cleanupTimer);
            oldSlide.classList.remove('exiting', exitClass);
            this.isAnimating = false;
            this.pendingOldSlide = null;
        };
        newSlide.addEventListener('transitionend', cleanup, { once: true });

        // Safety net: if transitionend never fires for any reason
        // (theme CSS conflicts, browser quirks, etc.), force cleanup
        // anyway so the carousel can never get permanently stuck.
        clearTimeout(this.cleanupTimer);
        this.cleanupTimer = setTimeout(cleanup, 900);

        this.currentIndex = newIndex;
        this.updateIndicators();
    }

    /**
     * Force any in-progress transition to its end state immediately.
     */
    finishPendingTransition() {
        clearTimeout(this.cleanupTimer);
        if (this.pendingOldSlide) {
            this.pendingOldSlide.classList.remove('exiting', this.pendingExitClass);
            this.pendingOldSlide = null;
        }
        this.isAnimating = false;
    }

    /**
     * Update active state on indicator dots
     */
    updateIndicators() {
        this.indicators.forEach((indicator, index) => {
            if (index === this.currentIndex) {
                indicator.classList.add('active');
                indicator.setAttribute('aria-current', 'true');
            } else {
                indicator.classList.remove('active');
                indicator.setAttribute('aria-current', 'false');
            }
        });
    }

    /**
     * Keyboard navigation (arrow keys)
     */
    handleKeyboard(e) {
        if (e.key === 'ArrowLeft') {
            e.preventDefault();
            this.prevSlide();
        } else if (e.key === 'ArrowRight') {
            e.preventDefault();
            this.nextSlide();
        }
    }

    /**
     * Touch start — record the starting point and pause autoplay
     * for the duration of the gesture (same idea as hover-pause).
     */
    handleTouchStart(e) {
        const touch = e.touches[0];
        this.touchStartX = touch.clientX;
        this.touchStartY = touch.clientY;
        this.touchDeltaX = 0;
        this.isSwiping = true;
        this.pauseAutoplay();
    }

    /**
     * Touch move — track horizontal distance. Only swallow the
     * scroll gesture (preventDefault) once it's clearly a horizontal
     * swipe, so vertical page scrolling still works normally.
     */
    handleTouchMove(e) {
        if (!this.isSwiping) {
            return;
        }
        const touch = e.touches[0];
        const deltaX = touch.clientX - this.touchStartX;
        const deltaY = touch.clientY - this.touchStartY;
        this.touchDeltaX = deltaX;

        if (Math.abs(deltaX) > Math.abs(deltaY)) {
            e.preventDefault();
        }
    }

    /**
     * Touch end — decide whether the gesture was a real swipe and,
     * if so, advance in the matching direction. Swiping left reveals
     * the next slide (content moves left → enters from the right).
     * Swiping right goes to the previous slide.
     */
    handleTouchEnd() {
        if (!this.isSwiping) {
            return;
        }
        this.isSwiping = false;

        if (Math.abs(this.touchDeltaX) >= this.swipeThreshold) {
            if (this.touchDeltaX < 0) {
                this.nextSlide();
            } else {
                this.prevSlide();
            }
        } else {
            // Not a real swipe — just resume the autoplay we paused.
            this.resumeAutoplay();
        }

        this.touchDeltaX = 0;
    }

    /**
     * Start autoplay
     */
    startAutoplay() {
        if (this.isPaused) {
            return;
        }

        this.autoplayInterval = setInterval(() => {
            this.nextSlide();
        }, this.autoplayDelay);
    }

    /**
     * Pause autoplay
     */
    pauseAutoplay() {
        this.isPaused = true;
        if (this.autoplayInterval) {
            clearInterval(this.autoplayInterval);
            this.autoplayInterval = null;
        }
    }

    /**
     * Resume autoplay
     */
    resumeAutoplay() {
        this.isPaused = false;
        this.startAutoplay();
    }

    /**
     * Reset autoplay timer (restarts the countdown)
     */
    resetAutoplay() {
        this.pauseAutoplay();
        this.resumeAutoplay();
    }

    /**
     * Destroy instance
     */
    destroy() {
        if (this.autoplayInterval) {
            clearInterval(this.autoplayInterval);
        }
        this.prevBtn?.removeEventListener('click', () => this.prevSlide());
        this.nextBtn?.removeEventListener('click', () => this.nextSlide());
        this.slidesContainer?.removeEventListener('mouseenter', () => this.pauseAutoplay());
        this.slidesContainer?.removeEventListener('mouseleave', () => this.resumeAutoplay());
    }
}

/**
 * Initialize all testimonial blocks on page load
 */
document.addEventListener('DOMContentLoaded', () => {
    const testimonialBlocks = document.querySelectorAll('.testimonial-block');
    
    testimonialBlocks.forEach((block) => {
        new TestimonialBlock(block);
    });
});

/**
 * Handle dynamic block loading (for block preview in editor)
 */
if (window.acf) {
    window.acf.addAction('render_block_preview/type=acf/testimonial-block', () => {
        const testimonialBlocks = document.querySelectorAll('.testimonial-block');
        testimonialBlocks.forEach((block) => {
            // Check if already initialized
            if (!block.dataset.initialized) {
                new TestimonialBlock(block);
                block.dataset.initialized = 'true';
            }
        });
    });
}