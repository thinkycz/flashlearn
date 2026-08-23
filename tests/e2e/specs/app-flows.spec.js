import AxeBuilder from '@axe-core/playwright';
import { expect, test } from '@playwright/test';

const seededEmails = ['demo@example.com', 'sarah@example.com'];

const expectNoSensitiveEmails = async (page) => {
    const html = await page.content();

    for (const email of seededEmails) {
        expect(html).not.toContain(email);
    }
};

const expectNoHorizontalOverflow = async (page) => {
    const hasOverflow = await page.evaluate(() => (
        document.documentElement.scrollWidth > window.innerWidth + 1
    ));

    expect(hasOverflow).toBe(false);
};

const expectNoMajorAccessibilityViolations = async (page) => {
    const results = await new AxeBuilder({ page })
        .withTags(['wcag2a', 'wcag2aa'])
        .analyze();
    const majorViolations = results.violations.filter(({ impact }) => (
        impact === 'serious' || impact === 'critical'
    ));

    expect(majorViolations, JSON.stringify(majorViolations, null, 2)).toEqual([]);
};

const monitorRuntimeErrors = (page) => {
    const errors = [];

    page.on('console', (message) => {
        if (message.type() === 'error') errors.push(`console: ${message.text()}`);
    });
    page.on('pageerror', (error) => errors.push(`page: ${error.message}`));
    page.on('requestfailed', (request) => {
        errors.push(`request: ${request.method()} ${request.url()} ${request.failure()?.errorText ?? ''}`);
    });

    return errors;
};

test('guest discovery, privacy, login validation, and password recovery are usable', async ({ page }, testInfo) => {
    const runtimeErrors = monitorRuntimeErrors(page);

    await page.goto('/');
    await expect(page).toHaveTitle(/Learn with flashcards - FlashLearn/);
    await expect(page.getByRole('heading', { level: 1, name: /Remember more/ })).toBeVisible();
    await expectNoSensitiveEmails(page);
    await expectNoHorizontalOverflow(page);
    await expectNoMajorAccessibilityViolations(page);

    await page.goto('/community');
    await expect(page.getByRole('heading', { level: 1, name: 'Community decks' })).toBeVisible();
    await expect(page.getByLabel('Sort by')).toHaveValue('newest');
    await page.getByLabel('Search').fill('Medical');
    await expect(page).toHaveURL(/search=Medical/);
    await expect(page.getByRole('heading', { name: 'Medical Terminology' })).toBeVisible();
    await expectNoSensitiveEmails(page);
    await expectNoHorizontalOverflow(page);

    await page.getByRole('link', { name: 'View deck' }).click();
    await expect(page.getByRole('heading', { level: 1, name: 'Medical Terminology' })).toBeVisible();
    await expect(page.getByRole('link', { name: 'Log in to study' })).toBeVisible();
    await expectNoSensitiveEmails(page);

    await page.goto('/profile/2');
    await expect(page.getByRole('heading', { level: 1, name: 'Sarah Jenkins' })).toBeVisible();
    await expectNoSensitiveEmails(page);

    await page.goto('/login');
    await page.getByLabel('Email address').fill('demo@example.com');
    await page.getByLabel('Password').fill('not-the-password');
    await page.getByRole('button', { name: 'Log in' }).click();
    await expect(page.getByText('These credentials do not match our records.')).toBeVisible();

    await page.getByRole('link', { name: 'Forgot password?' }).click();
    await expect(page.getByRole('heading', { level: 1, name: 'Reset your password' })).toBeVisible();
    const recoveryEmail = testInfo.project.name.includes('mobile')
        ? 'sarah@example.com'
        : 'demo@example.com';
    await page.getByLabel('Email').fill(recoveryEmail);
    await page.getByRole('button', { name: 'Send reset link' }).click();
    await expect(page.getByRole('status')).toContainText('password reset link');
    await expectNoMajorAccessibilityViolations(page);
    expect(runtimeErrors).toEqual([]);
});

