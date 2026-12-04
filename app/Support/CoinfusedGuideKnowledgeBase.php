<?php

namespace App\Support;

/**
 * Curated, read-only help content for the Coinfused Guide.
 *
 * This class intentionally contains no user data and performs no I/O.
 */
class CoinfusedGuideKnowledgeBase
{
    /**
     * @return array<string, array{
     *     keywords: list<string>,
     *     answer: string,
     *     steps: list<string>,
     *     destinations: list<string>,
     *     suggestions: list<string>,
     *     contexts: list<string>
     * }>
     */
    public function topics(): array
    {
        return [
            'dashboard' => [
                'keywords' => [
                    'dashboard', 'monthly overview', 'dashboard totals', 'how do i read my dashboard',
                    'what does the dashboard show', 'change dashboard month', 'select another dashboard month',
                ],
                'answer' => 'The Dashboard summarizes the selected month. It shows that month\'s Monthly Money amount, income, expenses, savings activity, and remaining amount. Use the month field and View button to load another month.',
                'steps' => [
                    'Open Dashboard from the main navigation.',
                    'Choose a month in the month field.',
                    'Select View to load that month\'s summary.',
                ],
                'destinations' => ['dashboard'],
                'suggestions' => ['How is the remaining amount calculated?', 'How do I view my income?', 'How do I view my expenses?'],
                'contexts' => ['dashboard'],
            ],
            'income.add' => [
                'keywords' => [
                    'add income', 'record income', 'enter income', 'create income', 'where do i add income',
                    'how do i record money coming in', 'salary entry', 'add a salary',
                ],
                'answer' => 'Use Add Income to record money you receive. The form asks for a source, amount, and date. The amount must be greater than zero.',
                'steps' => [
                    'Open Add Income.',
                    'Enter the source, amount, and date.',
                    'Select Add Income to save the entry.',
                ],
                'destinations' => ['income.add'],
                'suggestions' => ['Where can I see my income entries?', 'How do I edit an income entry?', 'How does the Dashboard use income?'],
                'contexts' => ['income.add', 'income.view'],
            ],
            'income.view' => [
                'keywords' => [
                    'view income', 'income list', 'see my income', 'find an income entry', 'income records',
                    'where are my income entries', 'filter income', 'income total',
                ],
                'answer' => 'View Income opens your income list. Choose a reporting period to filter the entries and see their total. Each row also has actions for editing or deleting that entry.',
                'steps' => [
                    'Open View Income.',
                    'Choose a period and select Update.',
                    'Review the entries and total for that period.',
                ],
                'destinations' => ['income.view'],
                'suggestions' => ['How do I add income?', 'Which reporting periods are available?', 'How do I edit an income entry?'],
                'contexts' => ['income.add', 'income.view'],
            ],
            'expenses.add' => [
                'keywords' => [
                    'add expense', 'record expense', 'enter expense', 'create expense', 'where do i add an expense',
                    'how do i record a purchase', 'track a bill', 'add a bill',
                ],
                'answer' => 'Use Add Expense to record spending. The form asks for an item name, amount, and date. The amount must be greater than zero.',
                'steps' => [
                    'Open Add Expense.',
                    'Enter the item name, amount, and date.',
                    'Select Add Expense to save the entry.',
                ],
                'destinations' => ['expenses.add'],
                'suggestions' => ['Where can I see my expenses?', 'How do I edit an expense?', 'How does the Dashboard use expenses?'],
                'contexts' => ['expenses.add', 'expenses.view'],
            ],
            'expenses.view' => [
                'keywords' => [
                    'view expenses', 'expense list', 'see my expenses', 'find an expense', 'expense records',
                    'where are my expense entries', 'filter expenses', 'expense total',
                ],
                'answer' => 'View Expenses opens your expense list. Choose a reporting period to filter the entries and see their total. Each row also has actions for editing or deleting that entry.',
                'steps' => [
                    'Open View Expenses.',
                    'Choose a period and select Update.',
                    'Review the entries and total for that period.',
                ],
                'destinations' => ['expenses.view'],
                'suggestions' => ['How do I add an expense?', 'Which reporting periods are available?', 'How do I edit an expense?'],
                'contexts' => ['expenses.add', 'expenses.view'],
            ],
            'monthly_money' => [
                'keywords' => [
                    'monthly money', 'set monthly money', 'monthly budget amount', 'change monthly money',
                    'set amount for a month', 'monthly money history', 'where do i set my monthly amount',
                ],
                'answer' => 'Monthly Money lets you save an amount for a chosen month. The page also lists saved monthly amounts in its history. The Dashboard uses the amount for the selected month.',
                'steps' => [
                    'Open Set Monthly Money.',
                    'Choose a month and enter an amount of zero or more.',
                    'Select Save. Saving an amount for the same month updates that month\'s entry.',
                ],
                'destinations' => ['monthly_money'],
                'suggestions' => ['How does Monthly Money appear on the Dashboard?', 'How do I view my monthly money history?', 'How is a report period selected?'],
                'contexts' => ['monthly_money', 'dashboard'],
            ],
            'savings' => [
                'keywords' => [
                    'savings', 'savings balance', 'deposit savings', 'withdraw savings', 'add savings deposit',
                    'record a withdrawal', 'how is savings calculated', 'savings entries',
                ],
                'answer' => 'Savings lets you record deposits and withdrawals with an amount and date. The displayed balance is calculated as deposits minus withdrawals. The current save and edit validation requires a positive amount, but does not check that a withdrawal is within the available balance.',
                'steps' => [
                    'Open Savings.',
                    'Choose Deposit or Withdrawal.',
                    'Enter the amount and date, then save the entry.',
                ],
                'destinations' => ['savings'],
                'suggestions' => ['How is the savings balance calculated?', 'Where can I see my monthly summary?', 'How do I edit a savings entry?'],
                'contexts' => ['savings'],
            ],
            'reports' => [
                'keywords' => [
                    'reports', 'print preview', 'print a report', 'print income', 'print expenses', 'money summary',
                    'report periods', 'weekly report', 'monthly report', 'how do i print',
                ],
                'answer' => 'The header print menu opens a preview for Expenses, Income, or Money Summary. The preview can show Weekly, Monthly, 3 Months, 6 Months, or 1 Year. Money Summary includes income, expenses, savings, and Monthly Money; non-monthly reports prorate Monthly Money for the covered days.',
                'steps' => [
                    'Open Print Options from the header.',
                    'Choose Expenses, Income, or Money Summary.',
                    'Choose a period, review the preview, then select Print.',
                ],
                'destinations' => ['reports'],
                'suggestions' => ['Which periods can I choose?', 'What does Money Summary include?', 'How does a weekly report handle Monthly Money?'],
                'contexts' => ['reports', 'dashboard'],
            ],
            'login_registration' => [
                'keywords' => [
                    'login', 'log in', 'sign in', 'register', 'create account', 'make an account',
                    'how do i create an account', 'how do i sign in', 'cannot log in',
                ],
                'answer' => 'Create an account with your name, email address, password, and password confirmation. To sign in, use your email address and password. Accounts that have not verified their email are sent to email verification before protected pages open.',
                'steps' => [
                    'Choose Create Account to register, or Login if you already have an account.',
                    'Enter the requested account details.',
                    'If the account is unverified, complete email verification before continuing.',
                ],
                'destinations' => [],
                'suggestions' => ['How do I verify my email?', 'How do I reset my password?', 'Why am I sent to email verification?'],
                'contexts' => ['login', 'register'],
            ],
            'email_verification' => [
                'keywords' => [
                    'email verification', 'verify my email', 'verification code', 'otp', 'resend verification code',
                    'code expired', 'email code', 'why do i need to verify',
                ],
                'answer' => 'Coinfused sends a six-digit code to verify an account’s email address. Enter the code on the verification page. Codes expire after 10 minutes, and the page lets you request a new code when allowed. An unverified account must verify before opening protected pages.',
                'steps' => [
                    'Check the inbox for the email address on your account, including the spam folder.',
                    'Enter the six-digit code on the verification page.',
                    'If the code has expired or cannot be found, request a new code and enter the latest one.',
                ],
                'destinations' => [],
                'suggestions' => ['Why am I sent to verification after login?', 'What if my verification code expired?', 'How do I change my account email?'],
                'contexts' => ['login', 'register', 'verification', 'profile'],
            ],
            'password_recovery' => [
                'keywords' => [
                    'forgot password', 'reset password', 'password recovery', 'cannot remember password',
                    'lost my password', 'change forgotten password', 'password reset email',
                ],
                'answer' => 'Use Forgot Password on the Login page to request a password reset link for your account email. Follow the link sent to your email to choose a new password.',
                'steps' => [
                    'Open Login and select Forgot Password.',
                    'Enter the email address for your account and submit the form.',
                    'Use the reset link sent to that address to set a new password.',
                ],
                'destinations' => [],
                'suggestions' => ['How do I log in after resetting my password?', 'How do I verify my email?', 'How do I update my profile?'],
                'contexts' => ['login', 'password_recovery'],
            ],
            'profile_settings' => [
                'keywords' => [
                    'profile', 'edit profile', 'change my name', 'change email', 'settings', 'appearance',
                    'dark mode', 'light mode', 'change theme', 'change password while signed in',
                ],
                'answer' => 'Profile lets you update your name, email, and password, or delete your account after confirming your password. Settings contains the Light/Dark appearance control, and the selected theme is saved on this device.',
                'steps' => [
                    'Open the profile menu in the header.',
                    'Choose Profile to update account details, or Settings to change appearance.',
                    'Use the Appearance control to switch between Light and Dark mode.',
                ],
                'destinations' => ['profile', 'settings'],
                'suggestions' => ['How do I change my email address?', 'How do I switch to Dark mode?', 'How do I reset a forgotten password?'],
                'contexts' => ['profile', 'settings'],
            ],
        ];
    }

