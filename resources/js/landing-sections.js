const revealTargets = document.querySelectorAll('[data-landing-reveal]');
const stepButtons = [...document.querySelectorAll('[data-landing-step]')];
const stepIndicators = [...document.querySelectorAll('[data-landing-indicator]')];
const stepMock = document.querySelector('[data-step-mock]');

const sectionMotionTargets = [...document.querySelectorAll('[data-landing-section]')];
if (sectionMotionTargets.length > 0 && 'IntersectionObserver' in window) {
    const sectionVisibility = new Map(sectionMotionTargets.map((section) => [section, false]));

    function updateSectionMotion(section) {
        const isVisible = sectionVisibility.get(section) ?? false;
        section.classList.toggle('landing-section--motion-paused', document.hidden || !isVisible);
    }

    const sectionMotionObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            sectionVisibility.set(entry.target, entry.isIntersecting);
            updateSectionMotion(entry.target);
        });
    }, { threshold: 0.01 });

    sectionMotionTargets.forEach((section) => sectionMotionObserver.observe(section));
    document.addEventListener('visibilitychange', () => {
        sectionMotionTargets.forEach(updateSectionMotion);
    });
}

const reportMonths = document.querySelectorAll('[data-report-month]');
const currentMonthLabel = document.querySelector('[data-current-month]');

if (reportMonths.length > 0) {
    const currentDate = new Date();
    const currentMonth = currentDate.getMonth() + 1;

    reportMonths.forEach((month) => {
        month.classList.toggle('is-current', Number(month.dataset.reportMonth) === currentMonth);
    });

    if (currentMonthLabel) {
        currentMonthLabel.textContent = new Intl.DateTimeFormat(undefined, { month: 'long' }).format(currentDate);
    }
}

if (stepButtons.length > 0 && stepMock) {
    const mockContent = [
        {
            label: 'STEP 1 · GET STARTED',
            title: 'A fresh start, made simple.',
            description: 'Your personal money space is ready when you are.',
            firstLabel: 'Profile',
            firstValue: 'Ready',
            secondLabel: 'Plan',
            secondValue: 'Monthly',
            progressLabel: 'Setup progress',
            progress: 25,
        },
        {
            label: 'STEP 2 · ADD A TRANSACTION',
            title: 'Groceries, neatly logged.',
            description: 'A sample purchase lands in the right category.',
            firstLabel: 'Groceries',
            firstValue: '-₱450',
            secondLabel: 'Type',
            secondValue: 'Expense',
            progressLabel: 'Entries this month',
            progress: 48,
        },
        {
            label: 'STEP 3 · SEE THE BIG PICTURE',
            title: 'Your month at a glance.',
            description: 'Income, expenses, and what remains are easy to review.',
            firstLabel: 'Income',
            firstValue: '+₱15,000',
            secondLabel: 'Expenses',
            secondValue: '-₱8,450',
            progressLabel: 'Monthly plan',
            progress: 68,
        },
        {
            label: 'STEP 4 · REACH YOUR GOAL',
            title: 'Small steps add up.',
            description: 'A little progress brings your savings goal closer.',
            firstLabel: 'Saved',
            firstValue: '₱7,200',
            secondLabel: 'Goal',
            secondValue: '₱10,000',
            progressLabel: 'Savings goal',
            progress: 72,
        },
    ];

    function activateStep(index) {
        if (!Number.isInteger(index) || index < 0 || index >= stepButtons.length || !mockContent[index]) {
            return;
        }

        stepButtons.forEach((button, buttonIndex) => {
            const isActive = buttonIndex === index;
            button.classList.toggle('is-active', isActive);

            if (isActive) {
                button.setAttribute('aria-current', 'step');
            } else {
                button.removeAttribute('aria-current');
            }
        });

        stepIndicators.forEach((indicator, indicatorIndex) => {
            const isActive = indicatorIndex === index;
            indicator.classList.toggle('is-active', isActive);
            indicator.setAttribute('aria-pressed', String(isActive));
        });

        const content = mockContent[index];
        stepMock.dataset.activeStep = String(index);
        stepMock.querySelector('[data-mock-label]').textContent = content.label;
        stepMock.querySelector('[data-mock-title]').textContent = content.title;
        stepMock.querySelector('[data-mock-description]').textContent = content.description;
        stepMock.querySelector('[data-mock-first-label]').textContent = content.firstLabel;
        stepMock.querySelector('[data-mock-first-value]').textContent = content.firstValue;
        stepMock.querySelector('[data-mock-second-label]').textContent = content.secondLabel;
        stepMock.querySelector('[data-mock-second-value]').textContent = content.secondValue;
        stepMock.querySelector('[data-mock-progress-label]').textContent = content.progressLabel;
        stepMock.querySelector('[data-mock-progress-value]').textContent = `${content.progress}%`;
        stepMock.querySelector('[data-mock-progress-fill]').style.setProperty('--progress', String(content.progress / 100));
    }

    stepButtons.forEach((button) => {
        button.addEventListener('click', () => activateStep(Number(button.dataset.landingStep)));
    });

    stepIndicators.forEach((indicator) => {
        indicator.addEventListener('click', () => activateStep(Number(indicator.dataset.landingIndicator)));
    });

    activateStep(0);
}

