const viewport = document.querySelector('[data-section-viewport]');
const track = document.querySelector('[data-section-track]');
const sections = [...document.querySelectorAll('[data-landing-section]')];
const sectionLinks = [...document.querySelectorAll('a[href^="#"]')];
const revealTargets = document.querySelectorAll('[data-landing-reveal]');

if (viewport && track && sections.length > 0) {
    const root = document.documentElement;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const sectionMoods = ['ready', 'counting', 'thinking', 'happy', 'ready', 'saved'];
    const transitionDuration = 800;
    const transitionCooldown = 150;
    const wheelThreshold = 6;
    const wheelSilenceDuration = 120;
    let viewportHeight = window.innerHeight;
    let currentIndex = 0;
    let isAnimating = false;
    let transitionSettled = false;
    let outgoingSection = null;
    let transitionFallback = 0;
    let transitionCooldownTimer = 0;
    let wheelSilenceTimer = 0;
    let wheelIsSilent = true;
    let wheelGestureLocked = false;
    let touchGesture = null;

    // State and initial section selection.
    function indexForHash() {
        const hash = window.location.hash.slice(1);
        return sections.findIndex((section) => section.id === hash);
    }

    function updateNavigation() {
        sectionLinks.forEach((link) => {
            const isCurrent = link.hash === `#${sections[currentIndex].id}`;
            if (isCurrent) {
                link.setAttribute('aria-current', 'location');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    }

    function updateCatMood() {
        if (typeof window.setCatMood === 'function') {
            window.setCatMood(sectionMoods[currentIndex] || 'ready');
        }
    }

    function setSection(index) {
        sections.forEach((section, sectionIndex) => {
            section.classList.toggle('is-current', sectionIndex === index);
            section.classList.remove('is-entering', 'is-leaving');
        });
    }

    function setTrackPosition(animate) {
        track.style.transition = animate ? '' : 'none';
        track.style.transform = `translate3d(0, -${currentIndex * viewportHeight}px, 0)`;

        if (!animate) {
            requestAnimationFrame(() => track.style.removeProperty('transition'));
        }
    }

    function updateHash() {
        const nextUrl = `${window.location.pathname}${window.location.search}#${sections[currentIndex].id}`;
        window.history.pushState({ ...(window.history.state || {}), landingSection: sections[currentIndex].id }, '', nextUrl);
    }

    function resetReveal(section) {
        section.querySelectorAll('[data-landing-reveal]').forEach((target) => {
            target.classList.remove('is-visible');
        });
    }

    function revealSection(section) {
        const targets = [...section.querySelectorAll('[data-landing-reveal]')];
        if (targets.length === 0) {
            return;
        }

        if (reducedMotion.matches) {
            targets.forEach((target) => target.classList.add('is-visible'));
            return;
        }

        requestAnimationFrame(() => {
            targets.forEach((target) => target.classList.add('is-visible'));
        });
    }

    function settleTransition() {
        if (!isAnimating || transitionSettled) {
            return;
        }

        transitionSettled = true;
        window.clearTimeout(transitionFallback);
        outgoingSection?.classList.remove('is-leaving');
        const incomingSection = sections[currentIndex];
        incomingSection.classList.remove('is-entering');
        incomingSection.classList.add('is-current');
        revealSection(incomingSection);

        transitionCooldownTimer = window.setTimeout(() => {
            isAnimating = false;
            transitionSettled = false;
            outgoingSection = null;
            if (wheelIsSilent) {
                wheelGestureLocked = false;
            }
        }, transitionCooldown);
    }

    // goTo is the only section-changing path for gestures and navigation.
    function goTo(index, { updateHistory = true } = {}) {
        const nextIndex = Math.max(0, Math.min(sections.length - 1, index));
        if (nextIndex === currentIndex) {
            return;
        }

        // Interrupt any in-flight transition cleanly so rapid navigation and
        // browser history changes cannot leave the track between sections.
        if (isAnimating) {
            window.clearTimeout(transitionFallback);
            window.clearTimeout(transitionCooldownTimer);
            isAnimating = false;
            transitionSettled = false;
            outgoingSection?.classList.remove('is-leaving');
            sections.forEach((section) => section.classList.remove('is-entering', 'is-leaving'));
            sections[currentIndex].classList.add('is-current');
            outgoingSection = null;
        }

        outgoingSection = sections[currentIndex];
        const incomingSection = sections[nextIndex];
        isAnimating = true;
        transitionSettled = false;
        currentIndex = nextIndex;
        resetReveal(outgoingSection);
        resetReveal(incomingSection);
        outgoingSection.classList.remove('is-current', 'is-entering');
        outgoingSection.classList.add('is-leaving');
        incomingSection.classList.remove('is-leaving');
        incomingSection.classList.add('is-entering');
        updateNavigation();
        if (updateHistory) {
            updateHash();
        }
        updateCatMood();

        requestAnimationFrame(() => {
            incomingSection.classList.remove('is-entering');
            incomingSection.classList.add('is-current');
            // Reveal content as the track begins moving, so a slow or
            // interrupted transition never presents an empty section.
            revealSection(incomingSection);
            setTrackPosition(true);
        });

        transitionFallback = window.setTimeout(
            settleTransition,
            (reducedMotion.matches ? 180 : transitionDuration + 80)
        );
    }

    track.addEventListener('transitionend', (event) => {
        if (event.target === track && event.propertyName === 'transform') {
            settleTransition();
        }
    });

    // Wheel input is locked until the animation and trackpad silence window pass.
    function handleWheel(event) {
        const target = event.target;
        if (target instanceof Element && target.closest('input, textarea, select, [contenteditable="true"], [data-allow-scroll]')) {
            return;
        }

        if (event.cancelable) {
            event.preventDefault();
        }

        wheelIsSilent = false;
        window.clearTimeout(wheelSilenceTimer);
        wheelSilenceTimer = window.setTimeout(() => {
            wheelIsSilent = true;
            if (!isAnimating) {
                wheelGestureLocked = false;
            }
        }, wheelSilenceDuration);

        if (isAnimating) {
            wheelGestureLocked = true;
            return;
        }

        if (wheelGestureLocked || Math.abs(event.deltaY) < wheelThreshold) {
            return;
        }

        wheelGestureLocked = true;
        goTo(currentIndex + Math.sign(event.deltaY));
    }

    window.addEventListener('wheel', handleWheel, { passive: false });

    function isTouchPassThroughTarget(target) {
        return target instanceof Element
            && target.closest('input, textarea, select, [contenteditable="true"], [data-allow-scroll]') !== null;
    }

    // Touch input uses one predominantly vertical swipe per unlocked gesture.
    window.addEventListener('touchstart', (event) => {
        if (event.touches.length !== 1 || isTouchPassThroughTarget(event.target)) {
            touchGesture = null;
            return;
        }

        const touch = event.touches[0];
        const startTime = performance.now();
        touchGesture = {
            startX: touch.clientX,
            startY: touch.clientY,
            startTime,
            cancelled: false,
        };
    }, { passive: true });

    window.addEventListener('touchmove', (event) => {
        if (!touchGesture || touchGesture.cancelled || isTouchPassThroughTarget(event.target)) {
            return;
        }

        if (event.touches.length !== 1) {
            touchGesture.cancelled = true;
            return;
        }

        const touch = event.touches[0];
        if (event.cancelable) {
            event.preventDefault();
        }
    }, { passive: false });

    window.addEventListener('touchend', (event) => {
        if (!touchGesture || touchGesture.cancelled || event.changedTouches.length === 0) {
            touchGesture = null;
            return;
        }

        const touch = event.changedTouches[0];
        const deltaY = touchGesture.startY - touch.clientY;
        const deltaX = touch.clientX - touchGesture.startX;
        const elapsed = Math.max(1, performance.now() - touchGesture.startTime);
        const isVertical = Math.abs(deltaY) > Math.abs(deltaX) * 1.1;
        const passedDistance = Math.abs(deltaY) > 50;
        const passedVelocity = Math.abs(deltaY) > 24 && Math.abs(deltaY) / elapsed > 0.6;
        touchGesture = null;

        if (isVertical && (passedDistance || passedVelocity)) {
            goTo(currentIndex + Math.sign(deltaY));
        }
    }, { passive: true });

    window.addEventListener('touchcancel', () => {
        touchGesture = null;
    }, { passive: true });

    function isTypingTarget(target) {
        return target instanceof HTMLElement
            && (target.isContentEditable
                || target.matches('input, textarea, select, [data-allow-scroll]'));
    }

    // Keyboard navigation is ignored while users operate editable or scrollable controls.
    document.addEventListener('keydown', (event) => {
        if (event.defaultPrevented || event.altKey || event.ctrlKey || event.metaKey || isTypingTarget(event.target)) {
            return;
        }

        if (event.code === 'Space'
            && event.target instanceof Element
            && event.target.closest('button, a, [role="button"]')) {
            return;
        }

        let nextIndex;
        switch (event.key) {
            case 'ArrowDown':
            case 'PageDown':
                nextIndex = currentIndex + 1;
                break;
            case 'ArrowUp':
            case 'PageUp':
                nextIndex = currentIndex - 1;
                break;
            case ' ':
                nextIndex = currentIndex + (event.shiftKey ? -1 : 1);
                break;
            case 'Home':
                nextIndex = 0;
                break;
            case 'End':
                nextIndex = sections.length - 1;
                break;
            default:
                return;
        }

        event.preventDefault();
        goTo(nextIndex);
    });

    // Resize and visual viewport changes realign the current section without animation.
    function handleResize() {
        const visualViewport = window.visualViewport;
        viewportHeight = visualViewport?.height || window.innerHeight;
        root.style.setProperty('--landing-viewport-height', `${viewportHeight}px`);
        root.style.setProperty('--landing-viewport-top', `${visualViewport?.offsetTop || 0}px`);
        window.clearTimeout(transitionFallback);
        window.clearTimeout(transitionCooldownTimer);
        isAnimating = false;
        transitionSettled = false;
        outgoingSection = null;
        setSection(currentIndex);
        setTrackPosition(false);
        revealSection(sections[currentIndex]);
    }

    window.addEventListener('resize', handleResize, { passive: true });
    window.addEventListener('orientationchange', handleResize, { passive: true });
    window.visualViewport?.addEventListener('resize', handleResize, { passive: true });
    window.visualViewport?.addEventListener('scroll', handleResize, { passive: true });

    // Hash links, dot indicators, and other in-page navigation use the same controller.
    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const link = event.target.closest('a[href^="#"]');
        if (!link || link.hash.length < 2) {
            return;
        }

        const sectionIndex = sections.findIndex((section) => `#${section.id}` === link.hash);
        if (sectionIndex < 0) {
            return;
        }

        event.preventDefault();
        goTo(sectionIndex);
    });

    function syncSectionFromLocation() {
        const hashIndex = indexForHash();
        if (hashIndex >= 0) {
            goTo(hashIndex, { updateHistory: false });
        }
    }

    window.addEventListener('hashchange', syncSectionFromLocation);
    window.addEventListener('popstate', syncSectionFromLocation);

    currentIndex = Math.max(0, indexForHash());
    handleResize();
    updateNavigation();
    document.documentElement.classList.remove('no-js');
    if (revealTargets.length > 0) {
        document.body.classList.add('landing-effects-enabled');
    }
    revealSection(sections[currentIndex]);
    updateCatMood();

    if (reducedMotion.matches) {
        sections.forEach((section) => {
            section.querySelectorAll('[data-landing-reveal]').forEach((target) => {
                target.classList.add('is-visible');
            });
        });
    }
}
