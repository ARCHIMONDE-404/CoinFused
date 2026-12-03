<!DOCTYPE html>
<html class="no-js landing-root" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Coinfused') }}</title>
    <x-theme-bootstrap />
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600|plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="landing-page antialiased">
    <div class="fixed right-4 top-4 z-50">
        <x-theme-toggle />
    </div>
    <nav class="landing-section-nav" aria-label="Page sections">
        <a href="#home" aria-label="Home" aria-current="location"><span></span></a>
        <a href="#features" aria-label="Features"><span></span></a>
        <a href="#how-it-works" aria-label="How it works"><span></span></a>
        <a href="#mascot" aria-label="The cat is the interface"><span></span></a>
        <a href="#preview" aria-label="Try the demo"><span></span></a>
        <a href="#get-started" aria-label="Get started"><span></span></a>
    </nav>

    <main class="landing-shell landing-viewport" data-section-viewport>
        <div class="landing-track" data-section-track>
        <section class="landing-card landing-section" id="home" data-landing-section aria-label="Welcome to Coinfused">
            <div class="landing-copy">
                <x-coinfused-logo size="lg" class="landing-brand" />

                <p class="landing-pill">Your money, minus the mystery.</p>

                <h1 class="landing-title">
                    Track your monthly money, expenses, income, and savings in one cozy place.
                </h1>

                <p class="landing-description">
                    Built for computers and mobile devices so your personal financial records stay organized and easy to review anytime.
                </p>

                <div class="landing-actions">
                    <a href="{{ route('login') }}" class="landing-button landing-button-primary" data-cat-target="login">
                        Log In
                    </a>
                    <a href="{{ route('register') }}" class="landing-button landing-button-secondary" data-cat-target="register">
                        Create an Account
                    </a>
                </div>
            </div>

            <aside class="landing-showcase" aria-label="Simple personal expense tracking">
                <div class="landing-artwork">
                    <div class="floating-card floating-card-groceries" data-cat-card data-cat-reaction="overspent">
                        <span class="floating-card-icon" aria-hidden="true">−</span>
                        <span class="floating-card-label">Groceries</span>
                        <strong>-₱450</strong>
                    </div>

                    <div class="floating-card floating-card-salary" data-cat-card data-cat-reaction="happy">
                        <span class="floating-card-icon" aria-hidden="true">+</span>
                        <span class="floating-card-label">Salary</span>
                        <strong>+₱15,000</strong>
                    </div>

                    <div class="floating-card floating-card-savings" data-cat-card data-cat-reaction="saved">
                        <span class="floating-card-icon" aria-hidden="true">✦</span>
                        <span class="floating-card-label">Savings goal</span>
                        <strong>72%</strong>
                    </div>

                    <div class="landing-cat-wrap cat-mascot-shell">
                        <svg
                            class="landing-cat cat-mascot"
                            viewBox="0 0 220 230"
                            role="button"
                            aria-label="Coinfused cat mascot, currently ready"
                            data-cat-mood="ready"
                            tabindex="0"
                            focusable="true"
                        >
                            <g class="cat-mascot__idle">
                                <g class="cat-mascot__tail">
                                    <path d="M151 145C174 151 188 139 185 121C183 109 192 103 199 111C208 122 201 148 187 162C176 173 162 174 151 166" fill="none" stroke="#231B2E" stroke-width="12" stroke-linecap="round" />
                                </g>

                                <ellipse cx="110" cy="132" rx="60" ry="52" fill="#231B2E" />

                                <g class="cat-mascot__head">
                                    <g class="cat-mascot__ears">
                                        <g class="cat-mascot__ear cat-mascot__ear--left">
                                            <path d="M65 70L54 25C53 19 59 16 64 20L96 43L65 70Z" fill="#231B2E" />
                                            <path d="M66 59L60 29L84 46L66 59Z" fill="#F7A8C4" />
                                        </g>
                                        <g class="cat-mascot__ear cat-mascot__ear--right">
                                            <path d="M155 70L166 25C167 19 161 16 156 20L124 43L155 70Z" fill="#231B2E" />
                                            <path d="M154 59L160 29L136 46L154 59Z" fill="#F7A8C4" />
                                        </g>
                                    </g>

                                    <ellipse class="cat-mascot__head-shape" cx="110" cy="83" rx="52" ry="45" fill="#231B2E" />

                                    <g class="cat-mascot__eyes">
                                        <ellipse cx="88" cy="78" rx="7" ry="8" fill="#FFFFFF" />
                                        <ellipse cx="132" cy="78" rx="7" ry="8" fill="#FFFFFF" />
                                    </g>

                                    <g class="cat-mascot__pupils">
                                        <circle cx="89" cy="78" r="3.3" fill="#231B2E" />
                                        <circle cx="133" cy="78" r="3.3" fill="#231B2E" />
                                        <circle cx="90" cy="76.5" r="1.1" fill="#FFFFFF" />
                                        <circle cx="134" cy="76.5" r="1.1" fill="#FFFFFF" />
                                    </g>

                                    <g class="cat-mascot__eyelids">
                                        <ellipse cx="88" cy="78" rx="7.5" ry="8.5" fill="#231B2E" />
                                        <ellipse cx="132" cy="78" rx="7.5" ry="8.5" fill="#231B2E" />
                                    </g>

                                    <g class="cat-mascot__sleepy-eyes" fill="none" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round">
                                        <path d="M80 78Q88 84 96 78" />
                                        <path d="M124 78Q132 84 140 78" />
                                    </g>

                                    <g class="cat-mascot__happy-eyes" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round">
                                        <path d="M80 80Q88 67 96 80" />
                                        <path d="M124 80Q132 67 140 80" />
                                    </g>

                                    <g class="cat-mascot__sparkle-eyes" fill="#FDE68A">
                                        <path d="M88 68L90.5 76L98 78.5L90.5 81L88 89L85.5 81L78 78.5L85.5 76Z" />
                                        <path d="M132 68L134.5 76L142 78.5L134.5 81L132 89L129.5 81L122 78.5L129.5 76Z" />
                                    </g>

                                    <g class="cat-mascot__worried-eyes" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round">
                                        <path d="M79 70Q87 73 95 70" />
                                        <path d="M125 70Q133 73 141 70" />
                                    </g>

                                    <g class="cat-mascot__wink-eye" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round">
                                        <path d="M80 77Q88 83 96 77" />
                                    </g>

                                    <g class="cat-mascot__blush">
                                        <ellipse cx="74" cy="95" rx="7" ry="3.5" fill="#F48FB1" fill-opacity="0.72" />
                                        <ellipse cx="146" cy="95" rx="7" ry="3.5" fill="#F48FB1" fill-opacity="0.72" />
                                    </g>

                                    <g class="cat-mascot__mouth">
                                        <path class="cat-mascot__mouth-neutral" d="M101 99C103 104 108 104 110 99C112 104 117 104 119 99" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                                        <path class="cat-mascot__smile" d="M100 98C103 107 108 109 110 101C112 109 117 107 120 98" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" />
                                        <path class="cat-mascot__mouth-worried" d="M102 106Q110 97 118 106" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" />
                                        <path class="cat-mascot__mouth-sleepy" d="M106 102Q110 100 114 102" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" />
                                    </g>

                                    <path d="M110 91L106 88L114 88Z" fill="#F7A8C4" />

                                    <g class="cat-mascot__counting-numbers" fill="#6D4BB3" font-family="sans-serif" font-size="8" font-weight="700">
                                        <text class="cat-mascot__number cat-mascot__number--one" x="61" y="137">+1</text>
                                        <text class="cat-mascot__number cat-mascot__number--two" x="157" y="128">+2</text>
                                        <text class="cat-mascot__number cat-mascot__number--three" x="71" y="116">₱</text>
                                    </g>

                                    <g class="cat-mascot__whiskers" fill="none" stroke="#5B4B75" stroke-width="1.8" stroke-linecap="round">
                                        <path d="M52 88L69 91M50 97L68 97M53 106L70 102" />
                                        <path d="M168 91L185 88M170 97L188 97M168 102L187 106" />
                                    </g>
                                </g>

                                <g class="cat-mascot__gold-coin">
                                    <g class="cat-mascot__coin-spin">
                                        <circle cx="110" cy="166" r="32" fill="#F6C453" stroke="#E0A526" stroke-width="3" />
                                        <circle cx="110" cy="166" r="25" fill="#FCD36A" />
                                        <ellipse cx="110" cy="172" rx="8.5" ry="6.5" fill="#D99B26" />
                                        <circle cx="101" cy="162" r="3.2" fill="#D99B26" />
                                        <circle cx="107" cy="158" r="3.2" fill="#D99B26" />
                                        <circle cx="113" cy="158" r="3.2" fill="#D99B26" />
                                        <circle cx="119" cy="162" r="3.2" fill="#D99B26" />
                                    </g>
                                    <path class="cat-mascot__coin-shine" d="M91 150A27 27 0 0 1 124 143L91 179Z" fill="#FFFFFF" />
                                </g>

                                <g class="cat-mascot__saved-coins" fill="#F6C453" stroke="#D99B26" stroke-width="1.5">
                                    <g class="cat-mascot__saved-coin cat-mascot__saved-coin--one">
                                        <circle cx="67" cy="119" r="7" />
                                        <path d="M65 119H69M67 117V121" stroke="#9A6B18" stroke-linecap="round" />
                                    </g>
                                    <g class="cat-mascot__saved-coin cat-mascot__saved-coin--two">
                                        <circle cx="154" cy="112" r="6" />
                                        <path d="M152 112H156M154 110V114" stroke="#9A6B18" stroke-linecap="round" />
                                    </g>
                                </g>

                                <path class="cat-mascot__sweat" d="M168 78C168 78 162 86 162 90A6 6 0 0 0 174 90C174 86 168 78 168 78Z" fill="#8ED8F4" />

                                <g class="cat-mascot__sleepy-zs" fill="#6D4BB3" font-family="sans-serif" font-weight="800">
                                    <text class="cat-mascot__sleepy-z cat-mascot__sleepy-z--one" x="166" y="52" font-size="10">z</text>
                                    <text class="cat-mascot__sleepy-z cat-mascot__sleepy-z--two" x="177" y="41" font-size="13">z</text>
                                    <text class="cat-mascot__sleepy-z cat-mascot__sleepy-z--three" x="190" y="27" font-size="16">z</text>
                                </g>

                                <g class="cat-mascot__reaction-heart" fill="#E875A4">
                                    <path d="M180 87C178 83 171 84 171 90C171 96 180 101 180 101C180 101 189 96 189 90C189 84 182 83 180 87Z" />
                                </g>

                                <g class="cat-mascot__reaction-sparkles" fill="#FDE68A">
                                    <path d="M179 83L182 92L191 95L182 98L179 107L176 98L167 95L176 92Z" />
                                    <path d="M54 111L56 117L62 119L56 121L54 127L52 121L46 119L52 117Z" />
                                </g>

                                <g class="cat-mascot__paws">
                                    <g class="cat-mascot__paw cat-mascot__paw--wave">
                                        <ellipse cx="79" cy="162" rx="11" ry="8" fill="#231B2E" stroke="#3B2E52" stroke-width="1.5" />
                                        <ellipse cx="79" cy="162" rx="4" ry="2.5" fill="#F7A8C4" />
                                    </g>
                                    <g class="cat-mascot__paw">
                                        <ellipse cx="141" cy="162" rx="11" ry="8" fill="#231B2E" stroke="#3B2E52" stroke-width="1.5" />
                                        <ellipse cx="141" cy="162" rx="4" ry="2.5" fill="#F7A8C4" />
                                    </g>
                                </g>

                                <g class="cat-mascot__hearts" fill="#5D3CB8">
                                    <path class="cat-mascot__heart cat-mascot__heart--one" d="M31 67C29 63 22 64 22 70C22 76 31 81 31 81C31 81 40 76 40 70C40 64 33 63 31 67Z" />
                                    <path class="cat-mascot__heart cat-mascot__heart--two" d="M190 60C188 56 181 57 181 63C181 69 190 74 190 74C190 74 199 69 199 63C199 57 192 56 190 60Z" />
                                    <path class="cat-mascot__heart cat-mascot__heart--three" d="M199 101C197 97 190 98 190 104C190 110 199 115 199 115C199 115 208 110 208 104C208 98 201 97 199 101Z" fill="#724FD6" />
                                    <path class="cat-mascot__pop-heart" d="M161 44C159 40 152 41 152 47C152 53 161 58 161 58C161 58 170 53 170 47C170 41 163 40 161 44Z" />
                                </g>
                            </g>
                        </svg>
                        <span class="cat-mascot__meow" role="status" aria-live="polite"></span>
                        <span class="cat-mascot__mood-bubble" aria-hidden="true">...</span>
                    </div>
                </div>

                <div class="landing-caption">
                    <p class="landing-caption-title">Track, organize, be in control!</p>
                    <p class="landing-caption-subtitle">Simple personal expense tracking by Group 2</p>
                </div>
            </aside>
        </section>

        <section class="landing-extra landing-features landing-section" id="features" data-landing-section aria-labelledby="features-title">
            <header class="landing-section-heading" data-landing-reveal>
                <p class="landing-section-kicker">A little clarity, every day</p>
                <h2 id="features-title">One cozy place. Three jobs.</h2>
                <p>Everything you need to feel more at home with your money.</p>
            </header>

            <div class="landing-feature-grid">
                <article class="landing-feature-card" data-landing-reveal>
                    <div class="landing-feature-card-top">
                        <p class="landing-feature-label">01 · Expenses</p>
                        <span class="landing-feature-icon" aria-hidden="true">−</span>
                    </div>
                    <h3>Expenses</h3>
                    <p class="landing-feature-copy">A clear, cozy list of what you spent.</p>

                    <ul class="sample-transactions" aria-label="Sample expenses">
                        <li>
                            <span class="transaction-name">Market groceries <span class="category-chip">Food</span></span>
                            <strong>-₱450</strong>
                        </li>
                        <li>
                            <span class="transaction-name">Coffee with friends <span class="category-chip">Dining</span></span>
                            <strong>-₱180</strong>
                        </li>
                        <li>
                            <span class="transaction-name">Jeepney fare <span class="category-chip">Travel</span></span>
                            <strong>-₱60</strong>
                        </li>
                    </ul>
                    <p class="sample-data-note">A sample month, made simple</p>
                </article>

                <article class="landing-feature-card" data-landing-reveal>
                    <div class="landing-feature-card-top">
                        <p class="landing-feature-label">02 · Income &amp; Savings</p>
                        <span class="landing-feature-icon landing-feature-icon-gold" aria-hidden="true">✦</span>
                    </div>
                    <h3>Income &amp; Savings</h3>
                    <p class="landing-feature-copy">Watch your savings goal get closer, one step at a time.</p>

                    <div class="goal-summary">
                        <div>
                            <span class="goal-label">Emergency fund</span>
                            <strong>₱7,200 <span>of ₱10,000</span></strong>
                        </div>
                        <span class="goal-percent">72%</span>
                    </div>
                    <div class="feature-progress-track" role="progressbar" aria-label="Sample emergency fund progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="72">
                        <span class="feature-progress-fill" style="--progress: 0.72"></span>
                    </div>
                    <div class="income-note"><span class="income-note-dot" aria-hidden="true"></span>Sample income this month <strong>+₱15,000</strong></div>
                </article>

                <article class="landing-feature-card landing-feature-card-reports" data-landing-reveal>
                    <div class="landing-feature-card-top">
                        <p class="landing-feature-label">03 · Monthly Reports</p>
                        <span class="landing-feature-icon" aria-hidden="true">▥</span>
                    </div>
                    <h3>Monthly Reports</h3>
                    <p class="landing-feature-copy">Spot the patterns and celebrate your progress.</p>

                    @php
                        $reportLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                        $reportHeights = [0.42, 0.58, 0.48, 0.72, 0.56, 0.84, 0.62, 0.76, 0.5, 0.68, 0.8, 0.61];
                    @endphp
                    <div class="report-chart" role="img" aria-label="Sample monthly report. The current month is highlighted.">
                        <div class="report-bars">
                            @foreach ($reportLabels as $index => $month)
                                <div class="report-month{{ now()->month === $index + 1 ? ' is-current' : '' }}" data-report-month="{{ $index + 1 }}">
                                    <span class="report-bar"><span class="report-bar-fill" style="--bar-height: {{ $reportHeights[$index] }}; --bar-delay: {{ $index * 35 }}ms"></span></span>
                                    <span class="report-month-label">{{ $month }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <p class="report-current-note">Current month <strong data-current-month>{{ now()->format('F') }}</strong></p>
                </article>
            </div>
        </section>

        <section class="landing-extra landing-how landing-section" id="how-it-works" data-landing-section aria-labelledby="how-title">
            <header class="landing-section-heading" data-landing-reveal>
                <p class="landing-section-kicker">Four little steps</p>
                <h2 id="how-title">How it works</h2>
                <p>From your first entry to a goal worth celebrating.</p>
            </header>

            <div class="landing-how-layout" data-landing-reveal>
                <ol class="landing-step-list" aria-label="How Coinfused works">
                    <li>
                        <button class="landing-step is-active" type="button" data-landing-step="0" aria-current="step">
                            <span class="landing-step-number">01</span>
                            <span class="landing-step-copy">
                                <strong>Create an account</strong>
                                <span>Start with a simple account of your own.</span>
                            </span>
                            <span class="landing-step-arrow" aria-hidden="true">↗</span>
                        </button>
                    </li>
                    <li>
                        <button class="landing-step" type="button" data-landing-step="1">
                            <span class="landing-step-number">02</span>
                            <span class="landing-step-copy">
                                <strong>Add a transaction</strong>
                                <span>Log an expense or income as it happens.</span>
                            </span>
                            <span class="landing-step-arrow" aria-hidden="true">↗</span>
                        </button>
                    </li>
                    <li>
                        <button class="landing-step" type="button" data-landing-step="2">
                            <span class="landing-step-number">03</span>
                            <span class="landing-step-copy">
                                <strong>See your month at a glance</strong>
                                <span>Understand what came in and went out.</span>
                            </span>
                            <span class="landing-step-arrow" aria-hidden="true">↗</span>
                        </button>
                    </li>
                    <li>
                        <button class="landing-step" type="button" data-landing-step="3">
                            <span class="landing-step-number">04</span>
                            <span class="landing-step-copy">
                                <strong>Reach your savings goal</strong>
                                <span>Keep going and enjoy the little wins.</span>
                            </span>
                            <span class="landing-step-arrow" aria-hidden="true">↗</span>
                        </button>
                    </li>
                </ol>

                <aside class="landing-step-mock" data-step-mock data-landing-reveal aria-label="Sample Coinfused app preview" aria-live="polite" aria-atomic="true">
                    <div class="mock-window">
                        <div class="mock-window-top">
                            <div class="mock-window-dots" role="group" aria-label="How it works steps">
                                <button type="button" data-landing-indicator="0" class="is-active" aria-label="Step 1: Create an account" aria-pressed="true"></button>
                                <button type="button" data-landing-indicator="1" aria-label="Step 2: Add a transaction" aria-pressed="false"></button>
                                <button type="button" data-landing-indicator="2" aria-label="Step 3: See your month at a glance" aria-pressed="false"></button>
                                <button type="button" data-landing-indicator="3" aria-label="Step 4: Reach your savings goal" aria-pressed="false"></button>
                            </div>
                            <span class="mock-window-brand">Coinfused <span aria-hidden="true">✦</span></span>
                        </div>
                        <div class="mock-window-content">
                            <p class="mock-step-label" data-mock-label>STEP 1 · GET STARTED</p>
                            <h3 data-mock-title>A fresh start, made simple.</h3>
                            <p class="mock-step-description" data-mock-description>Your personal money space is ready when you are.</p>

                            <div class="mock-stat-grid">
                                <div class="mock-stat">
                                    <span data-mock-first-label>Profile</span>
                                    <strong data-mock-first-value>Ready</strong>
                                </div>
                                <div class="mock-stat">
                                    <span data-mock-second-label>Plan</span>
                                    <strong data-mock-second-value>Monthly</strong>
                                </div>
                            </div>

                            <div class="mock-progress-heading">
                                <span data-mock-progress-label>Setup progress</span>
                                <strong data-mock-progress-value>25%</strong>
                            </div>
                            <div class="mock-progress-track" aria-hidden="true">
                                <span class="mock-progress-fill" data-mock-progress-fill style="--progress: 0.25"></span>
                            </div>
                            <p class="mock-sample-caption">Preview only · sample data</p>
                        </div>
                    </div>
                </aside>
            </div>
        </section>

        <section class="landing-extra landing-mascot landing-section" id="mascot" data-landing-section aria-labelledby="mascot-title">
            <header class="landing-section-heading" data-landing-reveal>
                <p class="landing-section-kicker">A little personality, a lot of clarity</p>
                <h2 id="mascot-title">The cat is the interface</h2>
                <p>Pick a mood and see how your friendly money companion feels.</p>
            </header>

            <div class="mascot-demo-layout" data-landing-reveal>
                <svg class="mascot-icon-definitions" aria-hidden="true" focusable="false">
                    <symbol id="mascot-cat-face-icon" viewBox="0 0 24 24">
                        <path d="M4 8 3 2.5 9 5.2a9 9 0 0 1 6 0L21 2.5 20 8a9 9 0 1 1-16 0Z" fill="#30234b" />
                        <path d="M5.2 7.1 4.2 4.2 7.6 5.6ZM18.8 7.1l1-2.9-3.4 1.4Z" fill="#f3a5c1" />
                        <ellipse cx="9" cy="11" rx="1" ry="1.5" fill="#fff" />
                        <ellipse cx="15" cy="11" rx="1" ry="1.5" fill="#fff" />
                        <path d="m11 14 1-1 1 1-1 1Z" fill="#f3a5c1" />
                        <path d="M10 15.5q2 2 4 0" fill="none" stroke="#fff" stroke-linecap="round" stroke-width="1" />
                    </symbol>
                </svg>

                <div class="mascot-mood-picker" role="group" aria-label="Choose a cat mood">
                    <button class="mascot-mood-button is-active" type="button" data-preview-mood="ready" aria-pressed="true">
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#mascot-cat-face-icon" /></svg>
                        <span>Ready</span>
                    </button>
                    <button class="mascot-mood-button" type="button" data-preview-mood="counting" aria-pressed="false">
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#mascot-cat-face-icon" /></svg>
                        <span>Counting</span>
                    </button>
                    <button class="mascot-mood-button" type="button" data-preview-mood="thinking" aria-pressed="false">
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#mascot-cat-face-icon" /></svg>
                        <span>Thinking</span>
                    </button>
                    <button class="mascot-mood-button" type="button" data-preview-mood="saved" aria-pressed="false">
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#mascot-cat-face-icon" /></svg>
                        <span>Saved</span>
                    </button>
                    <button class="mascot-mood-button" type="button" data-preview-mood="overspent" aria-pressed="false">
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#mascot-cat-face-icon" /></svg>
                        <span>Overspent</span>
                    </button>
                    <button class="mascot-mood-button" type="button" data-preview-mood="happy" aria-pressed="false">
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#mascot-cat-face-icon" /></svg>
                        <span>Happy</span>
                    </button>
                    <button class="mascot-mood-button" type="button" data-preview-mood="sleepy" aria-pressed="false">
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#mascot-cat-face-icon" /></svg>
                        <span>Sleepy</span>
                    </button>
                </div>

                <article class="mascot-preview-card">
                    <div class="mascot-preview-cat-stage" data-mood-cat-stage aria-label="Cat mood preview"></div>
                    <div class="mascot-preview-copy">
                        <p class="mascot-preview-kicker">Currently feeling</p>
                        <h3 data-preview-mood-name>Ready</h3>
                        <p data-preview-mood-meaning>Ready: here to help you feel good about your money.</p>
                    </div>
                </article>
            </div>
        </section>

        <section class="landing-extra landing-demo landing-section" id="preview" data-landing-section aria-labelledby="demo-title">
            <header class="landing-section-heading" data-landing-reveal>
                <p class="landing-section-kicker">Your money, your rules</p>
                <h2 id="demo-title">Try it before you sign up</h2>
                <p>Add a pretend transaction and watch your month take shape.</p>
            </header>

            <div class="landing-demo-layout" data-landing-reveal>
                <form class="demo-form-card" data-demo-form>
                    <div class="demo-form-field">
                        <label for="demo-amount">Amount</label>
                        <div class="demo-amount-input">
                            <span aria-hidden="true">₱</span>
                            <input id="demo-amount" name="amount" type="number" min="0.01" step="0.01" inputmode="decimal" placeholder="0.00" required>
                        </div>
                    </div>

                    <div class="demo-form-field">
                        <label for="demo-category">Category</label>
                        <select id="demo-category" name="category" required>
                            <option value="Groceries">Groceries</option>
                            <option value="Bills">Bills</option>
                            <option value="Transport">Transport</option>
                            <option value="Savings">Savings</option>
                            <option value="Salary">Salary</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <fieldset class="demo-type-field">
                        <legend>Income or expense</legend>
                        <label class="demo-type-option">
                            <input type="radio" name="type" value="expense" checked>
                            <span>Expense</span>
                        </label>
                        <label class="demo-type-option">
                            <input type="radio" name="type" value="income">
                            <span>Income</span>
                        </label>
                    </fieldset>

                    <button class="landing-button landing-button-primary demo-add-button" type="submit">Add</button>
                    <p class="demo-form-message" data-demo-message role="status" aria-live="polite"></p>
                </form>

                <aside class="demo-summary-card" aria-label="Demo summary">
                    <div class="demo-summary-heading">
                        <div>
                            <p class="demo-summary-kicker">This month</p>
                            <h3>Your snapshot</h3>
                        </div>
                        <span class="demo-summary-mark" aria-hidden="true">✦</span>
                    </div>

                    <dl class="demo-summary-grid">
                        <div class="demo-summary-stat">
                            <dt>Income</dt>
                            <dd data-demo-income aria-live="polite">₱0.00</dd>
                        </div>
                        <div class="demo-summary-stat">
                            <dt>Expenses</dt>
                            <dd data-demo-expenses aria-live="polite">₱0.00</dd>
                        </div>
                        <div class="demo-summary-stat demo-summary-balance">
                            <dt>Balance</dt>
                            <dd data-demo-balance aria-live="polite">₱0.00</dd>
                        </div>
                    </dl>

                    <div class="demo-recent">
                        <h4>Recent demo entries</h4>
                        <ul data-demo-transactions aria-label="Recent demo transactions"></ul>
                    </div>
                    <p class="demo-only-note">Demo only. Create an account to save your records.</p>
                </aside>
            </div>
        </section>

        <section class="landing-final-section landing-section" id="get-started" data-landing-section aria-label="Get started">
            <section class="landing-cta-band" aria-labelledby="landing-cta-title" data-landing-reveal>
                <div class="landing-cta-copy">
                    <p class="landing-cta-kicker">Your next chapter starts here</p>
                    <h2 id="landing-cta-title">Ready to un-confuse your money?</h2>
                    <p>Make room for a calmer, clearer money routine.</p>
                </div>
                <div class="landing-cta-actions">
                    <a class="landing-button landing-button-cta-primary" href="{{ route('register') }}">Create an Account</a>
                    <a class="landing-button landing-button-cta-secondary" href="{{ route('login') }}">Log In</a>
                </div>
            </section>

            <footer class="landing-footer">
                <div class="landing-footer-brand">
                    <x-coinfused-logo size="md" class="landing-footer-logo" />
                    <p>Your money, minus the mystery.</p>
                </div>
                <nav class="landing-footer-links" aria-label="Account links">
                    <a href="{{ route('login') }}">Log In</a>
                    <a href="{{ route('register') }}">Create an Account</a>
                </nav>
                <div class="landing-footer-meta">
                    <p>Simple personal expense tracking by Group 2</p>
                    <p>&copy; {{ now()->year }} Coinfused</p>
                </div>
            </footer>
        </section>
        </div>
    </main>
</body>
</html>