const previewMoodButtons = document.querySelectorAll('[data-preview-mood]');
const moodCatStage = document.querySelector('[data-mood-cat-stage]');
let demoPreviewCat = null;
let demoSleepTimer = null;

function scheduleDemoSleep() {
    window.clearTimeout(demoSleepTimer);
    if (!demoPreviewCat) {
        return;
    }

    demoSleepTimer = window.setTimeout(() => {
        selectPreviewMood('sleepy', false);
    }, 10000);
}

const moodDetails = {
    ready: 'Ready: here to help you feel good about your money.',
    counting: 'Counting: keeping every peso in view.',
    thinking: 'Thinking: taking a thoughtful pause before the next move.',
    saved: 'Saved: celebrating the progress you have made.',
    overspent: "Overspent: you've passed this month's budget.",
    happy: 'Happy: feeling good about your money wins.',
    sleepy: 'Sleepy: taking a well-earned rest.',
};

function selectPreviewMood(mood, resetSleepTimer = true) {
    if (!Object.prototype.hasOwnProperty.call(moodDetails, mood)) {
        throw new RangeError(`Unknown cat mood: ${mood}`);
    }

    window.setCatMood(mood, demoPreviewCat);
    document.querySelector('[data-preview-mood-name]').textContent = mood.charAt(0).toUpperCase() + mood.slice(1);
    document.querySelector('[data-preview-mood-meaning]').textContent = moodDetails[mood];

    previewMoodButtons.forEach((button) => {
        const isSelected = button.dataset.previewMood === mood;
        button.classList.toggle('is-active', isSelected);
        button.setAttribute('aria-pressed', String(isSelected));
    });

    if (resetSleepTimer) {
        scheduleDemoSleep();
    }
}

window.addEventListener('coinfused:cat-wake', (event) => {
    if (demoPreviewCat && event.detail.mascot === demoPreviewCat) {
        selectPreviewMood('ready');
    }
});

if (previewMoodButtons.length > 0 && moodCatStage) {
    const sourceCat = document.querySelector('.cat-mascot-shell > .cat-mascot');
    const sourceShell = sourceCat ? sourceCat.closest('.cat-mascot-shell') : null;

    if (!sourceCat || !sourceShell || typeof window.setCatMood !== 'function') {
        throw new Error('The landing page cat mood preview could not be initialized.');
    }

    const previewShell = sourceShell.cloneNode(true);
    demoPreviewCat = previewShell.querySelector('.cat-mascot');
    previewShell.className = 'landing-cat-wrap cat-mascot-shell mascot-demo-cat-shell';
    previewShell.classList.remove('is-hovered', 'is-meowing');
    demoPreviewCat.removeAttribute('tabindex');
    demoPreviewCat.setAttribute('role', 'img');
    demoPreviewCat.setAttribute('focusable', 'false');
    demoPreviewCat.classList.remove(
        'cat-mascot--blink',
        'cat-mascot--paused',
        'cat-mascot--happy',
        'cat-mascot--reaction-heart',
        'cat-mascot--reaction-sparkles',
        'cat-mascot--reaction-wink',
        'cat-mascot--stretch'
    );
    previewShell.querySelector('.cat-mascot__meow').textContent = '';
    moodCatStage.append(previewShell);

    let previewCatIsVisible = false;
    function updatePreviewCatAnimationState() {
        demoPreviewCat.classList.toggle('cat-mascot--paused', document.hidden || !previewCatIsVisible);
    }

    previewMoodButtons.forEach((button) => {
        button.addEventListener('click', () => {
            selectPreviewMood(button.dataset.previewMood);
        });
    });

    selectPreviewMood('ready');
    document.addEventListener('visibilitychange', updatePreviewCatAnimationState);

    if ('IntersectionObserver' in window) {
        const previewCatObserver = new IntersectionObserver(([entry]) => {
            previewCatIsVisible = entry.isIntersecting;
            updatePreviewCatAnimationState();
        }, { threshold: 0.1 });

        previewCatObserver.observe(moodCatStage);
    } else {
        previewCatIsVisible = true;
        updatePreviewCatAnimationState();
    }
}

