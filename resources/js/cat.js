const mascot = document.querySelector('.cat-mascot');

if (mascot) {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const moods = ['ready', 'happy', 'counting', 'thinking', 'saved', 'overspent', 'sleepy'];
    const behaviorModes = ['resting', 'noticing', 'playing', 'hiding'];
    const cards = document.querySelectorAll('[data-cat-card]');
    const targets = document.querySelectorAll('[data-cat-target]');
    let activeTarget = null;
    let activeCard = null;
    let cardMoodTimer;
    let overspentTimer;
    let trackingFrame = null;
    let pointerPoint = null;
    let touchPointerIsDown = false;
    let touchReturnAt = 0;
    let scrollNudge = 0;
    let lastScrollY = window.scrollY;
    let scrollNudgeTimer = null;
    const trackingStates = new Map();
    const statesByShell = new WeakMap();
    const statesByCharacter = new WeakMap();
    const statesByBanner = new WeakMap();
    const touchDevice = navigator.maxTouchPoints > 0
        || window.matchMedia('(pointer: coarse)').matches;

    const clamp = (value, min, max) => Math.min(max, Math.max(min, value));
    const lerp = (current, target, amount) => current + (target - current) * amount;
    const randomBetween = (min, max) => min + Math.random() * (max - min);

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
                const state = trackingStates.get(entry.target)
                    || statesByShell.get(entry.target)
                    || statesByCharacter.get(entry.target)
                    || statesByBanner.get(entry.target);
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

        if (state.behaviorMode !== 'banner-playful' || !state.banner || !state.character) {
            return;
        }

        const bannerBounds = state.banner.getBoundingClientRect();
        const characterBounds = state.character.getBoundingClientRect();
        const characterWidth = state.character.offsetWidth || characterBounds.width;
        const characterHeight = state.character.offsetHeight || characterBounds.height;
        const homeLeft = characterBounds.left - state.behaviorPosition.x;
        const homeTop = characterBounds.top - state.behaviorPosition.y;
        const copyBounds = state.copy?.getBoundingClientRect();
        const speechBounds = state.speech?.getBoundingClientRect();
        const maxLeft = bannerBounds.right - characterWidth - 2;
        const minimumClearance = Math.max(
            bannerBounds.left + 4,
            copyBounds ? copyBounds.right + 8 : bannerBounds.left + bannerBounds.width * 0.48,
            speechBounds ? speechBounds.right + 8 : bannerBounds.left + bannerBounds.width * 0.48
        );
        const minLeft = Math.min(maxLeft, minimumClearance);
        const maxTop = bannerBounds.bottom - characterHeight - 2;
        const minTop = Math.min(maxTop, bannerBounds.top + 2);

        state.characterHome = { left: homeLeft, top: homeTop };
        state.characterSize = { width: characterWidth, height: characterHeight };
        state.bannerBounds = {
            left: bannerBounds.left,
            top: bannerBounds.top,
            right: bannerBounds.right,
            bottom: bannerBounds.bottom,
            width: bannerBounds.width,
            height: bannerBounds.height,
        };
        state.copyBounds = copyBounds
            ? { left: copyBounds.left, top: copyBounds.top, right: copyBounds.right, bottom: copyBounds.bottom }
            : null;
        state.speechBounds = speechBounds
            ? { left: speechBounds.left, top: speechBounds.top, right: speechBounds.right, bottom: speechBounds.bottom }
            : null;
        state.behaviorLimits = {
            minX: minLeft - homeLeft,
            maxX: maxLeft - homeLeft,
            minY: minTop - homeTop,
            maxY: maxTop - homeTop,
        };
        if (state.behaviorState === 'hiding') {
            state.hideOffset = state.hideEdge === 'right'
                ? { x: state.behaviorLimits.maxX + characterWidth * 0.52, y: 0 }
                : { x: 0, y: state.behaviorLimits.maxY + characterHeight * 0.52 };
            state.behaviorPosition = { ...state.hideOffset };
        } else {
            state.behaviorPosition.x = clamp(
                state.behaviorPosition.x,
                state.behaviorLimits.minX,
                state.behaviorLimits.maxX
            );
            state.behaviorPosition.y = clamp(
                state.behaviorPosition.y,
                state.behaviorLimits.minY,
                state.behaviorLimits.maxY
            );
        }
        state.character.style.setProperty('--cat-behavior-x', `${state.behaviorPosition.x.toFixed(2)}px`);
        state.character.style.setProperty('--cat-behavior-y', `${state.behaviorPosition.y.toFixed(2)}px`);
        state.bounds = {
            left: homeLeft + state.behaviorPosition.x,
            top: homeTop + state.behaviorPosition.y,
            width: state.mascot.offsetWidth || characterWidth,
            height: state.mascot.offsetHeight || characterHeight,
        };
    }

    function initializeBannerBehavior(state) {
        const now = performance.now();
        state.behaviorState = 'resting';
        state.mascot.classList.add('cat-behavior--resting');
        state.behaviorSince = now;
        state.behaviorUntil = now + randomBetween(4000, 9000);
        state.minimumRestUntil = now + 3000;
        state.selfPlayAt = now + randomBetween(8000, 20000);
    }

    function setBehaviorState(state, behavior, now = performance.now(), selfPlay = false) {
        if (!behaviorModes.includes(behavior)) {
            throw new RangeError(`Unknown cat behavior: ${behavior}`);
        }

        if (reducedMotion.matches && (behavior === 'playing' || behavior === 'hiding')) {
            behavior = 'resting';
        }

        state.behaviorState = behavior;
        state.behaviorSince = now;
        state.behaviorSelfPlay = selfPlay;
        state.mascot.classList.remove(
            'cat-behavior--resting',
            'cat-behavior--noticing',
            'cat-behavior--playing',
            'cat-behavior--hiding'
        );
        state.mascot.classList.add(`cat-behavior--${behavior}`);

        if (behavior === 'resting') {
            state.behaviorTarget = { x: 0, y: 0 };
            state.behaviorUntil = now + randomBetween(4000, 9000);
            state.minimumRestUntil = now + 3000;
            state.selfPlayAt = now + randomBetween(8000, 20000);
            state.behaviorSelfPlay = false;
            state.pounceCount = 0;
            window.clearTimeout(state.scratchTimer);
            state.scratchTimer = null;
            state.mascot.classList.remove(
                'cat-mascot--swatting-left',
                'cat-mascot--swatting-right',
                'cat-mascot--banner-swat',
                'cat-mascot--banner-pouncing'
            );
            setCatMood('ready', state.mascot);
        } else if (behavior === 'noticing') {
            state.behaviorUntil = now + randomBetween(400, 800);
            if (!selfPlay) {
                state.behaviorTarget = { ...state.behaviorPosition };
            }
            setCatMood('ready', state.mascot);
        } else if (behavior === 'playing') {
            state.behaviorUntil = now + randomBetween(3000, 7000);
            state.pounceCount = 0;
            state.pounceLimit = Math.random() < 0.35 ? 3 : 2;
            state.pounceCooldownUntil = now + randomBetween(350, 700);
            state.nextPounceAt = state.pounceCooldownUntil;
            state.behaviorSelfPlay = selfPlay;
            setCatMood('happy', state.mascot);
        } else {
            state.behaviorUntil = now + randomBetween(2000, 5000);
            state.hideEdge = Math.random() < 0.6 ? 'right' : 'bottom';
            const limits = state.behaviorLimits;
            const size = state.characterSize;
            state.hideOffset = state.hideEdge === 'right'
                ? { x: (limits?.maxX || 0) + (size?.width || 0) * 0.52, y: 0 }
                : { x: 0, y: (limits?.maxY || 0) + (size?.height || 0) * 0.52 };
            state.behaviorTarget = { ...state.hideOffset };
            state.pendingPopOut = false;
            setCatMood('ready', state.mascot);
        }
    }

    function getBannerOffsetForPoint(state, point) {
        if (!state.characterHome || !state.characterSize || !state.behaviorLimits) {
            return { x: 0, y: 0 };
        }

        const desiredX = point.x - state.characterHome.left - state.characterSize.width / 2;
        const desiredY = point.y - state.characterHome.top - state.characterSize.height / 2;
        return {
            x: clamp(desiredX, state.behaviorLimits.minX, state.behaviorLimits.maxX),
            y: clamp(desiredY, state.behaviorLimits.minY, state.behaviorLimits.maxY),
        };
    }

    function getBannerDistance(state, point) {
        if (!state.characterHome || !state.characterSize) {
            return Infinity;
        }

        const centerX = state.characterHome.left + state.behaviorPosition.x + state.characterSize.width / 2;
        const centerY = state.characterHome.top + state.behaviorPosition.y + state.characterSize.height / 2;
        return Math.hypot(point.x - centerX, point.y - centerY);
    }

    function updateBannerPointer(state, point) {
        if (!state.banner) {
            return;
        }

        const now = performance.now();
        if (!point) {
            state.behaviorPointerActive = false;
            if (state.behaviorState === 'playing' && !state.behaviorSelfPlay) {
                state.behaviorUntil = Math.min(state.behaviorUntil, now + 800);
            }
            return;
        }
        if (!state.isVisible) {
            return;
        }

        const withinBanner = state.bannerBounds
            && point.x >= state.bannerBounds.left
            && point.x <= state.bannerBounds.right
            && point.y >= state.bannerBounds.top
            && point.y <= state.bannerBounds.bottom;
        const distance = getBannerDistance(state, point);
        state.behaviorPointer = { x: point.x, y: point.y, type: point.type };
        state.behaviorPointerActive = withinBanner || distance <= 160;
        if (!state.behaviorPointerActive) {
            return;
        }

        state.behaviorSelfPlay = false;
        state.behaviorTarget = getBannerOffsetForPoint(state, point);

        if (state.mood === 'sleepy') {
            setCatMood('ready', state.mascot);
        }

        if (
            distance <= 160
            && state.behaviorState === 'resting'
            && now >= Math.max(state.minimumRestUntil, state.behaviorUntil)
        ) {
            setBehaviorState(state, 'noticing', now);
        } else if (distance <= 160 && state.behaviorState === 'hiding') {
            state.pendingPopOut = true;
        }
    }

    function triggerBannerPounce(state, now) {
        if (
            state.pounceCount >= state.pounceLimit
            || now < state.pounceCooldownUntil
            || reducedMotion.matches
        ) {
            return;
        }

        const characterCenter = state.characterHome.left
            + state.behaviorPosition.x
            + state.characterSize.width / 2;
        const targetX = state.behaviorPointerActive && state.behaviorPointer
            ? state.behaviorPointer.x
            : characterCenter + randomBetween(-35, 35);
        const pawSide = targetX < characterCenter ? 'left' : 'right';
        const verticalDirection = state.behaviorPointer
            ? clamp((state.behaviorPointer.y - state.bounds.top - state.bounds.height / 2) / Math.max(1, state.bounds.height / 2), -1, 1)
            : randomBetween(-0.3, 0.3);
        const angle = clamp((pawSide === 'left' ? -28 : 28) + verticalDirection * 12, -38, 38);

        state.mascot.style.setProperty('--cat-swat-angle', `${angle}deg`);
        state.mascot.classList.add('cat-mascot--banner-swat', 'cat-mascot--banner-pouncing');
        state.mascot.classList.remove('cat-mascot--swatting-left', 'cat-mascot--swatting-right');
        window.requestAnimationFrame(() => {
            state.mascot.classList.add(`cat-mascot--swatting-${pawSide}`);
        });
        window.clearTimeout(state.scratchTimer);
        state.scratchTimer = window.setTimeout(() => {
            state.mascot.classList.remove(`cat-mascot--swatting-${pawSide}`);
            state.mascot.classList.remove('cat-mascot--banner-swat', 'cat-mascot--banner-pouncing');
            state.scratchTimer = null;
        }, 1050);

        state.pounceCount += 1;
        state.pounceCooldownUntil = now + 1200;
        state.nextPounceAt = now + randomBetween(1200, 1600);
    }

    function updateBannerBehavior(state, now) {
        if (state.behaviorMode !== 'banner-playful' || !state.characterHome) {
            return;
        }

        if (reducedMotion.matches) {
            state.behaviorPosition = { x: 0, y: 0 };
            state.character.style.setProperty('--cat-behavior-x', '0px');
            state.character.style.setProperty('--cat-behavior-y', '0px');
            return;
        }

        const isNear = state.behaviorPointerActive
            && state.behaviorPointer
            && getBannerDistance(state, state.behaviorPointer) <= 160;

        if (state.behaviorState === 'resting') {
            if (
                isNear
                && now >= Math.max(state.minimumRestUntil, state.behaviorUntil)
                && !reducedMotion.matches
            ) {
                setBehaviorState(state, 'noticing', now);
            } else if (now >= state.selfPlayAt && !reducedMotion.matches) {
                state.behaviorPointer = {
                    x: randomBetween(state.bannerBounds.left + state.bannerBounds.width * 0.55, state.bannerBounds.right - 8),
                    y: randomBetween(state.bannerBounds.top + 8, state.bannerBounds.bottom - 8),
                    type: 'self',
                };
                state.behaviorPointerActive = false;
                state.behaviorTarget = getBannerOffsetForPoint(state, state.behaviorPointer);
                setBehaviorState(state, 'noticing', now, true);
            }
        } else if (state.behaviorState === 'noticing' && now >= state.behaviorUntil) {
            if (state.behaviorSelfPlay || isNear || state.behaviorPointerActive) {
                setBehaviorState(state, 'playing', now, state.behaviorSelfPlay);
            } else {
                setBehaviorState(state, 'resting', now);
            }
        } else if (state.behaviorState === 'playing') {
            if (state.behaviorPointerActive && state.behaviorPointer) {
                state.behaviorTarget = getBannerOffsetForPoint(state, state.behaviorPointer);
            } else if (state.behaviorSelfPlay && now >= state.nextSelfTargetAt) {
                state.behaviorPointer = {
                    x: randomBetween(state.bannerBounds.left + state.bannerBounds.width * 0.55, state.bannerBounds.right - 8),
                    y: randomBetween(state.bannerBounds.top + 8, state.bannerBounds.bottom - 8),
                    type: 'self',
                };
                state.behaviorTarget = getBannerOffsetForPoint(state, state.behaviorPointer);
                state.nextSelfTargetAt = now + randomBetween(700, 1500);
            }

            if (state.pounceCount < state.pounceLimit && now >= state.nextPounceAt) {
                triggerBannerPounce(state, now);
            }

            if (now >= state.behaviorUntil) {
                setBehaviorState(state, Math.random() < 0.38 ? 'hiding' : 'resting', now);
            }
        } else if (state.behaviorState === 'hiding') {
            if (state.pendingPopOut && isNear && now - state.behaviorSince > 500) {
                state.pendingPopOut = false;
                state.behaviorTarget = getBannerOffsetForPoint(state, state.behaviorPointer);
                setBehaviorState(state, 'playing', now);
                triggerBannerPounce(state, now + 1300);
            } else if (now >= state.behaviorUntil) {
                setBehaviorState(state, 'resting', now);
            }
        }

        const isHiding = state.behaviorState === 'hiding';
        const limits = state.behaviorLimits;
        const target = isHiding
            ? state.hideOffset
            : {
                x: clamp(state.behaviorTarget.x, limits.minX, limits.maxX),
                y: clamp(state.behaviorTarget.y, limits.minY, limits.maxY),
            };
        const follow = state.behaviorState === 'playing' ? 0.1 : 0.14;
        state.behaviorPosition.x = lerp(state.behaviorPosition.x, target.x, follow);
        state.behaviorPosition.y = lerp(state.behaviorPosition.y, target.y, follow);
        state.character.style.setProperty('--cat-behavior-x', `${state.behaviorPosition.x.toFixed(2)}px`);
        state.character.style.setProperty('--cat-behavior-y', `${state.behaviorPosition.y.toFixed(2)}px`);
        state.bounds = {
            left: state.characterHome.left + state.behaviorPosition.x,
            top: state.characterHome.top + state.behaviorPosition.y,
            width: state.characterSize.width,
            height: state.characterSize.height,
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
        const targetCharacter = targetShell?.querySelector('.dashboard-cat-character') || null;
        const banner = targetMascot.closest('[data-cat-banner]');
        const state = {
            mascot: targetMascot,
            shell: targetShell,
            character: targetCharacter,
            banner,
            copy: banner?.querySelector('[data-cat-copy]') || null,
            speech: targetShell?.querySelector('.dashboard-cat-speech') || null,
            isVisible: visibilityObserver === null,
            mood: targetMascot.dataset.catMood || targetMascot.dataset.catInitialMood || 'ready',
            variant: targetMascot.dataset.catVariant || 'hero',
            behaviorMode: targetMascot.dataset.catBehavior || '',
            behaviorState: 'resting',
            behaviorSince: 0,
            behaviorUntil: 0,
            minimumRestUntil: 0,
            selfPlayAt: 0,
            behaviorPosition: { x: 0, y: 0 },
            behaviorTarget: { x: 0, y: 0 },
            behaviorPointer: null,
            behaviorPointerActive: false,
            behaviorSelfPlay: false,
            nextSelfTargetAt: 0,
            pounceCount: 0,
            pounceLimit: 0,
            pounceCooldownUntil: 0,
            nextPounceAt: 0,
            pendingPopOut: false,
            hideOffset: { x: 0, y: 0 },
            hideEdge: 'bottom',
            pausedAt: null,
            characterHome: null,
            characterSize: null,
            bannerBounds: null,
            copyBounds: null,
            speechBounds: null,
            behaviorLimits: null,
            sleepAfter: Number(targetMascot.dataset.catSleepAfter)
                || (targetMascot === mascot && document.querySelector('.landing-page') ? 15000 : 0),
            bounds: null,
            focusPoint: null,
            ambientTarget: null,
            ambientTimer: null,
            stretchTimer: null,
            blinkTimer: null,
            blinkEndTimer: null,
            inactivityTimer: null,
            meowTimer: null,
            touchHoverTimer: null,
            restTimer: null,
            restActionTimer: null,
            scratchTimer: null,
            scratchCooldownUntil: 0,
            reactionSequence: 0,
            interactionsAttached: false,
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
        if (targetCharacter) {
            statesByCharacter.set(targetCharacter, state);
            boundsObserver?.observe(targetCharacter);
        }
        if (banner) {
            statesByBanner.set(banner, state);
            boundsObserver?.observe(banner);
        }
        boundsObserver?.observe(targetMascot);
        if (targetShell) {
            boundsObserver?.observe(targetShell);
        }
        cacheBounds(state);
        if (state.behaviorMode === 'banner-playful') {
            initializeBannerBehavior(state);
        }
        updateMascotAnimationState(state);
        attachMascotInteractions(state);
        startInactivityTimer(state);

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
        trackingStates.forEach((state) => {
            if (!state.isVisible) {
                return;
            }

            updateBannerBehavior(state, now);
            const isSleepy = state.mood === 'sleepy';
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

    function scheduleBlink(state) {
        if (
            document.hidden
            || reducedMotion.matches
            || state.mood === 'sleepy'
            || !state?.isVisible
            || state.blinkTimer
        ) {
            return;
        }

        state.blinkTimer = window.setTimeout(() => {
            state.blinkTimer = null;

            if (document.hidden || state.mood === 'sleepy' || !state.isVisible) {
                return;
            }

            state.mascot.classList.add('cat-mascot--blink');
            state.blinkEndTimer = window.setTimeout(() => {
                state.blinkEndTimer = null;
                state.mascot.classList.remove('cat-mascot--blink');
                scheduleBlink(state);
            }, 130);
        }, 3000 + Math.random() * 2000);
    }

    function stopBlinking(state) {
        window.clearTimeout(state.blinkTimer);
        window.clearTimeout(state.blinkEndTimer);
        state.blinkTimer = null;
        state.blinkEndTimer = null;
        state.mascot.classList.remove('cat-mascot--blink');
    }

    function updateMascotAnimationState(state) {
        const shouldPause = document.hidden || !state.isVisible;
        state.mascot.classList.toggle('cat-mascot--paused', shouldPause);

        if (shouldPause) {
            if (state.behaviorMode === 'banner-playful' && state.pausedAt === null) {
                state.pausedAt = performance.now();
            }
            stopBlinking(state);
            clearAmbientGlance(state);
            window.clearTimeout(state.restTimer);
            window.clearTimeout(state.restActionTimer);
            state.restTimer = null;
            state.restActionTimer = null;
            state.mascot.classList.remove('cat-mascot--yawn', 'cat-mascot--stretch');
            if (document.hidden) {
                window.clearTimeout(state.inactivityTimer);
                state.inactivityTimer = null;
            }
        } else {
            if (state.behaviorMode === 'banner-playful' && state.pausedAt !== null) {
                const pausedFor = performance.now() - state.pausedAt;
                state.behaviorSince += pausedFor;
                state.behaviorUntil += pausedFor;
                state.minimumRestUntil += pausedFor;
                state.selfPlayAt += pausedFor;
                state.pounceCooldownUntil += pausedFor;
                state.nextPounceAt += pausedFor;
                state.pausedAt = null;
            }
            scheduleBlink(state);
            scheduleAmbientGlance(state);
            scheduleRestingAction(state);
            ensureTrackingFrame();
        }
        if (!document.hidden && state.inactivityTimer === null) {
            startInactivityTimer(state);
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
        const wasSleepy = state.mood === 'sleepy';
        state.mood = name;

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
            if (name === 'sleepy') {
                stopBlinking(state);
            } else if (wasSleepy) {
                scheduleBlink(state);
            }
            scheduleRestingAction(state);
            return;
        }

        if (name === 'sleepy') {
            stopBlinking(state);
            clearAmbientGlance(state);
        } else if (wasSleepy) {
            scheduleBlink(state);
        }
        if (name !== 'sleepy') {
            scheduleAmbientGlance(state);
        }
        scheduleRestingAction(state);
    }

    function setCatBehavior(name, targetMascot = document.querySelector('[data-cat-behavior="banner-playful"]')) {
        if (!behaviorModes.includes(name)) {
            throw new RangeError(`Unknown cat behavior: ${name}`);
        }

        if (!(targetMascot instanceof SVGElement)) {
            throw new TypeError('The cat behavior target must be an SVG mascot.');
        }

        const state = registerMascot(targetMascot);
        if (state.behaviorMode !== 'banner-playful') {
            throw new TypeError('The cat behavior target must use banner-playful behavior.');
        }

        setBehaviorState(state, name);
        ensureTrackingFrame();
    }

    window.setCatMood = setCatMood;
    window.setCatBehavior = setCatBehavior;
    setCatMood('ready');
    document.querySelectorAll('.cat-mascot').forEach((targetMascot) => {
        if (targetMascot === mascot) {
            return;
        }

        const state = registerMascot(targetMascot);
        setCatMood(state.mood, targetMascot);
    });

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

        if (trackingStates.get(mascot)?.mood !== 'sleepy') {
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

    function playClickReaction(targetMascot = mascot) {
        const reactions = ['heart', 'sparkles', 'wink'];
        const messages = ['meow!', 'purr!', 'mrrp!'];
        const state = registerMascot(targetMascot);
        const targetShell = state.shell;
        const bubble = targetShell?.querySelector('.cat-mascot__meow');
        const isDashboardCat = targetShell?.classList.contains('dashboard-cat-shell');
        const reaction = reactions[Math.floor(Math.random() * reactions.length)];
        const sequence = ++state.reactionSequence;

        window.clearTimeout(state.meowTimer);
        setCatMood('happy', targetMascot);
        targetShell?.classList.remove('is-meowing');

        window.requestAnimationFrame(() => {
            if (sequence !== state.reactionSequence || !targetShell || !bubble) {
                return;
            }

            targetMascot.classList.add('cat-mascot--happy', `cat-mascot--reaction-${reaction}`);
            if (state.variant === 'resting') {
                targetMascot.classList.add('cat-mascot--surprised');
            }
            if (reaction === 'sparkles') {
                targetMascot.classList.add('cat-mascot--sparkle-eyes');
            }
            targetShell.classList.add('is-meowing');
            bubble.textContent = isDashboardCat ? 'meow!' : messages[Math.floor(Math.random() * messages.length)];
        });

        state.meowTimer = window.setTimeout(() => {
            if (sequence !== state.reactionSequence) {
                return;
            }

            targetShell?.classList.remove('is-meowing');
            targetMascot.classList.remove('cat-mascot--surprised');
            if (bubble) {
                bubble.textContent = '';
            }
            if (state.mood === 'happy') {
                setCatMood('ready', targetMascot);
            }
        }, 1200);
    }

    function attachMascotInteractions(state) {
        const targetMascot = state.mascot;
        const targetShell = state.shell;

        if (
            state.interactionsAttached
            || !targetShell
            || (targetMascot.getAttribute('role') !== 'button' && !targetMascot.hasAttribute('tabindex'))
        ) {
            return;
        }

        state.interactionsAttached = true;

        targetMascot.addEventListener('pointerenter', (event) => {
            if (event.pointerType !== 'touch' && !reducedMotion.matches) {
                targetShell.classList.add('is-hovered');
            }
        });

        targetMascot.addEventListener('pointerleave', (event) => {
            if (event.pointerType !== 'touch') {
                targetShell.classList.remove('is-hovered');
            }
        });

        targetMascot.addEventListener('pointerdown', (event) => {
            if (event.pointerType === 'touch' && !reducedMotion.matches) {
                targetShell.classList.add('is-hovered');
                window.clearTimeout(state.touchHoverTimer);
                state.touchHoverTimer = window.setTimeout(() => {
                    targetShell.classList.remove('is-hovered');
                }, 900);
            }
        });

        targetMascot.addEventListener('click', () => {
            if (state.behaviorMode === 'banner-playful') {
                state.behaviorPointer = pointerPoint;
                state.behaviorPointerActive = Boolean(pointerPoint);
                setBehaviorState(state, 'playing');
                state.behaviorSelfPlay = !state.behaviorPointerActive;
                state.behaviorUntil = performance.now() + 1800;
            }
            playClickReaction(targetMascot);
        });
        targetMascot.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                playClickReaction(targetMascot);
            }
        });
    }

    function scheduleRestingAction(state) {
        if (
            state.variant !== 'resting'
            || state.mood === 'sleepy'
            || reducedMotion.matches
            || document.hidden
            || !state.isVisible
            || state.restTimer !== null
        ) {
            return;
        }

        state.restTimer = window.setTimeout(() => {
            state.restTimer = null;
            if (document.hidden || !state.isVisible || reducedMotion.matches) {
                return;
            }

            const action = Math.random() < 0.65 ? 'cat-mascot--yawn' : 'cat-mascot--stretch';
            const duration = action === 'cat-mascot--yawn' ? 1000 : 750;
            state.mascot.classList.add(action);
            state.restActionTimer = window.setTimeout(() => {
                state.mascot.classList.remove(action);
                state.restActionTimer = null;
                scheduleRestingAction(state);
            }, duration);
        }, 9000 + Math.random() * 9000);
    }

    function triggerScratch(state, point) {
        if (
            state.behaviorMode !== 'scratch'
            || reducedMotion.matches
            || !state.bounds
            || performance.now() < state.scratchCooldownUntil
        ) {
            return;
        }

        const centerX = state.bounds.left + state.bounds.width / 2;
        const centerY = state.bounds.top + state.bounds.height / 2;
        if (Math.hypot(point.x - centerX, point.y - centerY) > 140) {
            return;
        }

        state.scratchCooldownUntil = performance.now() + 1500;
        const pawSide = point.x < centerX ? 'left' : 'right';
        const verticalDirection = clamp((point.y - centerY) / (state.bounds.height / 2), -1, 1);
        const baseAngle = pawSide === 'left' ? -28 : 28;
        state.mascot.style.setProperty('--cat-swat-angle', `${baseAngle + verticalDirection * 14}deg`);
        state.mascot.classList.remove('cat-mascot--swatting-left', 'cat-mascot--swatting-right');
        window.clearTimeout(state.scratchTimer);
        window.requestAnimationFrame(() => {
            state.mascot.classList.add(`cat-mascot--swatting-${pawSide}`);
        });
        state.scratchTimer = window.setTimeout(() => {
            state.mascot.classList.remove(`cat-mascot--swatting-${pawSide}`);
            state.scratchTimer = null;
        }, 1100);
    }

    function wakeCat(targetMascot = mascot) {
        const state = registerMascot(targetMascot);
        if (state.mood !== 'sleepy') {
            return;
        }

        if (targetMascot === mascot) {
            activeTarget = null;
            activeCard = null;
            clearCardTimers();
        }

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
        trackingStates.forEach((state) => {
            if (state.sleepAfter <= 0) {
                return;
            }

            if (state.mood === 'sleepy') {
                wakeCat(state.mascot);
            }
            startInactivityTimer(state);
        });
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
            triggerScratch(state, pointerPoint);
            updateBannerPointer(state, pointerPoint);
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
        trackingStates.forEach((state) => {
            if (state.behaviorMode === 'banner-playful') {
                state.behaviorPointerActive = false;
            }
        });
        window.setTimeout(() => {
            trackingStates.forEach((state) => {
                if (state.behaviorMode === 'banner-playful' && !state.behaviorSelfPlay) {
                    state.behaviorPointer = null;
                    if (state.behaviorState === 'playing') {
                        state.behaviorUntil = Math.min(state.behaviorUntil, performance.now() + 1);
                    }
                }
                scheduleAmbientGlance(state);
            });
            ensureTrackingFrame();
        }, 800);
        ensureTrackingFrame();
    }

    function releaseMousePointer() {
        if (pointerPoint?.type === 'touch') {
            return;
        }

        pointerPoint = null;
        trackingStates.forEach((state) => {
            updateBannerPointer(state, null);
            scheduleAmbientGlance(state);
        });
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
    window.addEventListener('orientationchange', cacheAllBounds, { passive: true });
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
            trackingStates.forEach((state) => {
                stopBlinking(state);
                clearAmbientGlance(state);
                state.shell?.classList.remove('is-hovered');
                if (state.behaviorMode === 'banner-playful' && state.character) {
                    state.behaviorState = 'resting';
                    state.behaviorPointerActive = false;
                    state.behaviorTarget = { x: 0, y: 0 };
                    state.behaviorPosition = { x: 0, y: 0 };
                    state.character.style.setProperty('--cat-behavior-x', '0px');
                    state.character.style.setProperty('--cat-behavior-y', '0px');
                    state.mascot.classList.remove(
                        'cat-behavior--noticing',
                        'cat-behavior--playing',
                        'cat-behavior--hiding'
                    );
                    state.mascot.classList.add('cat-behavior--resting');
                }
                state.mascot.classList.remove(
                    'cat-mascot--swatting-left',
                    'cat-mascot--swatting-right',
                    'cat-mascot--banner-swat',
                    'cat-mascot--banner-pouncing',
                    'cat-mascot--yawn'
                );
                window.clearTimeout(state.restTimer);
                window.clearTimeout(state.restActionTimer);
                state.restTimer = null;
                state.restActionTimer = null;
            });
            return;
        }

        trackingStates.forEach((state) => {
            if (state.behaviorMode === 'banner-playful') {
                setBehaviorState(state, 'resting');
            }
            scheduleBlink(state);
            scheduleAmbientGlance(state);
            scheduleRestingAction(state);
        });
    });

    function startInactivityTimer(state) {
        window.clearTimeout(state.inactivityTimer);
        state.inactivityTimer = null;

        if (state.sleepAfter <= 0 || state.mood === 'sleepy' || document.hidden) {
            return;
        }

        state.inactivityTimer = window.setTimeout(() => {
            state.inactivityTimer = null;
            if (state.mood === 'sleepy') {
                return;
            }

            if (state.mascot === mascot) {
                activeTarget = null;
                activeCard = null;
                clearCardTimers();
            }
            setCatMood('sleepy', state.mascot);
        }, state.sleepAfter);
    }

    if (document.hidden) {
        trackingStates.forEach(updateMascotAnimationState);
    } else {
        trackingStates.forEach(scheduleBlink);
    }
}