test('a learner can register, save, create, edit, study, manage settings, and delete data', async ({ page }, testInfo) => {
    const runtimeErrors = monitorRuntimeErrors(page);
    const suffix = `${testInfo.project.name.replace(/\W/g, '-')}-${Date.now()}`;
    const originalName = `E2E Learner ${suffix}`;
    const updatedName = `Polished Learner ${suffix}`;
    const email = `e2e-${suffix}@example.test`;
    const originalPassword = 'Test-password-123';
    const updatedPassword = 'Updated-password-456';
    const originalDeckTitle = `E2E Essentials ${suffix}`;
    const updatedDeckTitle = `${originalDeckTitle} Updated`;

    await page.goto('/register');
    await page.getByLabel('Name').fill(originalName);
    await page.getByLabel('Email address').fill(email);
    await page.getByLabel('Password', { exact: true }).fill(originalPassword);
    await page.getByLabel('Confirm password').fill(originalPassword);
    await page.getByRole('button', { name: 'Create account' }).click();
    await expect(page).toHaveURL(/\/dashboard$/);
    await expect(page.getByRole('heading', { level: 1, name: 'Dashboard' })).toBeVisible();
    await expectNoHorizontalOverflow(page);

    const mobileNavigationButton = page.getByRole('button', { name: 'Open navigation' });
    if (await mobileNavigationButton.isVisible()) {
        await mobileNavigationButton.click();
        await expect(page.getByRole('link', { name: 'My Decks' })).toBeVisible();
        await expect(page.getByRole('link', { name: 'Community' })).toBeVisible();
        await page.getByRole('button', { name: 'Close navigation' }).click();
    }

    await page.goto('/community');
    const saveButton = page.getByRole('button', { name: /^Save .+/ }).first();
    await expect(saveButton).toBeVisible();
    await saveButton.click();
    await expect(page.getByRole('button', { name: /^Remove .+ from saved decks/ }).first()).toBeVisible();
    await expectNoMajorAccessibilityViolations(page);

    await page.goto('/decks/create');
    await page.getByLabel('Title').fill(originalDeckTitle);
    await page.getByLabel(/Description/).fill('A temporary deck created in an isolated browser database.');
    await page.getByLabel(/Category/).fill('Testing');
    await page.getByLabel('Who can see it?').selectOption('public');
    await page.getByLabel('Prompt').fill('What makes this browser test safe?');
    await page.getByLabel('Answer').fill('It uses a temporary SQLite database.');
    await page.getByRole('button', { name: 'Add card' }).click();
    await page.getByLabel('Prompt').nth(1).fill('What is the primary study mode?');
    await page.getByLabel('Answer').nth(1).fill('Review cards that are due or new.');
    await page.getByRole('button', { name: 'Save deck' }).click();
    await expect(page).toHaveURL(/\/decks\/\d+$/);
    await expect(page.getByRole('heading', { level: 1, name: originalDeckTitle })).toBeVisible();
    await expect(page.getByRole('button', { name: 'Save deck' })).toHaveCount(0);
    const deckUrl = page.url();

    await page.getByRole('link', { name: 'Edit deck' }).click();
    await page.getByLabel('Title').fill(updatedDeckTitle);
    await page.getByRole('button', { name: 'Move card 2 up' }).click();
    await page.getByRole('button', { name: 'Save changes' }).click();
    await expect(page.getByRole('heading', { level: 1, name: updatedDeckTitle })).toBeVisible();

    await page.getByRole('link', { name: 'Study' }).click();
    await expect(page.getByRole('heading', { level: 1, name: `Study ${updatedDeckTitle}` })).toBeVisible();
    await page.getByRole('button', { name: 'Start review' }).click();
    await expect(page.getByRole('heading', { name: 'Card 1 of 2' })).toBeVisible();

    await page.getByRole('button', { name: 'Reveal answer' }).click();
    await page.getByRole('button', { name: /^Knew it/ }).click();
    await expect(page.getByRole('heading', { name: 'Card 2 of 2' })).toBeVisible();
    await page.getByRole('button', { name: 'Reveal answer' }).click();
    await page.getByRole('button', { name: /^Didn’t know/ }).click();
    await expect(page.getByText('Session complete')).toBeVisible();
    await expect(page.getByRole('heading', { level: 2, name: 'Answer breakdown' })).toBeVisible();

    await page.goto('/settings/profile');
    await expect(page.getByRole('heading', { level: 1, name: 'Settings' })).toBeVisible();
    await page.getByLabel('Name').fill(updatedName);
    await page.getByRole('button', { name: 'Save' }).first().click();
    await expect(page.getByText('Saved.').first()).toBeVisible();
    await page.getByLabel('Current Password').fill(originalPassword);
    await page.getByLabel('New Password').fill(updatedPassword);
    await page.getByLabel('Confirm Password').fill(updatedPassword);
    await page.getByRole('button', { name: 'Save' }).nth(1).click();
    await expect(page.getByText('Saved.').last()).toBeVisible();
    await expectNoMajorAccessibilityViolations(page);

    await page.goto(deckUrl);
    const manageDeck = page.getByRole('region', { name: 'Manage deck' });
    await manageDeck.getByRole('button', { name: 'Delete deck' }).click();
    await expect(page.getByRole('heading', { name: `Delete “${updatedDeckTitle}”?` })).toBeVisible();
    await page.waitForTimeout(350);
    await expectNoMajorAccessibilityViolations(page);
    await page.getByRole('button', { name: 'Cancel' }).click();
    await manageDeck.getByRole('button', { name: 'Delete deck' }).click();
    await page.getByRole('dialog').getByRole('button', { name: 'Delete deck' }).click();
    await expect(page).toHaveURL(/\/decks$/);
    await expect(page.getByText('Deck deleted.')).toBeVisible();

    await page.goto('/dashboard');
    if (await page.getByRole('button', { name: 'Open navigation' }).isVisible()) {
        await page.getByRole('button', { name: 'Open navigation' }).click();
    } else {
        await page.getByRole('button', { name: new RegExp(updatedName) }).click();
    }
    await page.getByRole('button', { name: 'Log out' }).click();
    await expect(page).toHaveURL(/\/$/);

    await page.goto('/login');
    await page.getByLabel('Email address').fill(email);
    await page.getByLabel('Password').fill(updatedPassword);
    await page.getByRole('button', { name: 'Log in' }).click();
    await expect(page).toHaveURL(/\/dashboard$/);

    await page.goto('/confirm-password');
    await page.getByLabel('Password').fill(updatedPassword);
    await page.getByRole('button', { name: 'Confirm' }).click();
    await expect(page).toHaveURL(/\/dashboard$/);

    await page.goto('/settings/profile');
    await page.getByRole('button', { name: 'Delete account' }).first().click();
    await page.waitForTimeout(350);
    await expectNoMajorAccessibilityViolations(page);
    await page.getByLabel('Password', { exact: true }).fill(updatedPassword);
    await page.getByRole('button', { name: 'Delete account' }).last().click();
    await expect(page).toHaveURL(/\/$/);
    await expect(page.getByRole('heading', { level: 1, name: /Remember more/ })).toBeVisible();
    await expectNoHorizontalOverflow(page);
    expect(runtimeErrors).toEqual([]);
});
