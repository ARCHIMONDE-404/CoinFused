const mascot = document.querySelector('.cat-mascot');

if (mascot) {
    const shell = mascot.closest('.cat-mascot-shell');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const moods = ['ready', 'happy', 'counting', 'thinking', 'saved', 'overspent', 'sleepy'];
    const cards = document.querySelectorAll('[data-cat-card]');
    const targets = document.querySelectorAll('[data-cat-target]');
    let currentMood = 'ready';
    let activeTarget = null;
    let activeCard = null;
    let blinkTimer;
    let blinkEndTimer;
    let inactivityTimer;
    let cardMoodTimer;
    let overspentTimer;
    let meowTimer;
    let touchHoverTimer;
    let reactionSequence = 0;
    let trackingFrame = null;
    let pointerPoint = null;
    let touchPointerIsDown = false;
    let touchReturnAt = 0;
    let wakePending = false;
    let scrollNudge = 0;
    let lastScrollY = window.scrollY;
    let scrollNudgeTimer = null;
    const trackingStates = new Map();
    const statesByShell = new WeakMap();
    const touchDevice = navigator.maxTouchPoints > 0
        || window.matchMedia('(pointer: coarse)').matches;

    const clamp = (value, min, max) => Math.min(max, Math.max(min, value));
    const lerp = (current, target, amount) => current + (target - current) * amount;

    const visibilityObserver = 'IntersectionObserver' in window
        ? new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                const state = statesByShell.get(entry.target);
                if (!state) {
                    return;
                }

                state.isVisible = entry.isIntersecting;
                updateMascotAnimationState(state);
            });
        }, { threshold: 0.1 })
        : null;

    const boundsObserver = 'ResizeObserver' in window
        ? new ResizeObserver((entries) => {
            entries.forEach((entry) => {
                const state = trackingStates.get(entry.target);
                if (state) {
                    cacheBounds(state);
                }
            });
        })
        : null;

    function cacheBounds(state) {
        const bounds = state.mascot.getBoundingClientRect();
        state.bounds = {
            left: bounds.left,
            top: bounds.top,
            width: bounds.width,
            height: bounds.height,
        };
    }

    function ensureTrackingFrame() {
        const hasVisibleMascot = [...trackingStates.values()].some((state) => state.isVisible);
        if (!document.hidden && hasVisibleMascot && trackingFrame === null) {
            trackingFrame = window.requestAnimationFrame(animateTracking);
        }
    }

    function clearAmbientGlance(state) {
        window.clearTimeout(state.ambientTimer);
        state.ambientTimer = null;
        state.ambientTarget = null;
    }

    function canUseAmbientGlance(state) {
        if (
            !touchDevice
            || document.hidden
            || !state.isVisible
            || reducedMotion.matches
            || state.mascot.dataset.catMood === 'sleepy'
        ) {
            return false;
        }

        if (pointerPoint?.type === 'mouse' || pointerPoint?.type === 'pen') {
            return false;
        }

        return !touchPointerIsDown && performance.now() >= touchReturnAt;
    }

    function scheduleAmbientGlance(state) {
        if (!canUseAmbientGlance(state) || state.ambientTimer !== null) {
            return;
        }

        state.ambientTimer = window.setTimeout(() => {
            state.ambientTimer = null;
            if (!canUseAmbientGlance(state)) {
                return;
            }

            const glances = [
                { x: -0.5, y: 0.05 },
                { x: 0.5, y: 0.05 },
                { x: 0.1, y: -0.55 },
                { x: 0.1, y: 0.55 },
            ];
            state.ambientTarget = glances[Math.floor(Math.random() * glances.length)];
            ensureTrackingFrame();
            scheduleAmbientGlance(state);
        }, 2000 + Math.random() * 2000);
    }

    function registerMascot(targetMascot) {
        if (trackingStates.has(targetMascot)) {
            return trackingStates.get(targetMascot);
        }

        const targetShell = targetMascot.closest('.cat-mascot-shell');
        const state = {
            mascot: targetMascot,
            shell: targetShell,
            isVisible: visibilityObserver === null,
            bounds: null,
            focusPoint: null,
            ambientTarget: null,
            ambientTimer: null,
            stretchTimer: null,
            values: {
                pupilX: 0,
                pupilY: 0,
                headX: 0,
                headY: 0,
                headTilt: 0,
                earX: 0,
                earY: 0,
                whiskerX: 0,
                whiskerY: 0,
                bodyX: 0,
                bodyY: 0,
                pawX: 0,
                pawY: 0,
                tailX: 0,
                tailY: 0,
                eyeScale: 1,
                pupilCross: 0,
            },
        };

        trackingStates.set(targetMascot, state);
        if (targetShell) {
            statesByShell.set(targetShell, state);
            visibilityObserver?.observe(targetShell);
        }
        boundsObserver?.observe(targetMascot);
        cacheBounds(state);
        updateMascotAnimationState(state);

        return state;
    }

    function getGazeTarget(state, now) {
        let point = state.focusPoint ?? pointerPoint;
        if (point?.type === 'touch' && !touchPointerIsDown && now >= touchReturnAt) {
            point = null;
        }

        if (point && state.bounds) {
            const horizontalDistance = point.x - (state.bounds.left + state.bounds.width / 2);
            const verticalDistance = point.y - (state.bounds.top + state.bounds.height / 2);
            const nearDistance = Math.hypot(horizontalDistance, verticalDistance);

            return {
                x: clamp(horizontalDistance / (state.bounds.width * 1.5), -1, 1),
                y: clamp(verticalDistance / (state.bounds.height * 1.5), -1, 1),
                closeness: point === pointerPoint && point.type !== 'focus'
                    ? clamp(1 - nearDistance / (state.bounds.width * 0.6), 0, 1)
                    : 0,
            };
        }

        return state.ambientTarget
            ? { ...state.ambientTarget, closeness: 0 }
            : { x: 0, y: 0, closeness: 0 };
    }

    function animateTracking() {
        trackingFrame = null;
        if (document.hidden) {
            return;
        }

        const now = performance.now();
        if (wakePending) {
            trackingStates.forEach((state) => {
                if (state.mascot.dataset.catMood === 'sleepy') {
                    wakeCat(state.mascot);
                }
            });
            wakePending = false;
        }

        trackingStates.forEach((state) => {
            if (!state.isVisible) {
                return;
            }

            const isSleepy = state.mascot.dataset.catMood === 'sleepy';
            const isReducedMotion = reducedMotion.matches;
            const gaze = isSleepy ? { x: 0, y: 0, closeness: 0 } : getGazeTarget(state, now);
            const values = state.values;
            const headAmount = isReducedMotion ? 0.2 : 0.15;
            const layerAmount = isReducedMotion ? 0.2 : 0.1;
            const pupilScale = isReducedMotion ? 1.1 : 2.6;
            const next = {
                pupilX: gaze.x * pupilScale,
                pupilY: gaze.y * pupilScale,
                headX: isReducedMotion || isSleepy ? 0 : gaze.x * 3,
                headY: isReducedMotion ? 0 : (isSleepy ? 4 : gaze.y * 2.2 + scrollNudge * 1.4),
                headTilt: isReducedMotion ? 0 : (isSleepy ? 2 : gaze.x * 9 + scrollNudge * 2),
                earX: isReducedMotion || isSleepy ? 0 : gaze.x * 0.7,
                earY: isReducedMotion || isSleepy ? 0 : gaze.y * 0.5,
                whiskerX: isReducedMotion || isSleepy ? 0 : gaze.x * 0.45,
                whiskerY: isReducedMotion || isSleepy ? 0 : gaze.y * 0.35,
                bodyX: isReducedMotion || isSleepy ? 0 : gaze.x * 0.65,
                bodyY: isReducedMotion || isSleepy ? 0 : gaze.y * 0.45,
                pawX: isReducedMotion || isSleepy ? 0 : gaze.x * 0.35,
                pawY: isReducedMotion || isSleepy ? 0 : gaze.y * 0.25,
                tailX: isReducedMotion || isSleepy ? 0 : gaze.x * 0.5,
                tailY: isReducedMotion || isSleepy ? 0 : gaze.y * 0.3,
                eyeScale: 1 + gaze.closeness * 0.035,
                pupilCross: gaze.closeness * 0.8,
            };

            values.pupilX = lerp(values.pupilX, next.pupilX, isReducedMotion ? 0.2 : 0.22);
            values.pupilY = lerp(values.pupilY, next.pupilY, isReducedMotion ? 0.2 : 0.22);
            values.headX = lerp(values.headX, next.headX, isSleepy ? 0.06 : headAmount);
            values.headY = lerp(values.headY, next.headY, isSleepy ? 0.06 : headAmount);
            values.headTilt = lerp(values.headTilt, next.headTilt, isSleepy ? 0.06 : headAmount);
            values.earX = lerp(values.earX, next.earX, layerAmount);
            values.earY = lerp(values.earY, next.earY, layerAmount);
            values.whiskerX = lerp(values.whiskerX, next.whiskerX, layerAmount);
            values.whiskerY = lerp(values.whiskerY, next.whiskerY, layerAmount);
            values.bodyX = lerp(values.bodyX, next.bodyX, layerAmount);
            values.bodyY = lerp(values.bodyY, next.bodyY, layerAmount);
            values.pawX = lerp(values.pawX, next.pawX, layerAmount);
            values.pawY = lerp(values.pawY, next.pawY, layerAmount);
            values.tailX = lerp(values.tailX, next.tailX, layerAmount);
            values.tailY = lerp(values.tailY, next.tailY, layerAmount);
            values.eyeScale = lerp(values.eyeScale, next.eyeScale, 0.18);
            values.pupilCross = lerp(values.pupilCross, next.pupilCross, 0.18);

            const style = state.mascot.style;
            style.setProperty('--cat-pupil-x', `${values.pupilX.toFixed(2)}px`);
            style.setProperty('--cat-pupil-y', `${values.pupilY.toFixed(2)}px`);
            style.setProperty('--cat-head-x', `${values.headX.toFixed(2)}px`);
            style.setProperty('--cat-head-y', `${values.headY.toFixed(2)}px`);
            style.setProperty('--cat-head-tilt', `${values.headTilt.toFixed(2)}deg`);
            style.setProperty('--cat-ear-x', `${values.earX.toFixed(2)}px`);
            style.setProperty('--cat-ear-y', `${values.earY.toFixed(2)}px`);
            style.setProperty('--cat-whisker-x', `${values.whiskerX.toFixed(2)}px`);
            style.setProperty('--cat-whisker-y', `${values.whiskerY.toFixed(2)}px`);
            style.setProperty('--cat-body-x', `${values.bodyX.toFixed(2)}px`);
            style.setProperty('--cat-body-y', `${values.bodyY.toFixed(2)}px`);
            style.setProperty('--cat-paw-x', `${values.pawX.toFixed(2)}px`);
            style.setProperty('--cat-paw-y', `${values.pawY.toFixed(2)}px`);
            style.setProperty('--cat-tail-x', `${values.tailX.toFixed(2)}px`);
            style.setProperty('--cat-tail-y', `${values.tailY.toFixed(2)}px`);
            style.setProperty('--cat-eye-scale', values.eyeScale.toFixed(3));
            style.setProperty('--cat-pupil-cross', `${values.pupilCross.toFixed(2)}px`);
        });

        ensureTrackingFrame();
    }

    function lookAtElement(element) {
        const state = trackingStates.get(mascot);
        const bounds = element.getBoundingClientRect();
        if (state) {
            state.focusPoint = {
                x: bounds.left + bounds.width / 2,
                y: bounds.top + bounds.height / 2,
                type: 'focus',
            };
            ensureTrackingFrame();
        }
    }

    function scheduleBlink() {
        const state = trackingStates.get(mascot);
        if (
            document.hidden
            || reducedMotion.matches
            || currentMood === 'sleepy'
            || !state?.isVisible
            || blinkTimer
        ) {
            return;
        }

        blinkTimer = window.setTimeout(() => {
            blinkTimer = null;

            if (document.hidden || currentMood === 'sleepy') {
                return;
            }

            mascot.classList.add('cat-mascot--blink');
            blinkEndTimer = window.setTimeout(() => {
                blinkEndTimer = null;
                mascot.classList.remove('cat-mascot--blink');
                scheduleBlink();
            }, 130);
        }, 3000 + Math.random() * 2000);
    }

    function stopBlinking() {
        window.clearTimeout(blinkTimer);
        window.clearTimeout(blinkEndTimer);
        blinkTimer = null;
        blinkEndTimer = null;
        mascot.classList.remove('cat-mascot--blink');
    }

    function updateMascotAnimationState(state) {
        const shouldPause = document.hidden || !state.isVisible;
        state.mascot.classList.toggle('cat-mascot--paused', shouldPause);

        if (state.mascot === mascot) {
            if (shouldPause) {
                stopBlinking();
            } else {
                scheduleBlink();
            }
        }

        if (shouldPause) {
            clearAmbientGlance(state);
        } else {
            scheduleAmbientGlance(state);
            ensureTrackingFrame();
        }
    }

    function setCatMood(name, targetMascot = mascot) {
        if (!moods.includes(name)) {
            throw new RangeError(`Unknown cat mood: ${name}`);
        }

        if (!(targetMascot instanceof SVGElement)) {
            throw new TypeError('The cat mood target must be an SVG mascot.');
        }

        const state = registerMascot(targetMascot);
        const wasSleepy = targetMascot === mascot
            ? currentMood === 'sleepy'
            : targetMascot.dataset.catMood === 'sleepy';

        if (targetMascot === mascot) {
            currentMood = name;
        }

        targetMascot.dataset.catMood = name;
        targetMascot.setAttribute('aria-label', `Coinfused cat mascot, currently ${name}`);

        moods.forEach((mood) => targetMascot.classList.remove(`cat-mascot--mood-${mood}`));
        targetMascot.classList.add(`cat-mascot--mood-${name}`);
        targetMascot.classList.remove(
            'cat-mascot--sparkle-eyes',
            'cat-mascot--reaction-heart',
            'cat-mascot--reaction-sparkles',
            'cat-mascot--reaction-wink',
            'cat-mascot--happy'
        );

        if (targetMascot !== mascot) {
            if (name === 'sleepy') {
                clearAmbientGlance(state);
            } else {
                scheduleAmbientGlance(state);
            }
            return;
        }

        if (name === 'sleepy') {
            stopBlinking();
            clearAmbientGlance(state);
        } else if (wasSleepy) {
            scheduleBlink();
        }
        if (name !== 'sleepy') {
            scheduleAmbientGlance(state);
        }
    }

    window.setCatMood = setCatMood;
    setCatMood('ready');

    function clearCardTimers() {
        window.clearTimeout(cardMoodTimer);
        window.clearTimeout(overspentTimer);
        cardMoodTimer = null;
        overspentTimer = null;
    }

    function endTarget(element) {
        if (activeTarget !== element) {
            return;
        }

        activeTarget = null;
        const state = trackingStates.get(mascot);
        if (state) {
            state.focusPoint = null;
        }

        if (currentMood !== 'sleepy') {
            setCatMood('ready');
        }
    }

    function beginTarget(element, mood, sparkleEyes = false) {
        activeTarget = element;
        setCatMood(mood);
        if (sparkleEyes) {
            mascot.classList.add('cat-mascot--sparkle-eyes');
        }
        lookAtElement(element);
    }

    targets.forEach((target) => {
        const mood = target.dataset.catTarget === 'register' ? 'happy' : 'ready';
        const sparkleEyes = target.dataset.catTarget === 'register';

        target.addEventListener('pointerenter', (event) => {
            if (event.pointerType !== 'touch') {
                beginTarget(target, mood, sparkleEyes);
            }
        });
        target.addEventListener('pointerdown', (event) => {
            if (event.pointerType === 'touch') {
                beginTarget(target, mood, sparkleEyes);
            }
        });

        target.addEventListener('pointerleave', () => {
            if (document.activeElement !== target) {
                endTarget(target);
            }
        });

        target.addEventListener('focus', () => beginTarget(target, mood, sparkleEyes));
        target.addEventListener('blur', () => endTarget(target));
    });

    cards.forEach((card) => {
        function beginCardReaction(isTouch = false) {
            if (activeCard === card) {
                return;
            }

            activeCard = card;
            activeTarget = card;
            clearCardTimers();
            setCatMood('counting');
            lookAtElement(card);

            if (isTouch) {
                const reaction = card.dataset.catReaction;
                setCatMood(reaction);
                lookAtElement(card);
                return;
            }

            cardMoodTimer = window.setTimeout(() => {
                if (activeCard !== card) {
                    return;
                }

                const reaction = card.dataset.catReaction;
                setCatMood(reaction);
                lookAtElement(card);

                if (reaction === 'overspent') {
                    overspentTimer = window.setTimeout(() => {
                        if (activeCard === card) {
                            setCatMood('counting');
                            lookAtElement(card);
                        }
                    }, 1200);
                }
            }, 350);
        }

        card.addEventListener('pointerenter', (event) => beginCardReaction(event.pointerType === 'touch'));
        card.addEventListener('pointerdown', (event) => {
            if (event.pointerType === 'touch') {
                beginCardReaction(true);
            }
        });

        card.addEventListener('pointerleave', () => {
            if (activeCard !== card) {
                return;
            }

            activeCard = null;
            clearCardTimers();
            endTarget(card);
        });
    });

    function playClickReaction() {
        const reactions = ['heart', 'sparkles', 'wink'];
        const messages = ['meow!', 'purr!', 'mrrp!'];
        const reaction = reactions[Math.floor(Math.random() * reactions.length)];
        const bubble = shell.querySelector('.cat-mascot__meow');
        const sequence = ++reactionSequence;

        window.clearTimeout(meowTimer);
        setCatMood('happy');
        shell.classList.remove('is-meowing');

        window.requestAnimationFrame(() => {
            if (sequence !== reactionSequence) {
                return;
            }

            mascot.classList.add('cat-mascot--happy', `cat-mascot--reaction-${reaction}`);
            if (reaction === 'sparkles') {
                mascot.classList.add('cat-mascot--sparkle-eyes');
            }
            shell.classList.add('is-meowing');
            bubble.textContent = messages[Math.floor(Math.random() * messages.length)];
        });

        meowTimer = window.setTimeout(() => {
            if (sequence !== reactionSequence) {
                return;
            }

            shell.classList.remove('is-meowing');
            bubble.textContent = '';
            if (currentMood === 'happy') {
                setCatMood('ready');
            }
        }, 1200);
    }

    mascot.addEventListener('pointerenter', (event) => {
        if (event.pointerType !== 'touch' && !reducedMotion.matches) {
            shell.classList.add('is-hovered');
        }
    });

    mascot.addEventListener('pointerleave', (event) => {
        if (event.pointerType === 'touch') {
            return;
        }

        shell.classList.remove('is-hovered');
    });

    mascot.addEventListener('pointerdown', (event) => {
        if (event.pointerType === 'touch' && !reducedMotion.matches) {
            shell.classList.add('is-hovered');
            window.clearTimeout(touchHoverTimer);
            touchHoverTimer = window.setTimeout(() => {
                shell.classList.remove('is-hovered');
            }, 900);
        }
    });

    mascot.addEventListener('click', playClickReaction);

    mascot.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            playClickReaction();
        }
    });

    function wakeCat(targetMascot = mascot) {
        const wasSleepy = targetMascot === mascot
            ? currentMood === 'sleepy'
            : targetMascot.dataset.catMood === 'sleepy';
        if (!wasSleepy) {
            return;
        }

        if (targetMascot === mascot) {
            activeTarget = null;
            activeCard = null;
            clearCardTimers();
        }

        const state = registerMascot(targetMascot);
        setCatMood('ready', targetMascot);
        window.clearTimeout(state.stretchTimer);
        targetMascot.classList.remove('cat-mascot--stretch');
        window.requestAnimationFrame(() => targetMascot.classList.add('cat-mascot--stretch'));
        state.stretchTimer = window.setTimeout(() => {
            targetMascot.classList.remove('cat-mascot--stretch');
        }, 750);

        if (targetMascot !== mascot) {
            window.dispatchEvent(new CustomEvent('coinfused:cat-wake', {
                detail: { mascot: targetMascot },
            }));
        }
    }

    function recordActivity() {
        wakePending = true;
        startInactivityTimer();
    }

    function updatePointerPoint(event) {
        pointerPoint = {
            x: event.clientX,
            y: event.clientY,
            type: event.pointerType,
        };
        if (event.pointerType === 'touch') {
            touchPointerIsDown = true;
            touchReturnAt = 0;
        }

        trackingStates.forEach((state) => {
            state.focusPoint = null;
            clearAmbientGlance(state);
        });
        recordActivity();
        ensureTrackingFrame();
    }

    function releasePointer(event) {
        if (event.pointerType !== 'touch') {
            return;
        }

        touchPointerIsDown = false;
        touchReturnAt = performance.now() + 800;
        window.setTimeout(() => {
            trackingStates.forEach(scheduleAmbientGlance);
        }, 800);
        ensureTrackingFrame();
    }

    function releaseMousePointer() {
        if (pointerPoint?.type === 'touch') {
            return;
        }

        pointerPoint = null;
        trackingStates.forEach(scheduleAmbientGlance);
        ensureTrackingFrame();
    }

    function handleScroll() {
        const currentScrollY = window.scrollY;
        const scrollDelta = currentScrollY - lastScrollY;
        lastScrollY = currentScrollY;
        cacheAllBounds();

        if (touchDevice && scrollDelta !== 0) {
            scrollNudge = clamp(scrollDelta / 150, -1, 1) * 0.16;
            window.clearTimeout(scrollNudgeTimer);
            scrollNudgeTimer = window.setTimeout(() => {
                scrollNudge = 0;
            }, 240);
        }

        recordActivity();
        ensureTrackingFrame();
    }

    function cacheAllBounds() {
        trackingStates.forEach(cacheBounds);
    }

    window.addEventListener('pointermove', updatePointerPoint, { passive: true });
    window.addEventListener('pointerdown', updatePointerPoint, { passive: true });
    window.addEventListener('pointerup', releasePointer, { passive: true });
    window.addEventListener('pointercancel', releasePointer, { passive: true });
    window.addEventListener('pointerleave', releaseMousePointer, { passive: true });
    window.addEventListener('pointerout', (event) => {
        if (!event.relatedTarget) {
            releaseMousePointer();
        }
    }, { passive: true });
    document.addEventListener('mouseleave', releaseMousePointer, { passive: true });
    window.addEventListener('blur', releaseMousePointer);
    window.addEventListener('resize', cacheAllBounds, { passive: true });
    window.addEventListener('scroll', handleScroll, { passive: true });
    document.addEventListener('touchstart', recordActivity, { passive: true });
    document.addEventListener('keydown', recordActivity, true);

    document.addEventListener('visibilitychange', () => {
        trackingStates.forEach(updateMascotAnimationState);
        if (document.hidden && trackingFrame !== null) {
            window.cancelAnimationFrame(trackingFrame);
            trackingFrame = null;
        } else {
            ensureTrackingFrame();
        }
    });

    reducedMotion.addEventListener('change', () => {
        if (reducedMotion.matches) {
            stopBlinking();
            shell.classList.remove('is-hovered');
            trackingStates.forEach(clearAmbientGlance);
            return;
        }

        scheduleBlink();
        trackingStates.forEach(scheduleAmbientGlance);
    });

    function startInactivityTimer() {
        window.clearTimeout(inactivityTimer);
        inactivityTimer = window.setTimeout(() => {
            activeTarget = null;
            activeCard = null;
            clearCardTimers();
            setCatMood('sleepy');
        }, 15000);
    }

    startInactivityTimer();

    if (document.hidden) {
        trackingStates.forEach(updateMascotAnimationState);
    } else {
        scheduleBlink();
    }
}
