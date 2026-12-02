const mascot = document.querySelector('.cat-mascot');

if (mascot) {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const moods = ['ready', 'happy', 'counting', 'thinking', 'saved', 'overspent', 'sleepy'];
    const behaviorModes = ['sit', 'walk', 'look-around', 'lie-down', 'stretch', 'sleep'];
    const behaviorAliases = {
        resting: 'sit',
        noticing: 'look-around',
        playing: 'walk',
        hiding: 'lie-down',
    };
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
        const maxLeft = bannerBounds.right - characterWidth - 8;
        const minimumClearance = Math.max(
            bannerBounds.left + 8,
            copyBounds ? copyBounds.right + 8 : bannerBounds.left + bannerBounds.width * 0.48,
            speechBounds ? speechBounds.right + 8 : bannerBounds.left + bannerBounds.width * 0.48
        );
        const minLeft = Math.min(maxLeft, minimumClearance);
        const maxTop = bannerBounds.bottom - characterHeight - 8;
        const minTop = Math.min(maxTop, bannerBounds.top + 8);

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
        const homeTarget = {
            x: clamp(0, state.behaviorLimits.minX, state.behaviorLimits.maxX),
            y: clamp(0, state.behaviorLimits.minY, state.behaviorLimits.maxY),
        };
        state.interaction.homeTarget = homeTarget;
        if (state.interaction.mode === 'hide') {
            state.interaction.hideOffset = state.interaction.hideEdge === 'right'
                ? { x: state.behaviorLimits.maxX + characterWidth * 0.52, y: homeTarget.y }
                : { x: homeTarget.x, y: state.behaviorLimits.maxY + characterHeight * 0.52 };
            state.behaviorPosition = { ...state.interaction.hideOffset };
        } else if (
            ['pop-out', 'return'].includes(state.interaction.mode)
            && state.interaction.hideOffset
            && (
                state.interaction.mode === 'pop-out'
                || state.behaviorPosition.x < state.behaviorLimits.minX
                || state.behaviorPosition.x > state.behaviorLimits.maxX
                || state.behaviorPosition.y < state.behaviorLimits.minY
                || state.behaviorPosition.y > state.behaviorLimits.maxY
            )
        ) {
            state.behaviorPosition.x = clamp(
                state.behaviorPosition.x,
                Math.min(state.behaviorLimits.minX, state.interaction.hideOffset.x),
                Math.max(state.behaviorLimits.maxX, state.interaction.hideOffset.x)
            );
            state.behaviorPosition.y = clamp(
                state.behaviorPosition.y,
                Math.min(state.behaviorLimits.minY, state.interaction.hideOffset.y),
                Math.max(state.behaviorLimits.maxY, state.interaction.hideOffset.y)
            );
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

    function chooseBannerTarget(state) {
        const limits = state.behaviorLimits;
        if (!limits) {
            return { x: 0, y: 0 };
        }

        return {
            x: randomBetween(limits.minX, limits.maxX),
            y: randomBetween(limits.minY, limits.maxY),
        };
    }

    function getBannerPointerDistance(state, point) {
        if (!point || !state.bounds) {
            return Infinity;
        }

        return Math.hypot(
            point.x - (state.bounds.left + state.bounds.width / 2),
            point.y - (state.bounds.top + state.bounds.height / 2)
        );
    }

    function getBannerPointerTarget(state, point, clearance = 0) {
        const centerX = state.bounds.left + state.bounds.width / 2;
        const centerY = state.bounds.top + state.bounds.height / 2;
        const dx = point.x - centerX;
        const dy = point.y - centerY;
        const distance = Math.max(1, Math.hypot(dx, dy));

        return {
            x: clamp(
                point.x - (dx / distance) * clearance - state.characterHome.left - state.characterSize.width / 2,
                state.behaviorLimits.minX,
                state.behaviorLimits.maxX
            ),
            y: clamp(
                point.y - (dy / distance) * clearance - state.characterHome.top - state.characterSize.height / 2,
                state.behaviorLimits.minY,
                state.behaviorLimits.maxY
            ),
        };
    }

    function clearBannerInteractionClasses(state) {
        state.mascot.classList.remove(
            'cat-mascot--pet-alert',
            'cat-mascot--pet-stalking',
            'cat-mascot--pet-hiding',
            'cat-mascot--pet-pop-out',
            'cat-mascot--banner-pouncing',
            'cat-mascot--banner-swat',
            'cat-mascot--swatting-left',
            'cat-mascot--swatting-right'
        );
    }

    function finishBannerInteraction(state, now) {
        const interaction = state.interaction;
        const resumeBehavior = interaction.resumeBehavior;
        interaction.mode = null;
        interaction.trackGaze = false;
        interaction.resumeBehavior = null;
        interaction.outOfRangeSince = 0;
        interaction.ignoreUntilMove = true;
        clearBannerInteractionClasses(state);
        state.petLookX = 0;
        state.petLookY = 0;
        setBehaviorState(
            state,
            resumeBehavior && resumeBehavior !== 'walk' ? resumeBehavior : 'sit',
            now
        );
    }

    function beginBannerReturn(state, now) {
        const interaction = state.interaction;
        if (interaction.mode === 'return' || interaction.mode === null) {
            return;
        }

        if (reducedMotion.matches) {
            finishBannerInteraction(state, now);
            return;
        }

        interaction.mode = 'return';
        interaction.trackGaze = false;
        clearBannerInteractionClasses(state);
        setBehaviorState(state, 'walk', now);
        state.walkSpeed = randomBetween(40, 54);
        state.walkTarget = { ...interaction.homeTarget };
    }

    function startBannerInteraction(state, point, now) {
        const interaction = state.interaction;
        const choice = Math.random();
        interaction.resumeBehavior = state.behaviorState === 'walk' ? 'sit' : state.behaviorState;
        interaction.startedAt = now;
        interaction.maxUntil = now + randomBetween(5500, 8000);
        interaction.outOfRangeSince = 0;
        interaction.ignoreUntilMove = false;

        if (!reducedMotion.matches && choice < 0.16) {
            interaction.mode = 'ignore';
            interaction.until = now + randomBetween(1200, 2200);
            interaction.ignoreUntilMove = true;
            return;
        }

        interaction.mode = reducedMotion.matches
            ? 'watch'
            : choice < 0.29 ? 'hide'
                : choice < 0.53 ? 'watch'
                    : choice < 0.68 ? 'approach'
                        : choice < 0.86 ? 'stalk'
                            : 'play';
        interaction.trackGaze = true;
        interaction.pointer = point;
        interaction.lastEngagedAt = now;
        interaction.until = now + randomBetween(1800, 3200);
        state.mascot.classList.add('cat-mascot--pet-alert');

        if (state.mood === 'sleepy') {
            setCatMood('ready', state.mascot);
        }

        if (interaction.mode === 'hide') {
            interaction.hideEdge = Math.random() < 0.5 ? 'right' : 'bottom';
            const width = state.characterSize.width;
            const height = state.characterSize.height;
            interaction.hideOffset = interaction.hideEdge === 'right'
                ? {
                    x: state.behaviorLimits.maxX + width * 0.52,
                    y: interaction.homeTarget.y,
                }
                : {
                    x: interaction.homeTarget.x,
                    y: state.behaviorLimits.maxY + height * 0.52,
                };
            interaction.hideUntil = now + randomBetween(2200, 3600);
            state.mascot.classList.add('cat-mascot--pet-hiding');
            setBehaviorState(state, 'sit', now);
            state.walkSpeed = randomBetween(35, 50);
        } else if (interaction.mode === 'watch') {
            setBehaviorState(state, 'look-around', now);
        } else {
            if (interaction.mode === 'stalk') {
                state.mascot.classList.add('cat-mascot--pet-stalking');
            }
            if (interaction.mode === 'play') {
                interaction.playAt = now + randomBetween(500, 900);
            }
            setBehaviorState(state, 'walk', now);
            state.walkSpeed = interaction.mode === 'stalk'
                ? randomBetween(28, 42)
                : randomBetween(44, 64);
        }
    }

    function updateBannerInteraction(state, now) {
        const interaction = state.interaction;
        const point = interaction.pointer;
        const distance = getBannerPointerDistance(state, point);
        const isNear = distance <= 160;
        const pointerIsRecent = point && now - interaction.lastMoveAt <= 3000;

        if (
            !interaction.mode
            && point
            && isNear
            && pointerIsRecent
            && !interaction.ignoreUntilMove
        ) {
            startBannerInteraction(state, point, now);
        }

        if (interaction.mode === 'ignore') {
            if (now >= interaction.until) {
                interaction.mode = null;
            }
            return false;
        }

        if (!interaction.mode) {
            interaction.trackGaze = false;
            return false;
        }

        if (interaction.mode === 'click') {
            if (now >= interaction.until) {
                finishBannerInteraction(state, now);
                return false;
            }
            return true;
        }

        if (interaction.mode === 'return') {
            if (
                point
                && isNear
                && now - interaction.lastMoveAt <= 400
                && !interaction.ignoreUntilMove
            ) {
                interaction.mode = null;
                startBannerInteraction(state, point, now);
                return interaction.mode !== 'ignore';
            }
            return true;
        }

        interaction.trackGaze = Boolean(point && isNear);
        if (interaction.trackGaze) {
            const horizontal = point.x - (state.bounds.left + state.bounds.width / 2);
            const vertical = point.y - (state.bounds.top + state.bounds.height / 2);
            state.petLookX = clamp(horizontal / (state.bounds.width * 1.5), -1, 1);
            state.petLookY = clamp(vertical / (state.bounds.height * 1.5), -1, 1);
            interaction.lastEngagedAt = now;
            interaction.outOfRangeSince = 0;
        } else if (!interaction.outOfRangeSince) {
            interaction.outOfRangeSince = now;
        }

        const pointerLost = !point
            || (interaction.outOfRangeSince && now - interaction.outOfRangeSince > 450)
            || now - interaction.lastMoveAt > 3000
            || now >= interaction.maxUntil;

        if (pointerLost && interaction.mode !== 'hide' && interaction.mode !== 'pop-out') {
            beginBannerReturn(state, now);
            return interaction.mode === 'return';
        }

        if (interaction.mode === 'hide') {
            if (now >= interaction.hideUntil) {
                if (interaction.trackGaze && now - interaction.lastMoveAt <= 3000) {
                    interaction.mode = 'pop-out';
                    state.mascot.classList.remove('cat-mascot--pet-hiding');
                    state.mascot.classList.add('cat-mascot--pet-pop-out');
                    setBehaviorState(state, 'walk', now);
                    state.walkSpeed = randomBetween(48, 62);
                } else {
                    beginBannerReturn(state, now);
                }
            }
            return true;
        }

        if (interaction.mode === 'pop-out') {
            return true;
        }

        if (interaction.mode === 'play' && now >= interaction.playAt) {
            if (now >= state.scratchCooldownUntil) {
                const centerX = state.bounds.left + state.bounds.width / 2;
                const side = point && point.x < centerX ? 'left' : 'right';
                state.scratchCooldownUntil = now + 1200;
                interaction.mode = 'play-swat';
                interaction.swatSide = side;
                interaction.swatUntil = now + 950;
                state.mascot.style.setProperty('--cat-swat-angle', side === 'left' ? '-28deg' : '28deg');
                state.mascot.classList.remove('cat-mascot--pet-stalking');
                state.mascot.classList.add(
                    'cat-mascot--banner-pouncing',
                    'cat-mascot--banner-swat',
                    `cat-mascot--swatting-${side}`
                );
                setBehaviorState(state, 'sit', now);
            } else {
                interaction.mode = 'watch';
                setBehaviorState(state, 'look-around', now);
            }
            return true;
        }

        if (interaction.mode === 'play-swat' && now >= interaction.swatUntil) {
            state.mascot.classList.remove(
                'cat-mascot--banner-pouncing',
                'cat-mascot--banner-swat',
                `cat-mascot--swatting-${interaction.swatSide}`
            );
            interaction.mode = 'watch';
            interaction.maxUntil = now + randomBetween(1500, 2500);
            setBehaviorState(state, 'look-around', now);
        }

        return ['watch', 'approach', 'stalk', 'play-swat'].includes(interaction.mode);
    }

    function initializeBannerBehavior(state) {
        const now = performance.now();
        state.behaviorState = 'sit';
        state.behaviorSince = now;
        state.lastActivityAt = now;
        state.sleepAt = now + randomBetween(15000, 20000);
        state.nextBlinkAt = now + randomBetween(3000, 6000);
        state.nextBreathAt = now + randomBetween(800, 1700);
        state.nextMicroActionAt = now + randomBetween(1800, 4200);
        state.lastBehaviorFrameAt = now;
        state.blinkingUntil = 0;
        state.breathingUntil = 0;
        state.petActionUntil = 0;
        state.petLookX = 0;
        state.petLookY = 0;
        state.behaviorVelocity = { x: 0, y: 0 };
        setBehaviorState(state, 'sit', now);
    }

    function setBehaviorState(state, behavior, now = performance.now()) {
        const requestedBehavior = behavior.toLowerCase().replace(/_/g, '-');
        behavior = behaviorAliases[requestedBehavior] || requestedBehavior;
        if (!behaviorModes.includes(behavior)) {
            throw new RangeError(`Unknown cat behavior: ${behavior}`);
        }

        if (
            reducedMotion.matches
            && ['walk', 'look-around', 'stretch'].includes(behavior)
        ) {
            behavior = 'sit';
        }

        state.behaviorState = behavior;
        state.behaviorSince = now;
        state.mascot.classList.remove(
            ...behaviorModes.map((mode) => `cat-behavior--${mode}`)
        );
        state.mascot.classList.add(`cat-behavior--${behavior}`);
        state.mascot.dataset.catPose = {
            sit: 'sit',
            walk: 'walk',
            'look-around': 'look-around',
            'lie-down': 'lie-down',
            stretch: 'stretch',
            sleep: 'sleep',
        }[behavior];

        if (behavior === 'sit') {
            state.behaviorUntil = now + randomBetween(4000, 10000);
            state.walkTarget = null;
            state.walkSpeed = 0;
            state.petLookX = 0;
            state.petLookY = 0;
            setCatMood('ready', state.mascot);
        } else if (behavior === 'walk') {
            state.behaviorUntil = now + randomBetween(4000, 8000);
            state.walkTarget = chooseBannerTarget(state);
            state.walkSpeed = randomBetween(34, 72);
            state.walkDuration = state.walkSpeed > 54 ? 420 : 680;
            state.nextMindChangeAt = now + randomBetween(1400, 3600);
            state.petLookX = 0;
            state.petLookY = 0;
            state.mascot.style.setProperty('--cat-walk-duration', `${state.walkDuration}ms`);
            setCatMood('ready', state.mascot);
        } else if (behavior === 'look-around') {
            state.behaviorUntil = now + randomBetween(1500, 3200);
            state.nextLookAt = now;
            state.walkTarget = null;
            setCatMood('ready', state.mascot);
        } else if (behavior === 'lie-down') {
            state.behaviorUntil = now + randomBetween(4500, 10000);
            state.walkTarget = null;
            state.petLookX = 0;
            state.petLookY = 0;
            setCatMood('ready', state.mascot);
        } else if (behavior === 'stretch') {
            state.behaviorUntil = now + randomBetween(1400, 2300);
            state.walkTarget = null;
            state.petLookX = 0;
            state.petLookY = 0;
            setCatMood('ready', state.mascot);
        } else {
            state.behaviorUntil = now + randomBetween(7000, 14000);
            state.walkTarget = null;
            state.petLookX = 0;
            state.petLookY = 0;
            setCatMood('sleepy', state.mascot);
        }
    }

    function updatePetDetails(state, now) {
        if (state.behaviorState !== 'sleep' && now >= state.nextBlinkAt) {
            state.mascot.classList.add('cat-mascot--blink');
            state.blinkingUntil = now + 130;
            state.nextBlinkAt = now + randomBetween(
                reducedMotion.matches ? 5000 : 3000,
                reducedMotion.matches ? 8000 : 6000
            );
        }
        if (state.blinkingUntil && now >= state.blinkingUntil) {
            state.blinkingUntil = 0;
            state.mascot.classList.remove('cat-mascot--blink');
        }

        if (reducedMotion.matches) {
            return;
        }

        if (state.breathingUntil && now >= state.breathingUntil) {
            state.breathingUntil = 0;
            state.mascot.classList.remove('cat-pet--breathing');
        }
        if (now >= state.nextBreathAt) {
            const sleeping = state.behaviorState === 'sleep';
            const breathDuration = sleeping ? randomBetween(1400, 2200) : randomBetween(650, 1050);
            state.mascot.style.setProperty('--cat-breath-duration', `${breathDuration}ms`);
            state.mascot.classList.add('cat-pet--breathing');
            state.breathingUntil = now + breathDuration;
            state.nextBreathAt = now + randomBetween(sleeping ? 4000 : 2100, sleeping ? 7000 : 4400);
        }

        if (state.petActionClass && now >= state.petActionUntil) {
            state.mascot.classList.remove(state.petActionClass);
            state.petActionClass = null;
        }
        if (now >= state.nextMicroActionAt && !state.petActionClass) {
            const actions = state.behaviorState === 'sit'
                ? ['ear', 'tail', 'whisker', 'glance', 'yawn']
                : ['ear', 'tail', 'whisker', 'glance'];
            const action = actions[Math.floor(Math.random() * actions.length)];
            const actionClasses = {
                ear: 'cat-mascot--pet-ear-twitch',
                tail: 'cat-mascot--pet-tail-flick',
                whisker: 'cat-mascot--pet-whisker-twitch',
                glance: 'cat-mascot--pet-glance',
                yawn: 'cat-mascot--yawn',
            };
            state.petActionClass = actionClasses[action];
            state.petActionUntil = now + (action === 'yawn' ? 900 : 650);
            if (action === 'tail') {
                state.mascot.style.setProperty('--cat-tail-flick-duration', `${randomBetween(700, 1250)}ms`);
            }
            state.mascot.classList.add(state.petActionClass);
            if (action === 'glance' && !state.interaction.trackGaze) {
                state.petLookX = randomBetween(-0.55, 0.55);
                state.petLookY = randomBetween(-0.3, 0.3);
            }
            state.nextMicroActionAt = now + randomBetween(3200, 6500);
        }

        if (
            state.behaviorState === 'look-around'
            && !state.interaction.trackGaze
            && now >= state.nextLookAt
        ) {
            state.petLookX = randomBetween(-0.85, 0.85);
            state.petLookY = randomBetween(-0.45, 0.4);
            state.nextLookAt = now + randomBetween(550, 1050);
        } else if (
            !state.interaction.trackGaze
            && state.petActionClass !== 'cat-mascot--pet-glance'
        ) {
            state.petLookX = lerp(state.petLookX, 0, 0.035);
            state.petLookY = lerp(state.petLookY, 0, 0.035);
        }
    }

    function updateBannerBehavior(state, now) {
        if (state.behaviorMode !== 'banner-playful' || !state.characterHome) {
            return;
        }

        const delta = clamp(now - state.lastBehaviorFrameAt, 0, 50);
        state.lastBehaviorFrameAt = now;
        const interactionControlsBehavior = updateBannerInteraction(state, now);
        if (reducedMotion.matches) {
            if (!['sit', 'lie-down', 'sleep'].includes(state.behaviorState)) {
                setBehaviorState(state, 'sit', now);
            }
            updatePetDetails(state, now);
            return;
        }

        if (!interactionControlsBehavior) {
            if (state.behaviorState === 'sit' && now >= state.behaviorUntil) {
                const choice = Math.random();
                setBehaviorState(
                    state,
                    choice < 0.25 ? 'walk'
                        : choice < 0.46 ? 'look-around'
                            : choice < 0.65 ? 'stretch'
                                : 'lie-down',
                    now
                );
            } else if (state.behaviorState === 'walk') {
                if (now >= state.nextMindChangeAt) {
                    if (Math.random() < 0.3) {
                        state.walkTarget = chooseBannerTarget(state);
                    }
                    state.nextMindChangeAt = now + randomBetween(1400, 3600);
                }
                if (now >= state.behaviorUntil) {
                    setBehaviorState(state, 'look-around', now);
                }
            } else if (state.behaviorState === 'look-around' && now >= state.behaviorUntil) {
                setBehaviorState(state, Math.random() < 0.52 ? 'sit' : 'lie-down', now);
            } else if (state.behaviorState === 'stretch' && now >= state.behaviorUntil) {
                setBehaviorState(state, Math.random() < 0.38 ? 'walk' : 'sit', now);
            } else if (state.behaviorState === 'lie-down') {
                if (now >= state.sleepAt) {
                    setBehaviorState(state, 'sleep', now);
                } else if (now >= state.behaviorUntil) {
                    setBehaviorState(state, Math.random() < 0.18 ? 'walk' : 'sit', now);
                }
            } else if (state.behaviorState === 'sleep' && now >= state.behaviorUntil) {
                setBehaviorState(state, 'stretch', now);
            }
        }

        const interaction = state.interaction;
        let target = null;
        if (
            ['approach', 'stalk', 'play'].includes(interaction.mode)
            && interaction.pointer
            && getBannerPointerDistance(state, interaction.pointer) <= 160
        ) {
            const clearance = interaction.mode === 'stalk'
                ? state.characterSize.width * 0.72
                : interaction.mode === 'play'
                    ? state.characterSize.width * 0.18
                    : state.characterSize.width * 0.42;
            target = getBannerPointerTarget(state, interaction.pointer, clearance);
            state.walkTarget = target;

            if (
                ['approach', 'stalk'].includes(interaction.mode)
                && Math.hypot(
                    target.x - state.behaviorPosition.x,
                    target.y - state.behaviorPosition.y
                ) < 5
            ) {
                interaction.mode = 'watch';
                interaction.maxUntil = now + randomBetween(1800, 3000);
                state.mascot.classList.remove('cat-mascot--pet-stalking');
                setBehaviorState(state, 'look-around', now);
            }
        } else if (interaction.mode === 'hide') {
            target = interaction.hideOffset;
        } else if (interaction.mode === 'pop-out' || interaction.mode === 'return') {
            target = interaction.homeTarget;
        } else if (!interactionControlsBehavior && state.behaviorState === 'walk') {
            target = state.walkTarget;
        }

        let targetVelocity = { x: 0, y: 0 };
        if (target) {
            const dx = target.x - state.behaviorPosition.x;
            const dy = target.y - state.behaviorPosition.y;
            const distance = Math.hypot(dx, dy);
            if (distance < 3) {
                if (!interactionControlsBehavior && state.behaviorState === 'walk') {
                    state.walkTarget = chooseBannerTarget(state);
                }
            } else {
                targetVelocity = {
                    x: (dx / distance) * state.walkSpeed,
                    y: (dy / distance) * state.walkSpeed,
                };
                if (Math.abs(dx) > 1) {
                    state.mascot.dataset.catWalkDirection = dx < 0 ? 'left' : 'right';
                }
            }
        }

        const acceleration = Math.min(1, delta / 420);
        state.behaviorVelocity.x = lerp(state.behaviorVelocity.x, targetVelocity.x, acceleration);
        state.behaviorVelocity.y = lerp(state.behaviorVelocity.y, targetVelocity.y, acceleration);
        const limits = { ...state.behaviorLimits };
        if (
            ['hide', 'pop-out'].includes(interaction.mode)
            && interaction.hideOffset
        ) {
            limits.minX = Math.min(limits.minX, interaction.hideOffset.x);
            limits.maxX = Math.max(limits.maxX, interaction.hideOffset.x);
            limits.minY = Math.min(limits.minY, interaction.hideOffset.y);
            limits.maxY = Math.max(limits.maxY, interaction.hideOffset.y);
        } else if (
            interaction.mode === 'return'
            && interaction.hideOffset
            && (
                state.behaviorPosition.x < limits.minX
                || state.behaviorPosition.x > limits.maxX
                || state.behaviorPosition.y < limits.minY
                || state.behaviorPosition.y > limits.maxY
            )
        ) {
            limits.minX = Math.min(limits.minX, interaction.hideOffset.x);
            limits.maxX = Math.max(limits.maxX, interaction.hideOffset.x);
            limits.minY = Math.min(limits.minY, interaction.hideOffset.y);
            limits.maxY = Math.max(limits.maxY, interaction.hideOffset.y);
        }
        state.behaviorPosition.x = clamp(
            state.behaviorPosition.x + state.behaviorVelocity.x * delta / 1000,
            limits.minX,
            limits.maxX
        );
        state.behaviorPosition.y = clamp(
            state.behaviorPosition.y + state.behaviorVelocity.y * delta / 1000,
            limits.minY,
            limits.maxY
        );
        state.character.style.setProperty('--cat-behavior-x', `${state.behaviorPosition.x.toFixed(2)}px`);
        state.character.style.setProperty('--cat-behavior-y', `${state.behaviorPosition.y.toFixed(2)}px`);
        state.bounds = {
            left: state.characterHome.left + state.behaviorPosition.x,
            top: state.characterHome.top + state.behaviorPosition.y,
            width: state.characterSize.width,
            height: state.characterSize.height,
        };

        const distanceToHome = Math.hypot(
            state.behaviorPosition.x - interaction.homeTarget.x,
            state.behaviorPosition.y - interaction.homeTarget.y
        );
        if (interaction.mode === 'hide') {
            const distanceToHide = Math.hypot(
                state.behaviorPosition.x - interaction.hideOffset.x,
                state.behaviorPosition.y - interaction.hideOffset.y
            );
            if (distanceToHide < 4 && now >= interaction.hideUntil) {
                if (interaction.trackGaze && now - interaction.lastMoveAt <= 3000) {
                    interaction.mode = 'pop-out';
                    state.mascot.classList.remove('cat-mascot--pet-hiding');
                    state.mascot.classList.add('cat-mascot--pet-pop-out');
                    setBehaviorState(state, 'walk', now);
                    state.walkSpeed = randomBetween(48, 62);
                } else {
                    beginBannerReturn(state, now);
                }
            }
        } else if (
            ['pop-out', 'return'].includes(interaction.mode)
            && distanceToHome < 4
            && Math.hypot(state.behaviorVelocity.x, state.behaviorVelocity.y) < 14
        ) {
            if (
                interaction.mode === 'pop-out'
                && interaction.trackGaze
                && now - interaction.lastMoveAt <= 3000
            ) {
                interaction.mode = 'watch';
                interaction.maxUntil = now + randomBetween(1500, 2500);
                state.mascot.classList.remove('cat-mascot--pet-pop-out');
                setBehaviorState(state, 'look-around', now);
            } else {
                finishBannerInteraction(state, now);
            }
        }

        updatePetDetails(state, now);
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
            behaviorState: 'sit',
            behaviorSince: 0,
            behaviorUntil: 0,
            behaviorPosition: { x: 0, y: 0 },
            behaviorVelocity: { x: 0, y: 0 },
            interaction: {
                mode: null,
                pointer: null,
                lastMoveAt: 0,
                lastEngagedAt: 0,
                startedAt: 0,
                until: 0,
                maxUntil: 0,
                hideUntil: 0,
                hideEdge: null,
                hideOffset: null,
                homeTarget: { x: 0, y: 0 },
                resumeBehavior: null,
                trackGaze: false,
                outOfRangeSince: 0,
                ignoreUntilMove: false,
                playAt: 0,
                swatUntil: 0,
                swatSide: null,
            },
            walkTarget: null,
            walkSpeed: 0,
            walkDuration: 0,
            nextMindChangeAt: 0,
            lastBehaviorFrameAt: 0,
            lastActivityAt: 0,
            sleepAt: 0,
            nextBlinkAt: 0,
            blinkingUntil: 0,
            nextBreathAt: 0,
            breathingUntil: 0,
            nextMicroActionAt: 0,
            petActionClass: null,
            petActionUntil: 0,
            nextLookAt: 0,
            petLookX: 0,
            petLookY: 0,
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
            const gaze = isSleepy
                ? { x: 0, y: 0, closeness: 0 }
                : state.behaviorMode === 'banner-playful'
                    ? { x: state.petLookX || 0, y: state.petLookY || 0, closeness: 0 }
                    : getGazeTarget(state, now);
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
            || state.behaviorMode === 'banner-playful'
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
                state.lastActivityAt += pausedFor;
                state.sleepAt += pausedFor;
                state.nextBlinkAt += pausedFor;
                state.nextBreathAt += pausedFor;
                state.nextMicroActionAt += pausedFor;
                state.nextLookAt += pausedFor;
                state.nextMindChangeAt += pausedFor;
                state.blinkingUntil += pausedFor;
                state.breathingUntil += pausedFor;
                state.petActionUntil += pausedFor;
                state.lastBehaviorFrameAt = performance.now();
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
        name = name.toLowerCase().replace(/_/g, '-');
        name = behaviorAliases[name] || name;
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
        }, { passive: true });

        targetMascot.addEventListener('pointerleave', (event) => {
            if (event.pointerType !== 'touch') {
                targetShell.classList.remove('is-hovered');
            }
        }, { passive: true });

        targetMascot.addEventListener('pointerdown', (event) => {
            if (event.pointerType === 'touch' && !reducedMotion.matches) {
                targetShell.classList.add('is-hovered');
                window.clearTimeout(state.touchHoverTimer);
                state.touchHoverTimer = window.setTimeout(() => {
                    targetShell.classList.remove('is-hovered');
                }, 900);
            }
        }, { passive: true });

        targetMascot.addEventListener('click', () => {
            if (state.behaviorMode === 'banner-playful') {
                if (!['click', 'return'].includes(state.interaction.mode)) {
                    state.interaction.resumeBehavior = state.behaviorState === 'walk'
                        ? 'sit'
                        : state.behaviorState;
                }
                state.interaction.mode = 'click';
                state.interaction.trackGaze = false;
                state.interaction.until = performance.now() + 1200;
                clearBannerInteractionClasses(state);
                setBehaviorState(state, 'sit');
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
            || state.behaviorMode === 'banner-playful'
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
            if (state.behaviorMode === 'banner-playful') {
                const now = performance.now();
                state.lastActivityAt = now;
                state.sleepAt = now + randomBetween(15000, 20000);
                return;
            }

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
        const now = performance.now();
        if (event.pointerType === 'touch') {
            touchPointerIsDown = true;
            touchReturnAt = 0;
        }

        trackingStates.forEach((state) => {
            state.focusPoint = null;
            clearAmbientGlance(state);
            triggerScratch(state, pointerPoint);
            if (state.behaviorMode === 'banner-playful') {
                const interaction = state.interaction;
                const moved = !interaction.pointer
                    || Math.hypot(
                        pointerPoint.x - interaction.pointer.x,
                        pointerPoint.y - interaction.pointer.y
                    ) > 3;
                interaction.pointer = { ...pointerPoint };
                if (moved) {
                    interaction.lastMoveAt = now;
                    interaction.ignoreUntilMove = false;
                } else if (event.type === 'pointerdown') {
                    interaction.lastMoveAt = now;
                }
            }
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
            trackingStates.forEach((state) => {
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
            if (state.behaviorMode === 'banner-playful') {
                state.interaction.pointer = null;
                state.interaction.outOfRangeSince = performance.now();
            }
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
                    state.behaviorPosition = { x: 0, y: 0 };
                    state.behaviorVelocity = { x: 0, y: 0 };
                    state.character.style.setProperty('--cat-behavior-x', '0px');
                    state.character.style.setProperty('--cat-behavior-y', '0px');
                    setBehaviorState(state, 'sit');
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
                setBehaviorState(state, 'sit');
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