const demoForm = document.querySelector('[data-demo-form]');

if (demoForm && demoPreviewCat) {
    const demoIncome = document.querySelector('[data-demo-income]');
    const demoExpenses = document.querySelector('[data-demo-expenses]');
    const demoBalance = document.querySelector('[data-demo-balance]');
    const demoTransactionList = document.querySelector('[data-demo-transactions]');
    const demoMessage = document.querySelector('[data-demo-message]');
    const currencyFormat = new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP',
        maximumFractionDigits: 2,
    });
    const demoTransactions = [
        { amount: 15000, category: 'Salary', type: 'income' },
        { amount: 450, category: 'Groceries', type: 'expense' },
        { amount: 8000, category: 'Bills', type: 'expense' },
    ];

    function formatDemoCurrency(amount) {
        return currencyFormat.format(amount);
    }

    function updateDemoSummary() {
        const totals = demoTransactions.reduce((summary, transaction) => {
            summary[transaction.type] += transaction.amount;
            return summary;
        }, { income: 0, expense: 0 });

        demoIncome.textContent = formatDemoCurrency(totals.income);
        demoExpenses.textContent = formatDemoCurrency(totals.expense);
        demoBalance.textContent = formatDemoCurrency(totals.income - totals.expense);
        demoTransactionList.textContent = '';

        demoTransactions.slice(-4).reverse().forEach((transaction) => {
            const item = document.createElement('li');
            const category = document.createElement('span');
            const amount = document.createElement('strong');

            category.textContent = transaction.category;
            amount.textContent = `${transaction.type === 'income' ? '+' : '−'}${formatDemoCurrency(transaction.amount)}`;
            item.className = `demo-transaction demo-transaction-${transaction.type}`;
            item.append(category, amount);
            demoTransactionList.append(item);
        });
    }

    function wakeDemoPreview() {
        if (demoPreviewCat.dataset.catMood === 'sleepy') {
            selectPreviewMood('ready');
            return;
        }
        scheduleDemoSleep();
    }

    demoForm.addEventListener('focusin', wakeDemoPreview);
    demoForm.addEventListener('pointerdown', wakeDemoPreview);
    demoForm.addEventListener('keydown', wakeDemoPreview);
    demoForm.addEventListener('input', wakeDemoPreview);
    demoForm.addEventListener('change', wakeDemoPreview);
    demoForm.addEventListener('submit', (event) => {
        event.preventDefault();

        demoMessage.textContent = '';
        demoMessage.className = 'demo-form-message';

        const formData = new FormData(demoForm);
        const amountRaw = formData.get('amount');
        const amount = Number(amountRaw);
        const category = String(formData.get('category'));
        const type = String(formData.get('type'));

        if (amountRaw === null || amountRaw === '' || String(amountRaw).trim() === '') {
            demoMessage.textContent = 'Please enter an amount.';
            demoMessage.className = 'demo-form-message demo-form-message--error';
            return;
        }

        if (!Number.isFinite(amount) || amount <= 0) {
            demoMessage.textContent = 'Amount must be a valid positive number.';
            demoMessage.className = 'demo-form-message demo-form-message--error';
            return;
        }

        if (!category) {
            demoMessage.textContent = 'Please select a category.';
            demoMessage.className = 'demo-form-message demo-form-message--error';
            return;
        }

        demoTransactions.push({ amount, category, type });
        updateDemoSummary();

        const reaction = type === 'income'
            ? 'happy'
            : category === 'Savings'
                ? 'saved'
                : amount >= 3000
                    ? 'overspent'
                    : 'counting';

        selectPreviewMood(reaction);
        demoMessage.textContent = `Added ${formatDemoCurrency(amount)} ${category.toLowerCase()} ${type}.`;
        demoMessage.className = 'demo-form-message demo-form-message--success';
        demoForm.reset();
    });

    updateDemoSummary();
    scheduleDemoSleep();
}