    /**
     * Fixed same-origin destinations. User text is never used to build a URL.
     *
     * @return array<string, array{label: string, url: string}>
     */
    public function destinations(): array
    {
        return [
            'dashboard' => ['label' => 'Dashboard', 'url' => '/dashboard'],
            'income.add' => ['label' => 'Add Income', 'url' => '/incomes'],
            'income.view' => ['label' => 'View Income', 'url' => '/incomes/list'],
            'expenses.add' => ['label' => 'Add Expense', 'url' => '/expenses'],
            'expenses.view' => ['label' => 'View Expenses', 'url' => '/expenses/list'],
            'monthly_money' => ['label' => 'Set Monthly Money', 'url' => '/monthly-money'],
            'savings' => ['label' => 'Savings', 'url' => '/savings'],
            'reports' => ['label' => 'Print Preview', 'url' => '/print-preview?category=summary&period=monthly'],
            'profile' => ['label' => 'Profile', 'url' => '/profile'],
            'settings' => ['label' => 'Settings', 'url' => '/settings'],
        ];
    }

    /** @return list<string> */
    public function fallbackSuggestions(): array
    {
        return [
            'How do I add income?',
            'How do I view my expenses?',
            'How do I set Monthly Money?',
            'How do I verify my email?',
        ];
    }
}
